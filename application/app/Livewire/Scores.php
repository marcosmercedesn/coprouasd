<?php

namespace App\Livewire;

use App\Models\Membership;
use App\Models\ScoreCalculation;
use App\Services\AuditService;
use App\Services\ScoreService;
use Livewire\Component;

class Scores extends Component
{
    public ?int $membershipId = null;

    public function calculate(ScoreService $service): void
    {
        $this->validate(['membershipId' => ['required', 'exists:memberships,id']]);
        $service->calculate(Membership::with('person')->findOrFail($this->membershipId)->person);
        session()->flash('success', 'El score fue recalculado con la versión activa.');
    }

    public function consult(int $calculationId, AuditService $audit): void
    {
        $calculation = ScoreCalculation::findOrFail($calculationId);
        abort_unless(auth()->user()->isPlatformAdmin() || $calculation->person->memberships()->where('cooperative_id', auth()->user()->cooperative_id)->exists(), 403);
        $audit->record('score.consulted', $calculation, [], 'Consulta autorizada');
    }

    public function render()
    {
        $personId = auth()->user()->role === 'member' ? auth()->user()->person_id : null;
        $memberships = Membership::with('person')->where('status', 'active')->when($personId, fn ($query) => $query->where('person_id', $personId))->get();

        return view('livewire.scores', ['memberships' => $memberships, 'calculations' => ScoreCalculation::with(['person', 'version'])->whereIn('person_id', $memberships->pluck('person_id'))->latest('calculated_at')->get()])
            ->layout('components.layouts.app', ['title' => 'Score financiero']);
    }
}
