<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

trait BelongsToCooperative
{
    protected static function bootBelongsToCooperative(): void
    {
        static::addGlobalScope('cooperative', function (Builder $builder): void {
            $user = Auth::user();

            if ($user && $user->role !== 'platform_admin') {
                $builder->where($builder->qualifyColumn('cooperative_id'), $user->cooperative_id);
            }
        });

        static::creating(function ($model): void {
            if (! $model->cooperative_id && Auth::user()?->cooperative_id) {
                $model->cooperative_id = Auth::user()->cooperative_id;
            }
        });
    }
}
