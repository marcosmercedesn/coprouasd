<?php

namespace App\Livewire;

use App\Models\Membership;
use App\Models\Person;
use App\Models\ScoreVersion;
use App\Services\AuditService;
use App\Services\ScoreService;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Locked;
use Livewire\Component;

class Scores extends Component
{
    public ?int $membershipId = null;

    #[Locked]
    public ?int $inspectedId = null;

    public function mount(ScoreService $scores, AuditService $audit): void
    {
        if (auth()->user()->role === 'member') {
            $this->membershipId = Membership::where('status', 'active')->where('person_id', auth()->user()->person_id)->value('id');
            if ($this->membershipId !== null) {
                $this->consult($scores, $audit);
            }
        }
    }

    public function consult(ScoreService $scores, AuditService $audit): void
    {
        $membership = $this->authorizedMembership();
        $this->inspectedId = $membership->id;
        if ($result = $scores->visibleResults($membership)->first()) {
            $audit->record('score.consulted', $result, [], 'Consulta del expediente financiero');
        }
    }

    public function calculate(ScoreService $scores): void
    {
        abort_unless(auth()->user()->hasAnyRole('cooperative_admin', 'loan_officer', 'member'), 403);
        $membership = $this->authorizedMembership();
        if (! ScoreVersion::where('active', true)->where('effective_at', '<=', now())->exists()) {
            $this->addError('membershipId', 'No hay un modelo de score activo.');

            return;
        }
        $scores->calculate($membership->person);
        $this->inspectedId = $membership->id;
        session()->flash('success', 'El score fue recalculado con la versión activa.');
    }

    public function changeConsent(bool $authorized, AuditService $audit): void
    {
        abort_unless(auth()->user()->role === 'member', 403);
        $membership = $this->authorizedMembership();
        DB::transaction(function () use ($membership, $authorized, $audit): void {
            $person = Person::lockForUpdate()->findOrFail($membership->person_id);
            if (($person->score_sharing_authorized_at !== null) !== $authorized) {
                $person->forceFill(['score_sharing_authorized_at' => $authorized ? now() : null])->save();
                $audit->record('score.consent_changed', $membership, ['authorized' => $authorized]);
            }
        });
        $this->inspectedId = $membership->id;
        session()->flash('success', $authorized ? 'Consolidación autorizada. Recalcula para consultar el nuevo alcance.' : 'Consolidación desactivada. No se mostrarán resultados consolidados nuevos ni anteriores en esta consulta.');
    }

    private function authorizedMembership(): Membership
    {
        $this->validate(['membershipId' => ['required', 'integer', 'min:1']], ['membershipId.required' => 'Selecciona un socio activo.']);
        $membership = Membership::with('person')->where('status', 'active')->find($this->membershipId);
        abort_unless(auth()->user()->canViewMembership($membership), 404);

        return $membership;
    }

    public function render(ScoreService $scores)
    {
        $user = auth()->user();
        $memberships = Membership::with('person')->where('status', 'active')
            ->when($user->role === 'member', fn ($query) => $query->where('person_id', $user->person_id))->get();
        $selected = $memberships->firstWhere('id', $this->inspectedId);

        return view('livewire.scores', [
            'memberships' => $memberships, 'selected' => $selected,
            'calculations' => $selected ? $scores->visibleResults($selected)->with('version')->limit(10)->get() : collect(),
            'canRecalculate' => $user->hasAnyRole('cooperative_admin', 'loan_officer', 'member'),
        ])->layout('components.layouts.app', ['title' => 'Score financiero']);
    }
}
