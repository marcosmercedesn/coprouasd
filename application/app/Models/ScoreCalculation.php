<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScoreCalculation extends Model
{
    protected $fillable = ['person_id', 'score_version_id', 'score', 'category', 'confidence', 'factors', 'input_snapshot', 'calculated_at'];

    protected function casts(): array
    {
        return ['confidence' => 'decimal:2', 'factors' => 'array', 'input_snapshot' => 'array', 'calculated_at' => 'datetime'];
    }

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }

    public function version(): BelongsTo
    {
        return $this->belongsTo(ScoreVersion::class, 'score_version_id');
    }
}
