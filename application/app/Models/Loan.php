<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCooperative;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Loan extends Model
{
    use BelongsToCooperative;

    public const STATUS_LABELS = ['active' => 'Activo', 'paid' => 'Pagado'];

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

    public function unpaidInstallments(): HasMany
    {
        return $this->installments()->where('status', '!=', 'paid');
    }

    public function overdueInstallments(): HasMany
    {
        return $this->unpaidInstallments()->whereDate('due_date', '<', today());
    }

    public function payoffAmount(): float
    {
        return round((float) $this->unpaidInstallments()->sum(DB::raw(Installment::REMAINING_BALANCE_SQL)), 2);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function scopeSearchBorrowerOrNumber(Builder $loans, string $search): Builder
    {
        foreach (Str::of($search)->squish()->explode(' ')->filter(fn ($term) => $term !== '') as $term) {
            $loans->where(fn ($query) => $query->whereLike('loan_number', "%{$term}%")
                ->orWhereHas('application.membership.person', fn ($person) => $person->nameContains($term)));
        }

        return $loans;
    }
}
