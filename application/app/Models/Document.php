<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCooperative;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    use BelongsToCooperative;

    public const TYPE_LABELS = ['identification' => 'Identificación', 'income' => 'Ingresos', 'guarantee' => 'Garantía', 'other' => 'Otro'];

    protected $fillable = ['cooperative_id', 'membership_id', 'loan_application_id', 'uploaded_by', 'type', 'name', 'path', 'mime_type', 'size'];

    public function membership(): BelongsTo
    {
        return $this->belongsTo(Membership::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
