<?php

namespace App\Livewire;

use App\Models\Membership;
use App\Models\Person;
use App\Services\AuditService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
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

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function save(AuditService $audit): void
    {
        abort_unless(auth()->user()->hasAnyRole('cooperative_admin'), 403);
        $data = $this->validate(['document_number' => ['required', 'string', 'max:30'], 'first_name' => ['required', 'string', 'max:80'], 'last_name' => ['required', 'string', 'max:80'], 'email' => ['nullable', 'email', 'max:255'], 'phone' => ['nullable', 'string', 'max:30'], 'monthly_income' => ['required', 'numeric', 'min:0', 'max:999999999999.99', 'decimal:0,2']]);
        DB::transaction(function () use ($data, $audit) {
            $person = Person::firstOrCreate(['document_number' => $data['document_number']], $data);
            Person::lockForUpdate()->findOrFail($person->id);
            if (Membership::where('person_id', $person->id)->exists()) {
                throw ValidationException::withMessages(['document_number' => 'Ya existe una membresía con este documento. Busca su ficha en el directorio.']);
            }
            $membership = Membership::create(['cooperative_id' => auth()->user()->cooperative_id, 'person_id' => $person->id, 'member_number' => (string) Str::uuid(), 'status' => 'pending']);
            $membership->update(['member_number' => 'SOC-'.str_pad((string) $membership->id, 5, '0', STR_PAD_LEFT)]);
            $audit->record('membership.submitted', $membership);
        });
        session()->flash('success', 'Solicitud de afiliación registrada. Abre la ficha para decidirla.');
        $this->reset(['document_number', 'first_name', 'last_name', 'email', 'phone', 'monthly_income', 'showForm']);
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
