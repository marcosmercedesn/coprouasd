<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCooperative;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class SavingsAccount extends Model
{
    use BelongsToCooperative;

    protected $fillable = ['cooperative_id', 'membership_id', 'account_number', 'product_name', 'currency', 'balance', 'status'];

    protected function casts(): array
    {
        return ['balance' => 'decimal:2'];
    }

    public function membership(): BelongsTo
    {
        return $this->belongsTo(Membership::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(SavingsTransaction::class);
    }

    public function scopeSearchMemberOrAccount(Builder $accounts, string $search): Builder
    {
        $search = Str::squish($search);
        if ($search === '') {
            return $accounts;
        }

        return $accounts->where(fn ($matches) => $matches
            ->whereLike('account_number', "%{$search}%")
            ->orWhereHas('membership', fn ($membership) => $membership
                ->whereLike('member_number', "%{$search}%")
                ->orWhereHas('person', function ($person) use ($search): void {
                    foreach (explode(' ', $search) as $part) {
                        $person->nameContains($part);
                    }
                })));
    }
}
