<?php

namespace App\Livewire;

use App\Models\Membership;
use App\Models\Person;
use App\Services\AuditService;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class Members extends Component
{
    use WithPagination;

    public string $search = '';

    public bool $showForm = false;

    public string $document_number = '';

    public string $first_name = '';

    public string $last_name = '';

    public string $email = '';

    public string $phone = '';

    public string $monthly_income = '';

    public function save(AuditService $audit): void
    {
        abort_unless(auth()->user()->hasAnyRole('cooperative_admin', 'platform_admin'), 403);
        $data = $this->validate(['document_number' => ['required', 'string', 'max:30'], 'first_name' => ['required', 'string', 'max:80'], 'last_name' => ['required', 'string', 'max:80'], 'email' => ['nullable', 'email'], 'phone' => ['nullable', 'string', 'max:30'], 'monthly_income' => ['required', 'numeric', 'min:0']]);
        DB::transaction(function () use ($data, $audit) {
            $person = Person::firstOrCreate(['document_number' => $data['document_number']], $data);
            $membership = Membership::create(['cooperative_id' => auth()->user()->cooperative_id, 'person_id' => $person->id, 'member_number' => 'SOC-'.str_pad((string) (Membership::withoutGlobalScopes()->count() + 1), 5, '0', STR_PAD_LEFT), 'status' => 'active', 'joined_at' => today()]);
            $audit->record('membership.created', $membership);
        });
        $this->reset(['document_number', 'first_name', 'last_name', 'email', 'phone', 'monthly_income', 'showForm']);
        session()->flash('success', 'El socio fue registrado correctamente.');
    }

    public function render()
    {
        $memberships = Membership::with('person')
            ->when(auth()->user()->role === 'member', fn ($query) => $query->where('person_id', auth()->user()->person_id))
            ->when($this->search, fn ($query) => $query->whereHas('person', fn ($person) => $person->where('first_name', 'like', "%{$this->search}%")->orWhere('last_name', 'like', "%{$this->search}%")->orWhere('document_number', 'like', "%{$this->search}%")))
            ->latest()->paginate(10);

        return view('livewire.members', compact('memberships'))->layout('components.layouts.app', ['title' => 'Socios']);
    }
}
