<?php

namespace App\Livewire;

use App\Models\AuditEvent;
use App\Models\User;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class AuditLog extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $actor = '';

    #[Url(except: '')]
    public string $from = '';

    #[Url(except: '')]
    public string $until = '';

    public function applyFilters(): void
    {
        $this->validate([
            'search' => ['nullable', 'string', 'max:100'], 'actor' => ['nullable', 'integer', 'min:1'],
            'from' => ['nullable', 'date_format:Y-m-d'], 'until' => ['nullable', 'date_format:Y-m-d', ...($this->from === '' ? [] : ['after_or_equal:from'])],
        ]);
        $this->resetPage();
    }

    public function render()
    {
        $validator = validator(['from' => $this->from, 'until' => $this->until, 'actor' => $this->actor], [
            'from' => ['nullable', 'date_format:Y-m-d'], 'until' => ['nullable', 'date_format:Y-m-d'], 'actor' => ['nullable', 'integer'],
        ]);
        $invalid = $validator->fails() || ($this->from !== '' && $this->until !== '' && $this->from > $this->until) || mb_strlen($this->search) > 100;
        $events = AuditEvent::with('actor')->when($invalid, fn ($q) => $q->whereRaw('1 = 0'), fn ($q) => $q
            ->when($this->search !== '', fn ($query) => $query->whereLike('action', "%{$this->search}%"))
            ->when($this->actor !== '', fn ($query) => $query->where('user_id', $this->actor))
            ->when($this->from !== '', fn ($query) => $query->whereDate('created_at', '>=', $this->from))
            ->when($this->until !== '', fn ($query) => $query->whereDate('created_at', '<=', $this->until)));

        return view('livewire.audit-log', [
            'events' => $events->latest('id')->paginate(15), 'invalid' => $invalid,
            'actors' => User::where('cooperative_id', auth()->user()->cooperative_id)->orderBy('name')->get(),
        ])
            ->layout('components.layouts.app', ['title' => 'Auditoría']);
    }
}
