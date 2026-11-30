<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCooperative;
use Illuminate\Database\Eloquent\Model;

class MemberCorrectionRequest extends Model
{
    use BelongsToCooperative;

    public const KINDS = ['profile' => 'Datos personales', 'score' => 'Información del score'];

    public const STATUSES = ['pending' => 'Pendiente', 'approved' => 'Aprobada', 'rejected' => 'Rechazada'];

    protected $fillable = ['membership_id', 'user_id', 'resolved_by', 'kind', 'description', 'status', 'resolution', 'resolved_at'];

    protected function casts(): array
    {
        return ['resolved_at' => 'datetime'];
    }
}
