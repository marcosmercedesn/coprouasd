<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Person extends Model
{
    protected $fillable = ['document_type', 'document_number', 'first_name', 'last_name', 'email', 'phone', 'birth_date', 'address', 'monthly_income'];

    protected function casts(): array
    {
        return ['birth_date' => 'date', 'monthly_income' => 'decimal:2'];
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(Membership::class);
    }

    public function scoreCalculations(): HasMany
    {
        return $this->hasMany(ScoreCalculation::class);
    }

    public function getFullNameAttribute(): string
    {
        return "$this->first_name $this->last_name";
    }
}
