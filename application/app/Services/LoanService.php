<?php

namespace App\Services;

use App\Models\Installment;
use App\Models\Loan;
use App\Models\LoanApplication;
use App\Models\LoanPaymentMode;
use App\Models\Payment;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoanService
{
    public function __construct(private AuditService $audit, private LoanAmortization $amortization) {}

    public function approveAndDisburse(LoanApplication $application, string $reason): Loan
    {
        if ($application->status !== 'submitted') {
            throw ValidationException::withMessages(['application' => 'La solicitud no está disponible para decisión.']);
        }

        return DB::transaction(function () use ($application, $reason) {
            $application->update(['status' => 'approved', 'decided_by' => auth()->id(), 'decision_reason' => $reason, 'decided_at' => now()]);
            $product = $application->product;
            $loan = Loan::create([
                'cooperative_id' => $application->cooperative_id,
                'loan_application_id' => $application->id,
                'loan_number' => 'PRE-'.str_pad((string) $application->id, 6, '0', STR_PAD_LEFT),
                'principal' => $application->amount,
                'annual_rate' => $product->annual_rate,
                'outstanding_balance' => $application->amount,
                'status' => 'active',
                'disbursed_at' => today(),
            ]);
            $monthlyRate = (float) $product->annual_rate / 12 / 100;
            $principal = (float) $application->amount;
            $term = $application->term_months;
            $payment = $monthlyRate > 0 ? $principal * ($monthlyRate * (1 + $monthlyRate) ** $term) / ((1 + $monthlyRate) ** $term - 1) : $principal / $term;
            $balance = $principal;
            for ($number = 1; $number <= $term; $number++) {
                $interest = round($balance * $monthlyRate, 2);
                $principalDue = $number === $term ? $balance : round($payment - $interest, 2);
                Installment::create([
                    'cooperative_id' => $application->cooperative_id,
                    'loan_id' => $loan->id,
                    'number' => $number,
                    'due_date' => today()->addMonths($number),
                    'principal_due' => $principalDue,
                    'interest_due' => $interest,
                    'amount_paid' => 0,
                    'status' => 'pending',
                ]);
                $balance = max(0, round($balance - $principalDue, 2));
            }
            $this->audit->record('loan.approved_disbursed', $loan, ['amount' => $application->amount, 'reason' => $reason]);

            return $loan;
        });
    }

    public function reject(LoanApplication $application, string $reason): void
    {
        $application->update(['status' => 'rejected', 'decided_by' => auth()->id(), 'decision_reason' => $reason, 'decided_at' => now()]);
        $this->audit->record('loan.rejected', $application, ['reason' => $reason]);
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

    public function pay(Loan $loan, float $amount, LoanPaymentMode $mode = LoanPaymentMode::Installments): Payment
    {
        if (! is_finite($amount) || $amount < 0.01) {
            throw ValidationException::withMessages(['amount' => 'El monto del pago debe ser de al menos RD$ 0.01.']);
        }

        return DB::transaction(function () use ($loan, $amount, $mode) {
            $loan = Loan::query()->lockForUpdate()->findOrFail($loan->id);
            $installments = $loan->unpaidInstallments()->orderBy('number')->lockForUpdate()->get();
            $payoff = $installments->sum(fn (Installment $item) => LoanAmortization::scheduledTotal($item) - LoanAmortization::cents($item->amount_paid));
            if ($loan->status !== 'active' || $payoff <= 0) {
                throw ValidationException::withMessages(['amount' => 'Este préstamo no tiene cuotas pendientes para cobrar.']);
            }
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
