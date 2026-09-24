<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCooperative;
use Illuminate\Database\Eloquent\Model;

class AuditEvent extends Model
{
    use BelongsToCooperative;

    protected $fillable = ['cooperative_id', 'user_id', 'action', 'auditable_type', 'auditable_id', 'result', 'purpose', 'metadata', 'ip_address'];

    protected function casts(): array
    {
        return ['metadata' => 'array'];
    }
}
