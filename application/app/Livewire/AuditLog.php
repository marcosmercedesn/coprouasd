<?php

namespace App\Livewire;

use App\Models\AuditEvent;
use Livewire\Component;
use Livewire\WithPagination;

class AuditLog extends Component
{
    use WithPagination;

    public string $search = '';

    public function render()
    {
        return view('livewire.audit-log', ['events' => AuditEvent::when($this->search, fn ($query) => $query->where('action', 'like', "%{$this->search}%"))->latest()->paginate(15)])
            ->layout('components.layouts.app', ['title' => 'Auditoría']);
    }
}
