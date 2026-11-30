<?php

namespace App\Services;

use App\Models\Installment;
use App\Models\Loan;
use App\Models\LoanApplication;
use App\Models\Membership;
use App\Models\Person;
use App\Models\SavingsAccount;
use App\Models\ScoreCalculation;
use App\Models\ScoreVersion;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class ScoreService
{
    public function __construct(private AuditService $audit) {}

    public function calculate(Person $person): ScoreCalculation
    {
        $user = auth()->user();
        $membership = $person->memberships()->where('status', 'active')->first();
        abort_unless($user?->hasAnyRole('loan_officer', 'cooperative_admin', 'member') && $user->canViewMembership($membership), 403);

        return DB::transaction(function () use ($person, $membership): ScoreCalculation {
            $person = Person::lockForUpdate()->findOrFail($person->id);

            return $this->calculateForMembership($person, $membership);
        });
    }

    public function visibleResults(Membership $membership): HasMany
    {
        $person = $membership->person;
        $query = $person->scoreCalculations();
        if ($person->score_sharing_authorized_at !== null) {
            $query->where('consolidated', true)->where('calculated_at', '>=', $person->score_sharing_authorized_at);
        } else {
            $query->where('consolidated', false)->where(function ($scope) use ($membership, $person): void {
                $scope->where('cooperative_id', $membership->cooperative_id);
                if ($person->memberships()->withoutGlobalScope('cooperative')->count() === 1) {
                    $scope->orWhereNull('cooperative_id');
                }
            });
        }

        return $query->latest('calculated_at')->latest('id');
    }

    private function calculateForMembership(Person $person, Membership $membership): ScoreCalculation
    {
        $version = ScoreVersion::where('active', true)->where('effective_at', '<=', now())->latest('effective_at')->firstOrFail();
        $consolidated = $person->score_sharing_authorized_at !== null;
        $membershipIds = $consolidated
            ? $person->memberships()->withoutGlobalScope('cooperative')->where('status', 'active')->select('id')
            : [$membership->id];
        $months = max(0, $person->created_at->copy()->startOfDay()->diffInMonths(today()));
        $savings = (float) SavingsAccount::withoutGlobalScope('cooperative')->whereIn('membership_id', $membershipIds)->sum('balance');
        $applications = LoanApplication::withoutGlobalScope('cooperative')->whereIn('membership_id', $membershipIds)->select('id');
        $loans = Loan::withoutGlobalScope('cooperative')->whereIn('loan_application_id', $applications)->where('status', 'active');
        $loanCount = (clone $loans)->count();
        $due = (float) Installment::withoutGlobalScope('cooperative')->whereIn('loan_id', (clone $loans)->select('id'))
            ->where('status', '!=', 'paid')->whereDate('due_date', '<', today())
            ->sum(DB::raw(Installment::REMAINING_BALANCE_SQL));
        $debt = (float) $loans->sum('outstanding_balance');
        $context = ['cooperative_id' => $consolidated ? null : $membership->cooperative_id, 'consolidated' => $consolidated];

        if ($months < 1 && $savings <= 0 && $loanCount === 0) {
            $calculation = ScoreCalculation::create([
                'person_id' => $person->id, 'score_version_id' => $version->id, 'score' => null,
                'category' => 'Sin historial suficiente', 'confidence' => 20,
                'factors' => ['historial' => 0], 'input_snapshot' => compact('months', 'savings', 'debt', 'due'), 'calculated_at' => now(),
            ] + $context);
            $this->audit->record('score.calculated', $calculation, ['score' => null], 'Evaluación financiera sin historial suficiente');

            return $calculation;
        }

        $income = max(1, (float) $person->monthly_income);
        $factors = [
            'cumplimiento' => max(0, 100 - min(100, $due / $income * 100)),
            'capacidad' => max(0, 100 - min(100, ($debt / max(1, $income * 12)) * 100)),
            'ahorros' => min(100, ($savings / max(1, $income * 3)) * 100),
            'exposicion' => max(0, 100 - min(100, $loanCount * 15)),
            'estabilidad' => min(100, $months / 24 * 100),
            'resiliencia' => min(100, $savings / max(1, $income) * 100),
        ];
        $weightedValue = collect($version->weights)
            ->map(fn ($weight, $factor) => ($factors[$factor] ?? 0) * $weight / 100)
            ->sum();
        $score = (int) round($weightedValue * 10);
        $category = 'Crítico';
        foreach (['excelente' => 'Excelente', 'bueno' => 'Bueno', 'moderado' => 'Moderado', 'bajo' => 'Bajo'] as $key => $label) {
            if ($score >= $version->thresholds[$key]) {
                $category = $label;
                break;
            }
        }
        $calculation = ScoreCalculation::create([
            'person_id' => $person->id, 'score_version_id' => $version->id, 'score' => $score,
            'category' => $category, 'confidence' => min(100, 50 + $months * 2),
            'factors' => $factors, 'input_snapshot' => compact('months', 'savings', 'debt', 'due'), 'calculated_at' => now(),
        ] + $context);
        $this->audit->record('score.calculated', $calculation, ['person_id' => $person->id, 'score' => $score], 'Evaluación financiera');

        return $calculation;
    }
}
