<?php

namespace App\Livewire;

use App\Models\Document;
use App\Models\LoanApplication;
use App\Models\Membership;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Documents extends Component
{
    use WithFileUploads;
    use WithPagination;

    public $file;

    public ?int $membershipId = null;

    public ?int $applicationId = null;

    #[Url(except: '')]
    public string $search = '';

    public string $type = 'identification';

    public function mount(Request $request): void
    {
        if ($request->has('applicationId')) {
            $data = $request->validate(['applicationId' => ['required', 'integer', 'min:1']]);
            $application = LoanApplication::with('membership')->findOrFail($data['applicationId']);
            abort_unless($request->user()->canViewMembership($application->membership), 404);
            $this->applicationId = $application->id;
            $this->membershipId = $application->membership_id;
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatedMembershipId(): void
    {
        $this->reset('applicationId');
    }

    public function save(AuditService $audit): void
    {
        $user = auth()->user();
        abort_unless($user->hasAnyRole('cooperative_admin', 'loan_officer', 'member'), 403);
        $this->validate(['membershipId' => ['required', 'integer', 'min:1'], 'applicationId' => ['nullable', 'integer', 'min:1'], 'type' => ['required', 'in:identification,income,guarantee,other'], 'file' => ['required', 'file', 'mimes:pdf,png,jpg,jpeg', 'max:5120']]);
        $membership = Membership::findOrFail($this->membershipId);
        abort_unless($user->canViewMembership($membership), 404);
        if ($this->applicationId !== null && ! $membership->loanApplications()->whereKey($this->applicationId)->exists()) {
            $this->addError('applicationId', 'La solicitud no pertenece al socio seleccionado.');

            return;
        }
        $path = $this->file->store('documents/'.auth()->user()->cooperative_id);
        if ($path === false) {
            $this->addError('file', 'No se pudo almacenar el documento.');

            return;
        }
        $document = Document::create(['cooperative_id' => $user->cooperative_id, 'membership_id' => $membership->id, 'loan_application_id' => $this->applicationId, 'uploaded_by' => $user->id, 'type' => $this->type, 'name' => $this->file->getClientOriginalName(), 'path' => $path, 'mime_type' => $this->file->getMimeType(), 'size' => $this->file->getSize()]);
        $audit->record('document.uploaded', $document);
        $this->reset('file');
        session()->flash('success', 'El documento fue almacenado de forma privada.');
    }

    public function render()
    {
        $user = auth()->user();
        $memberships = Membership::with('person')->when($user->role === 'member', fn ($query) => $query->where('person_id', $user->person_id));
        $selectedMembership = $this->membershipId ? (clone $memberships)->find($this->membershipId) : null;
        $search = trim($this->search);
        $documents = Document::with(['membership.person'])
            ->whereIn('membership_id', (clone $memberships)->select('id'))
            ->when($search !== '', fn ($query) => $query->where(fn ($matches) => $matches
                ->whereLike('name', '%'.mb_substr($search, 0, 100).'%')
                ->orWhereHas('membership.person', fn ($person) => $person->nameContains(mb_substr($search, 0, 100)))))
            ->latest('id')->paginate(15);

        return view('livewire.documents', [
            'canUpload' => $user->hasAnyRole('cooperative_admin', 'loan_officer', 'member'),
            'memberships' => $memberships->get(),
            'applications' => $selectedMembership ? $selectedMembership->loanApplications()->latest('id')->get() : collect(),
            'documents' => $documents,
        ])->layout('components.layouts.app', ['title' => 'Documentos']);
    }
}
