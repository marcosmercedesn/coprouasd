<?php

namespace App\Livewire;

use App\Models\Document;
use App\Models\Membership;
use App\Services\AuditService;
use Livewire\Component;
use Livewire\WithFileUploads;

class Documents extends Component
{
    use WithFileUploads;

    public $file;

    public ?int $membershipId = null;

    public string $type = 'identification';

    public function save(AuditService $audit): void
    {
        $this->validate(['membershipId' => ['required', 'exists:memberships,id'], 'type' => ['required', 'in:identification,income,guarantee,other'], 'file' => ['required', 'file', 'mimes:pdf,png,jpg,jpeg', 'max:5120']]);
        $membership = Membership::findOrFail($this->membershipId);
        abort_unless(auth()->user()->hasAnyRole('cooperative_admin', 'loan_officer') || auth()->user()->person_id === $membership->person_id, 403);
        $path = $this->file->store('documents/'.auth()->user()->cooperative_id);
        $document = Document::create(['cooperative_id' => auth()->user()->cooperative_id, 'membership_id' => $membership->id, 'uploaded_by' => auth()->id(), 'type' => $this->type, 'name' => $this->file->getClientOriginalName(), 'path' => $path, 'mime_type' => $this->file->getMimeType(), 'size' => $this->file->getSize()]);
        $audit->record('document.uploaded', $document);
        $this->reset(['file', 'membershipId']);
        session()->flash('success', 'El documento fue almacenado de forma privada.');
    }

    public function render()
    {
        $personId = auth()->user()->role === 'member' ? auth()->user()->person_id : null;
        $memberships = Membership::with('person')->when($personId, fn ($query) => $query->where('person_id', $personId))->get();

        return view('livewire.documents', ['memberships' => $memberships, 'documents' => Document::with(['membership.person', 'uploader'])->whereIn('membership_id', $memberships->pluck('id'))->latest()->get()])->layout('components.layouts.app', ['title' => 'Documentos']);
    }
}
