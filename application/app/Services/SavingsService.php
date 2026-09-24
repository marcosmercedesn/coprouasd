<?php

namespace App\Services;

use App\Models\SavingsAccount;
use App\Models\SavingsTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SavingsService
{
    public function __construct(private AuditService $audit) {}

    public function post(SavingsAccount $account, string $type, float $amount, string $description = ''): SavingsTransaction
    {
        if ($amount <= 0 || ! in_array($type, ['deposit', 'withdrawal'], true)) {
            throw ValidationException::withMessages(['amount' => 'La operación o el monto no es válido.']);
        }

        return DB::transaction(function () use ($account, $type, $amount, $description) {
            $account = SavingsAccount::query()->lockForUpdate()->findOrFail($account->id);
            $signedAmount = $type === 'deposit' ? $amount : -$amount;
            $newBalance = round((float) $account->balance + $signedAmount, 2);

            if ($newBalance < 0) {
                throw ValidationException::withMessages(['amount' => 'El saldo disponible es insuficiente.']);
            }

            $account->update(['balance' => $newBalance]);
            $transaction = SavingsTransaction::create([
                'cooperative_id' => $account->cooperative_id,
                'savings_account_id' => $account->id,
                'user_id' => auth()->id(),
                'reference' => (string) Str::uuid(),
                'type' => $type,
                'amount' => $amount,
                'balance_after' => $newBalance,
                'description' => $description,
                'effective_at' => now(),
            ]);
            $this->audit->record("savings.$type", $transaction, ['amount' => $amount, 'account' => $account->account_number]);

            return $transaction;
        });
    }

    public function reverse(SavingsTransaction $original, string $reason): SavingsTransaction
    {
        if ($original->reversal_of_id || SavingsTransaction::where('reversal_of_id', $original->id)->exists()) {
            throw ValidationException::withMessages(['transaction' => 'La operación ya fue reversada o es un reverso.']);
        }

        return DB::transaction(function () use ($original, $reason) {
            $account = SavingsAccount::query()->lockForUpdate()->findOrFail($original->savings_account_id);
            $delta = $original->type === 'deposit' ? -(float) $original->amount : (float) $original->amount;
            $newBalance = round((float) $account->balance + $delta, 2);
            if ($newBalance < 0) {
                throw ValidationException::withMessages(['transaction' => 'El reverso produciría un saldo negativo.']);
            }
            $account->update(['balance' => $newBalance]);
            $reversal = SavingsTransaction::create([
                'cooperative_id' => $account->cooperative_id,
                'savings_account_id' => $account->id,
                'user_id' => auth()->id(),
                'reversal_of_id' => $original->id,
                'reference' => (string) Str::uuid(),
                'type' => 'reversal',
                'amount' => $original->amount,
                'balance_after' => $newBalance,
                'description' => $reason,
                'effective_at' => now(),
            ]);
            $this->audit->record('savings.reversed', $reversal, ['original_reference' => $original->reference, 'reason' => $reason]);

            return $reversal;
        });
    }
}
