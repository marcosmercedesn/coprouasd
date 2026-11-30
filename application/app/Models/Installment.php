<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCooperative;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Installment extends Model
{
    use BelongsToCooperative;

    public const REMAINING_BALANCE_SQL = '(principal_due + interest_due) - amount_paid';

    protected $fillable = ['cooperative_id', 'loan_id', 'number', 'due_date', 'principal_due', 'interest_due', 'amount_paid', 'status'];

    protected function casts(): array
    {
        return ['due_date' => 'date', 'principal_due' => 'decimal:2', 'interest_due' => 'decimal:2', 'amount_paid' => 'decimal:2'];
    }

    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }
}
