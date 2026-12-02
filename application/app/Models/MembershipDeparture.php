<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCooperative;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MembershipDeparture extends Model
{
    use BelongsToCooperative;

    public const STATUS_LABELS = ['pending' => 'Pendiente', 'approved' => 'Aprobada', 'rejected' => 'Rechazada'];

    protected $fillable = ['user_id', 'resolved_by', 'status', 'reason', 'resolution', 'resolved_at'];

    protected function casts(): array
    {
        return ['resolved_at' => 'datetime'];
    }

    public function membership(): BelongsTo
    {
        return $this->belongsTo(Membership::class);
    }
}
