<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCooperative;
use Illuminate\Database\Eloquent\Model;

class LoanProduct extends Model
{
    use BelongsToCooperative;

    protected $fillable = ['cooperative_id', 'name', 'annual_rate', 'late_rate', 'minimum_amount', 'maximum_amount', 'minimum_term_months', 'maximum_term_months', 'active', 'required_documents'];

    protected function casts(): array
    {
        return ['annual_rate' => 'decimal:4', 'late_rate' => 'decimal:4', 'minimum_amount' => 'decimal:2', 'maximum_amount' => 'decimal:2', 'active' => 'boolean', 'required_documents' => 'array'];
    }

    public function terms(): array
    {
        return $this->only(['version', 'name', 'annual_rate', 'minimum_amount', 'maximum_amount', 'minimum_term_months', 'maximum_term_months'])
            + ['required_documents' => $this->required_documents ?? []];
    }
}
