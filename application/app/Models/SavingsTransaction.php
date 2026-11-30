<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCooperative;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class SavingsTransaction extends Model
{
    use BelongsToCooperative;

    public const TYPE_LABELS = ['deposit' => 'Depósito', 'withdrawal' => 'Retiro', 'reversal' => 'Reverso'];

    protected $fillable = ['cooperative_id', 'savings_account_id', 'user_id', 'reversal_of_id', 'reference', 'type', 'amount', 'balance_after', 'description', 'effective_at', 'submission_key'];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'balance_after' => 'decimal:2', 'effective_at' => 'datetime'];
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(SavingsAccount::class, 'savings_account_id');
    }

    public function reversalOf(): BelongsTo
    {
        return $this->belongsTo(self::class, 'reversal_of_id');
    }

    public function reversal(): HasOne
    {
        return $this->hasOne(self::class, 'reversal_of_id');
    }
}
