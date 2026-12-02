<?php

namespace App\Services;

use App\Models\Membership;
use App\Models\SavingsAccount;
use App\Models\SavingsTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SavingsService
{
    public function __construct(private AuditService $audit) {}

    public function post(SavingsAccount $account, string $type, float $amount, string $description = '', ?string $submissionKey = null): SavingsTransaction
    {
        if ($amount <= 0 || ! in_array($type, ['deposit', 'withdrawal'], true)) {
            throw ValidationException::withMessages(['amount' => 'La operación o el monto no es válido.']);
        }

        return DB::transaction(function () use ($account, $type, $amount, $description, $submissionKey) {
            $membership = Membership::lockForUpdate()->findOrFail($account->membership_id);
            $account = SavingsAccount::lockForUpdate()->findOrFail($account->id);
            if ($submissionKey && ($existing = $account->transactions()->where('submission_key', $submissionKey)->first())) {
                return $existing;
            }
            if ($account->status !== 'active' || $membership->status !== 'active') {
                throw ValidationException::withMessages(['accountId' => 'Solo se permiten movimientos en cuentas y membresías activas.']);
            }
            $signedAmount = $type === 'deposit' ? $amount : -$amount;
            $newBalance = round((float) $account->balance + $signedAmount, 2);

            if ($newBalance < 0) {
                throw ValidationException::withMessages(['amount' => 'El saldo disponible es insuficiente.']);
            }
            if ($newBalance > 999999999999.99) {
                throw ValidationException::withMessages(['amount' => 'El movimiento supera el saldo máximo permitido.']);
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
                'submission_key' => $submissionKey,
                'effective_at' => now(),
            ]);
            $this->audit->record("savings.$type", $transaction, ['amount' => $amount, 'account' => $account->account_number]);

            return $transaction;
        });
    }

    public function reverse(SavingsTransaction $original, string $reason): SavingsTransaction
    {
        return DB::transaction(function () use ($original, $reason) {
            $membership = Membership::lockForUpdate()->findOrFail($original->account->membership_id);
            $account = SavingsAccount::query()->lockForUpdate()->findOrFail($original->savings_account_id);
            if ($membership->status === 'withdrawn') {
                throw ValidationException::withMessages(['transaction' => 'No se puede reversar un movimiento de un socio desvinculado.']);
            }
            if ($original->reversal_of_id || $original->reversal()->exists()) {
                throw ValidationException::withMessages(['transaction' => 'La operación ya fue reversada o es un reverso.']);
            }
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
