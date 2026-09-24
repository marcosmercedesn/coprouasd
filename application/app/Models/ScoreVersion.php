<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScoreVersion extends Model
{
    protected $fillable = ['name', 'version', 'weights', 'thresholds', 'active', 'effective_at'];

    protected function casts(): array
    {
        return ['weights' => 'array', 'thresholds' => 'array', 'active' => 'boolean', 'effective_at' => 'datetime'];
    }
}
