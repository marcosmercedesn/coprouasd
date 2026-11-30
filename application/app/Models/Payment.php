<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCooperative;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Payment extends Model
{
    use BelongsToCooperative;

    protected $fillable = ['cooperative_id', 'loan_id', 'user_id', 'reference', 'amount', 'principal_applied', 'interest_applied', 'paid_at', 'mode', 'extra_principal', 'submission_key', 'before_payment'];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'principal_applied' => 'decimal:2', 'interest_applied' => 'decimal:2', 'paid_at' => 'datetime', 'mode' => LoanPaymentMode::class, 'extra_principal' => 'decimal:2', 'before_payment' => 'array'];
    }

    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }

    public function reversal(): HasOne
    {
        return $this->hasOne(LoanPaymentReversal::class);
    }
}
