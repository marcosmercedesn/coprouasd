<?php

namespace App\Services;

use App\Models\Installment;
use App\Models\Loan;
use App\Models\LoanApplication;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoanService
{
    public function __construct(private AuditService $audit) {}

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

    public function pay(Loan $loan, float $amount): Payment
    {
        if ($amount <= 0 || $loan->status !== 'active') {
            throw ValidationException::withMessages(['amount' => 'El pago no es válido para este préstamo.']);
        }

        return DB::transaction(function () use ($loan, $amount) {
            $loan = Loan::query()->lockForUpdate()->findOrFail($loan->id);
            $remaining = min($amount, (float) $loan->installments()->sum(DB::raw('(principal_due + interest_due) - amount_paid')));
            $originalAmount = $remaining;
            $principalApplied = 0.0;
            $interestApplied = 0.0;

            foreach ($loan->installments()->where('status', '!=', 'paid')->orderBy('number')->lockForUpdate()->get() as $installment) {
                if ($remaining <= 0) {
                    break;
                }
                $interestPending = max(0, (float) $installment->interest_due - min((float) $installment->amount_paid, (float) $installment->interest_due));
                $toInterest = min($remaining, $interestPending);
                $remaining -= $toInterest;
                $interestApplied += $toInterest;
                $principalAlready = max(0, (float) $installment->amount_paid - (float) $installment->interest_due);
                $principalPending = max(0, (float) $installment->principal_due - $principalAlready);
                $toPrincipal = min($remaining, $principalPending);
                $remaining -= $toPrincipal;
                $principalApplied += $toPrincipal;
                $newPaid = (float) $installment->amount_paid + $toInterest + $toPrincipal;
                $totalDue = (float) $installment->principal_due + (float) $installment->interest_due;
                $installment->update(['amount_paid' => $newPaid, 'status' => $newPaid >= $totalDue - 0.01 ? 'paid' : 'partial']);
            }

            $loan->update([
                'outstanding_balance' => max(0, (float) $loan->outstanding_balance - $principalApplied),
                'status' => (float) $loan->outstanding_balance - $principalApplied <= 0.01 ? 'paid' : 'active',
            ]);
            $payment = Payment::create([
                'cooperative_id' => $loan->cooperative_id,
                'loan_id' => $loan->id,
                'user_id' => auth()->id(),
                'reference' => (string) Str::uuid(),
                'amount' => $originalAmount,
                'principal_applied' => $principalApplied,
                'interest_applied' => $interestApplied,
                'paid_at' => now(),
            ]);
            $this->audit->record('loan.payment', $payment, ['amount' => $originalAmount, 'loan' => $loan->loan_number]);

            return $payment;
        });
    }
}
