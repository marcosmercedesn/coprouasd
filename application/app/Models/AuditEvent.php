<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCooperative;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditEvent extends Model
{
    use BelongsToCooperative;

    protected $fillable = ['cooperative_id', 'user_id', 'action', 'auditable_type', 'auditable_id', 'result', 'purpose', 'metadata', 'ip_address'];

    protected function casts(): array
    {
        return ['metadata' => 'array'];
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function recordLink(): ?string
    {
        if ($this->auditable_id === null) {
            return null;
        }

        return match ($this->auditable_type) {
            Membership::class => route('members.show', $this->auditable_id),
            Loan::class => route('loans.show', $this->auditable_id),
            LoanApplication::class => route('loans.applications.show', $this->auditable_id),
            SavingsAccount::class => route('savings.show', $this->auditable_id),
            LoanPaymentReversal::class => isset($this->metadata['loan_id']) ? route('loans.show', $this->metadata['loan_id']) : null,
            MemberCorrectionRequest::class => isset($this->metadata['membership_id']) ? route('members.show', $this->metadata['membership_id']).'#correcciones' : null,
            default => null,
        };
    }
}
