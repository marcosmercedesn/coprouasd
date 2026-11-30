<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Person extends Model
{
    protected $fillable = ['document_type', 'document_number', 'first_name', 'last_name', 'email', 'phone', 'birth_date', 'address', 'monthly_income'];

    protected function casts(): array
    {
        return ['birth_date' => 'date', 'monthly_income' => 'decimal:2', 'score_sharing_authorized_at' => 'datetime'];
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(Membership::class);
    }

    public function scoreCalculations(): HasMany
    {
        return $this->hasMany(ScoreCalculation::class);
    }

    public function scopeNameContains(Builder $person, string $part): Builder
    {
        return $person->where(fn ($name) => $name
            ->whereLike('first_name', "%{$part}%")->orWhereLike('last_name', "%{$part}%"));
    }

    public function getFullNameAttribute(): string
    {
        return "$this->first_name $this->last_name";
    }
}
