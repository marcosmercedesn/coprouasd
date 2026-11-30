<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCooperative;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoanPaymentReversal extends Model
{
    use BelongsToCooperative;

    protected $fillable = ['cooperative_id', 'payment_id', 'user_id', 'reference', 'reason'];

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }
}
