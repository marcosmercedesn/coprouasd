<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCooperative;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Membership extends Model
{
    use BelongsToCooperative;

    public const STATUS_LABELS = ['pending' => 'Pendiente de afiliación', 'active' => 'Activo', 'rejected' => 'Rechazada', 'suspended' => 'Suspendida', 'withdrawn' => 'Retirada'];

    public const STATUS_TRANSITIONS = ['pending' => ['active', 'rejected'], 'active' => ['suspended', 'withdrawn'], 'suspended' => ['active', 'withdrawn']];

    protected $fillable = ['cooperative_id', 'person_id', 'member_number', 'status', 'joined_at', 'decision_reason'];

    protected function casts(): array
    {
        return ['joined_at' => 'date'];
    }

    public function cooperative(): BelongsTo
    {
        return $this->belongsTo(Cooperative::class);
    }

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }

    public function savingsAccounts(): HasMany
    {
        return $this->hasMany(SavingsAccount::class);
    }

    public function loanApplications(): HasMany
    {
        return $this->hasMany(LoanApplication::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function correctionRequests(): HasMany
    {
        return $this->hasMany(MemberCorrectionRequest::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(MembershipNote::class);
    }
}
