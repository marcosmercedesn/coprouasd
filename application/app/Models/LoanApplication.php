<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCooperative;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class LoanApplication extends Model
{
    use BelongsToCooperative;

    public const STATUS_LABELS = [
        'submitted' => 'En evaluación', 'assessed' => 'Pendiente de decisión', 'returned' => 'Requiere información',
        'approved' => 'Pendiente de desembolso', 'rejected' => 'Rechazada', 'disbursed' => 'Desembolsada', 'cancelled' => 'Cancelada',
    ];

    public const OPEN_STATUSES = ['submitted', 'assessed', 'returned', 'approved'];

    protected $fillable = ['cooperative_id', 'membership_id', 'loan_product_id', 'decided_by', 'amount', 'term_months', 'purpose', 'status', 'score_snapshot', 'score_calculation_id', 'recommendation', 'decision_reason', 'decided_at', 'product_terms', 'assessed_by', 'assessment', 'assessed_at', 'disbursed_by'];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'decided_at' => 'datetime', 'assessed_at' => 'datetime', 'product_terms' => 'array'];
    }

    public function membership(): BelongsTo
    {
        return $this->belongsTo(Membership::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(LoanProduct::class, 'loan_product_id');
    }

    public function loan(): HasOne
    {
        return $this->hasOne(Loan::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function productName(): string
    {
        return $this->product_terms['name'] ?? $this->product->name;
    }

    public function statusLabel(): string
    {
        return $this->status === 'approved' && $this->loan ? 'Desembolsada' : (self::STATUS_LABELS[$this->status] ?? $this->status);
    }
}
