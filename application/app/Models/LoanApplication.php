<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCooperative;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class LoanApplication extends Model
{
    use BelongsToCooperative;

    protected $fillable = ['cooperative_id', 'membership_id', 'loan_product_id', 'decided_by', 'amount', 'term_months', 'purpose', 'status', 'score_snapshot', 'recommendation', 'decision_reason', 'decided_at'];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'decided_at' => 'datetime'];
    }

    public function membership(): BelongsTo
    {
        return $this->belongsTo(Membership::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(LoanProduct::class, 'loan_product_id');
    }

    public function loan(): HasOne
    {
        return $this->hasOne(Loan::class);
    }
}
