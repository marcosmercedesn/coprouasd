<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCooperative;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Loan extends Model
{
    use BelongsToCooperative;

    protected $fillable = ['cooperative_id', 'loan_application_id', 'loan_number', 'principal', 'annual_rate', 'outstanding_balance', 'status', 'disbursed_at'];

    protected function casts(): array
    {
        return ['principal' => 'decimal:2', 'annual_rate' => 'decimal:4', 'outstanding_balance' => 'decimal:2', 'disbursed_at' => 'date'];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(LoanApplication::class, 'loan_application_id');
    }

    public function installments(): HasMany
    {
        return $this->hasMany(Installment::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
