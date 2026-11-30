<?php

namespace App\Services;

use App\Models\Installment;
use App\Models\LoanPaymentMode;
use Illuminate\Support\Collection;

class LoanAmortization
{
    /** @param Collection<int, Installment> $future */
    public function rebuild(Collection $future, int $balance, float $monthlyRate, LoanPaymentMode $mode): void
    {
        $slots = $future->map(function (Installment $installment): array {
            $paid = self::cents($installment->amount_paid);
            $interestPaid = min($paid, self::cents($installment->interest_due));

            return ['installment' => $installment, 'interestPaid' => $interestPaid, 'principalPaid' => $paid - $interestPaid];
        })->values();

        $target = match (true) {
            $balance === 0 => 0,
            $mode === LoanPaymentMode::ReducePayment => $this->levelPayment($slots, $balance, $monthlyRate),
            default => self::scheduledTotal($slots->first()['installment']),
        };

        foreach ($slots as $index => $slot) {
            $scheduledInterest = $this->interestDue($slot, $balance, $monthlyRate);
            $newPrincipal = $index === $slots->count() - 1
                ? $balance
                : $this->principalForPeriod($slot, $balance, $scheduledInterest, $target);
            $balance -= $newPrincipal;

            $scheduledPrincipal = $slot['principalPaid'] + $newPrincipal;
            $paid = $slot['principalPaid'] + $slot['interestPaid'];
            $total = $scheduledPrincipal + $scheduledInterest;
            if ($total === 0) {
                $slot['installment']->delete();
            } else {
                $slot['installment']->update([
                    'principal_due' => $scheduledPrincipal / 100,
                    'interest_due' => $scheduledInterest / 100,
                    'status' => $paid === $total ? 'paid' : ($paid > 0 ? 'partial' : 'pending'),
                ]);
            }
        }
    }

    private function levelPayment(Collection $slots, int $balance, float $monthlyRate): int
    {
        $low = 0;
        $high = $balance + (int) round($balance * $monthlyRate) + $slots->max(fn (array $slot) => $slot['principalPaid'] + $slot['interestPaid']);

        // Find a level payment in cents using the same rounding and credits as the posted schedule.
        while ($low < $high) {
            $mid = $low + intdiv($high - $low, 2);
            if ($this->remainingAfter($slots, $balance, $monthlyRate, $mid) === 0) {
                $high = $mid;
            } else {
                $low = $mid + 1;
            }
        }

        // Reserve the original final due date even when a tiny balance would round to an early payoff.
        return $this->remainingAfter($slots->slice(0, -1), $balance, $monthlyRate, $low) === 0 ? $low - 1 : $low;
    }

    private function remainingAfter(Collection $slots, int $balance, float $monthlyRate, int $target): int
    {
        foreach ($slots as $slot) {
            $balance -= $this->principalForPeriod($slot, $balance, $this->interestDue($slot, $balance, $monthlyRate), $target);
        }

        return $balance;
    }

    private function interestDue(array $slot, int $balance, float $monthlyRate): int
    {
        return max($slot['interestPaid'], (int) round($balance * $monthlyRate));
    }

    private function principalForPeriod(array $slot, int $balance, int $interestDue, int $target): int
    {
        return min($balance, max(0, $target - $slot['principalPaid'] - $interestDue));
    }

    public static function cents(float|string $amount): int
    {
        return (int) round((float) $amount * 100);
    }

    public static function scheduledTotal(Installment $installment): int
    {
        return self::cents($installment->principal_due) + self::cents($installment->interest_due);
    }
}
