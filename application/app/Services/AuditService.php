<?php

namespace App\Services;

use App\Models\AuditEvent;
use Illuminate\Database\Eloquent\Model;

class AuditService
{
    public function record(string $action, Model|string $subject, array $metadata = [], ?string $purpose = null): AuditEvent
    {
        $user = auth()->user();

        return AuditEvent::withoutGlobalScopes()->create([
            'cooperative_id' => $user?->cooperative_id ?? ($subject instanceof Model ? $subject->getAttribute('cooperative_id') : null),
            'user_id' => $user?->id,
            'action' => $action,
            'auditable_type' => $subject instanceof Model ? $subject::class : $subject,
            'auditable_id' => $subject instanceof Model ? $subject->getKey() : null,
            'result' => 'success',
            'purpose' => $purpose,
            'metadata' => $metadata,
            'ip_address' => request()?->ip(),
        ]);
    }
}
