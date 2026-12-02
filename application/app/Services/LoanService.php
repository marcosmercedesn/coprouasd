<?php

namespace App\Services;

use App\Models\Installment;
use App\Models\Loan;
use App\Models\LoanApplication;
use App\Models\LoanPaymentMode;
use App\Models\LoanPaymentReversal;
use App\Models\Membership;
use App\Models\Payment;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoanService
{
    public function __construct(private AuditService $audit, private LoanAmortization $amortization) {}

    public static function monthlyPayment(float $principal, float $monthlyRate, int $term): float
    {
        return $monthlyRate > 0 ? $principal * $monthlyRate / (1 - (1 + $monthlyRate) ** -$term) : $principal / $term;
    }

    public function disburse(LoanApplication $application): Loan
    {
        return DB::transaction(function () use ($application) {
            $application = LoanApplication::lockForUpdate()->findOrFail($application->id);
            $user = auth()->user();
            abort_unless($user?->hasAnyRole('cashier') && $user->id !== $application->decided_by && $user->id !== $application->assessed_by, 403);
            if ($application->status !== 'approved' || $application->decided_by === null || $application->product_terms === null || $application->loan()->exists()) {
                throw ValidationException::withMessages(['review' => 'La solicitud no está aprobada para desembolso o ya fue desembolsada.']);
            }
            $annualRate = $application->product_terms['annual_rate'];
            $application->update(['status' => 'disbursed', 'disbursed_by' => $user->id]);
            $loan = Loan::create([
                'cooperative_id' => $application->cooperative_id,
                'loan_application_id' => $application->id,
                'loan_number' => 'PRE-'.str_pad((string) $application->id, 6, '0', STR_PAD_LEFT),
                'principal' => $application->amount,
                'annual_rate' => $annualRate,
                'outstanding_balance' => $application->amount,
                'status' => 'active',
                'disbursed_at' => today(),
            ]);
            $monthlyRate = (float) $annualRate / 1200;
            $principal = (float) $application->amount;
            $term = $application->term_months;
            $payment = self::monthlyPayment($principal, $monthlyRate, $term);
            $balance = $principal;
            for ($number = 1; $number <= $term; $number++) {
                $interest = round($balance * $monthlyRate, 2);
                $principalDue = $number === $term ? $balance : min($balance, max(0, round($payment - $interest, 2)));
                Installment::create([
                    'cooperative_id' => $application->cooperative_id,
                    'loan_id' => $loan->id,
                    'number' => $number,
                    'due_date' => today()->addMonthsNoOverflow($number),
                    'principal_due' => $principalDue,
                    'interest_due' => $interest,
                    'amount_paid' => 0,
                    'status' => 'pending',
                ]);
                $balance = max(0, round($balance - $principalDue, 2));
            }
            $this->audit->record('loan.disbursed', $loan, ['amount' => $application->amount, 'application_id' => $application->id]);

            return $loan;
        });
    }

    /** @return array{due: float, payoff: float}|null */
    public function prepaymentQuote(Loan $loan): ?array
    {
        if ($loan->status !== 'active') {
            return null;
        }
        $unpaid = $loan->unpaidInstallments()->get();
        [$due, $future] = $this->splitSchedule($unpaid);
        [$dueBalance, $principal] = $this->prepaymentBalances($loan, $due);

        return $future->isNotEmpty() && $principal > 0
            ? ['due' => $dueBalance / 100, 'payoff' => ($dueBalance + $principal) / 100]
            : null;
    }

    public function pay(Loan $loan, float $amount, LoanPaymentMode $mode = LoanPaymentMode::Installments, ?string $submissionKey = null): Payment
    {
        if (! is_finite($amount) || $amount < 0.01) {
            throw ValidationException::withMessages(['amount' => 'El monto del pago debe ser de al menos RD$ 0.01.']);
        }

        return DB::transaction(function () use ($loan, $amount, $mode, $submissionKey) {
            $loan = Loan::query()->lockForUpdate()->findOrFail($loan->id);
            if ($submissionKey && ($existing = $loan->payments()->where('submission_key', $submissionKey)->first())) {
                return $existing;
            }
            $installments = $loan->unpaidInstallments()->orderBy('number')->lockForUpdate()->get();
            $payoff = $installments->sum(fn (Installment $item) => LoanAmortization::scheduledTotal($item) - LoanAmortization::cents($item->amount_paid));
            if ($loan->status !== 'active' || $payoff <= 0) {
                throw ValidationException::withMessages(['amount' => 'Este préstamo no tiene cuotas pendientes para cobrar.']);
            }
            $snapshot = [
                'balance' => $loan->outstanding_balance, 'status' => $loan->status,
                'installments' => $installments->map(fn (Installment $item) => $item->only(['number', 'principal_due', 'interest_due', 'amount_paid', 'status']) + ['due_date' => $item->due_date->toDateString()])->all(),
            ];
            $requested = LoanAmortization::cents($amount);
            $extraPrincipal = 0;
            $scheduleAudit = [];
            if ($mode === LoanPaymentMode::Installments) {
                $collected = min($requested, $payoff);
                [$principalApplied, $interestApplied] = $this->allocateInstallments($installments, $collected);
                $settled = $collected === $payoff;
                $balance = max(0, LoanAmortization::cents($loan->outstanding_balance) - $principalApplied);
            } else {
                [$due, $future] = $this->splitSchedule($installments);
                [$dueBalance, $principal] = $this->prepaymentBalances($loan, $due);
                if ($future->isEmpty() || $principal <= 0) {
                    throw ValidationException::withMessages(['mode' => 'No hay capital futuro para abonar. Usa Pago de cuotas.']);
                }
                if ($requested <= $dueBalance) {
                    throw ValidationException::withMessages(['amount' => 'El monto debe superar los RD$ '.number_format($dueBalance / 100, 2).' de las cuotas que ya vencen.']);
                }

                [$principalApplied, $interestApplied] = $this->allocateInstallments($due, $dueBalance);
                $extraPrincipal = min($requested - $dueBalance, $principal);
                $collected = $dueBalance + $extraPrincipal;
                $principalApplied += $extraPrincipal;
                $balance = $principal - $extraPrincipal;
                $settled = $balance === 0;

                $this->amortization->rebuild($future, $balance, (float) $loan->annual_rate / 1200, $mode);
                $scheduleAudit = [
                    'installments_before' => $installments->count(),
                    'installments_after' => $loan->unpaidInstallments()->count(),
                ];
            }

            $loan->update([
                'outstanding_balance' => $settled ? 0 : $balance / 100,
                'status' => $settled ? 'paid' : 'active',
            ]);
            $payment = Payment::create([
                'cooperative_id' => $loan->cooperative_id,
                'loan_id' => $loan->id,
                'user_id' => auth()->id(),
                'reference' => (string) Str::uuid(),
                'amount' => $collected / 100,
                'principal_applied' => $principalApplied / 100,
                'interest_applied' => $interestApplied / 100,
                'mode' => $mode,
                'extra_principal' => $extraPrincipal / 100,
                'submission_key' => $submissionKey,
                'before_payment' => $snapshot,
                'paid_at' => now(),
            ]);
            $this->audit->record('loan.payment', $payment, [
                'amount' => $collected / 100,
                'loan' => $loan->loan_number,
                'mode' => $mode->value,
                'extra_principal' => $extraPrincipal / 100,
            ] + $scheduleAudit);

            return $payment;
        });
    }

    public function reversePayment(Loan $loan, Payment $payment, string $reason): LoanPaymentReversal
    {
        abort_unless(auth()->user()?->hasAnyRole('cooperative_admin'), 403);

        return DB::transaction(function () use ($loan, $payment, $reason): LoanPaymentReversal {
            $membership = Membership::lockForUpdate()->findOrFail($loan->application->membership_id);
            $loan = Loan::lockForUpdate()->findOrFail($loan->id);
            if ($membership->status === 'withdrawn') {
                throw ValidationException::withMessages(['reversal' => 'No se puede reversar un pago de un socio desvinculado.']);
            }
            $latest = $loan->payments()->whereDoesntHave('reversal')->latest('id')->first();
            if (! $latest || $latest->id !== $payment->id || ! $latest->before_payment) {
                throw ValidationException::withMessages(['reversal' => 'Solo se puede reversar el último pago no reversado con un calendario anterior registrado.']);
            }
            $snapshot = $latest->before_payment;
            foreach ($snapshot['installments'] as $item) {
                $loan->installments()->updateOrCreate(['number' => $item['number']], $item + ['cooperative_id' => $loan->cooperative_id]);
            }
            $loan->update(['outstanding_balance' => $snapshot['balance'], 'status' => $snapshot['status']]);
            $reversal = LoanPaymentReversal::create([
                'cooperative_id' => $loan->cooperative_id, 'payment_id' => $latest->id,
                'user_id' => auth()->id(), 'reference' => (string) Str::uuid(), 'reason' => $reason,
            ]);
            $this->audit->record('loan.payment_reversed', $reversal, [
                'payment_id' => $latest->id, 'loan_id' => $loan->id, 'original_reference' => $latest->reference, 'reason' => $reason,
            ]);

            return $reversal;
        });
    }

    /** @param Collection<int, Installment> $installments */
    private function splitSchedule(Collection $installments): array
    {
        return $installments->partition(fn (Installment $item) => ! $item->due_date->isAfter(today()))->all();
    }

    /** @param Collection<int, Installment> $due */
    private function prepaymentBalances(Loan $loan, Collection $due): array
    {
        $balance = $due->sum(fn (Installment $item) => LoanAmortization::scheduledTotal($item) - LoanAmortization::cents($item->amount_paid));
        $interest = $due->sum(fn (Installment $item) => max(0, LoanAmortization::cents($item->interest_due) - LoanAmortization::cents($item->amount_paid)));

        return [$balance, max(0, LoanAmortization::cents($loan->outstanding_balance) - ($balance - $interest))];
    }

    /**
     * @param  Collection<int, Installment>  $installments
     * @return array{int, int}
     */
    private function allocateInstallments(Collection $installments, int $remaining): array
    {
        $principal = $interest = 0;
        foreach ($installments as $item) {
            if ($remaining <= 0) {
                break;
            }
            $principalDue = LoanAmortization::cents($item->principal_due);
            $interestDue = LoanAmortization::cents($item->interest_due);
            $paid = LoanAmortization::cents($item->amount_paid);
            $toInterest = min($remaining, max(0, $interestDue - $paid));
            $toPrincipal = min($remaining - $toInterest, max(0, $principalDue - max(0, $paid - $interestDue)));
            $remaining -= $toInterest + $toPrincipal;
            $interest += $toInterest;
            $principal += $toPrincipal;
            $newPaid = $paid + $toInterest + $toPrincipal;
            $item->update(['amount_paid' => $newPaid / 100, 'status' => $newPaid >= $principalDue + $interestDue ? 'paid' : 'partial']);
        }

        return [$principal, $interest];
    }
}
