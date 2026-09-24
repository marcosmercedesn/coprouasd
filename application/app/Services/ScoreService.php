<?php

namespace App\Services;

use App\Models\Person;
use App\Models\ScoreCalculation;
use App\Models\ScoreVersion;

class ScoreService
{
    public function __construct(private AuditService $audit) {}

    public function calculate(Person $person): ScoreCalculation
    {
        $version = ScoreVersion::where('active', true)->firstOrFail();
        $memberships = $person->memberships()->withoutGlobalScopes()->with(['savingsAccounts', 'loanApplications.loan.installments'])->get();
        $months = max(0, $person->created_at->diffInMonths(now()));
        $savings = (float) $memberships->flatMap->savingsAccounts->sum('balance');
        $loans = $memberships->flatMap->loanApplications->pluck('loan')->filter();
        $installments = $loans->flatMap->installments;
        $due = $installments->where('due_date', '<', today())->sum(fn ($item) => max(0, (float) $item->principal_due + (float) $item->interest_due - (float) $item->amount_paid));
        $debt = (float) $loans->sum('outstanding_balance');

        if ($months < 1 && $savings <= 0 && $loans->isEmpty()) {
            return ScoreCalculation::create([
                'person_id' => $person->id, 'score_version_id' => $version->id, 'score' => null,
                'category' => 'Sin historial suficiente', 'confidence' => 20,
                'factors' => ['historial' => 0], 'input_snapshot' => compact('months', 'savings', 'debt', 'due'), 'calculated_at' => now(),
            ]);
        }

        $income = max(1, (float) $person->monthly_income);
        $factors = [
            'cumplimiento' => max(0, 100 - min(100, $due / $income * 100)),
            'capacidad' => max(0, 100 - min(100, ($debt / max(1, $income * 12)) * 100)),
            'ahorros' => min(100, ($savings / max(1, $income * 3)) * 100),
            'exposicion' => max(0, 100 - min(100, $loans->count() * 15)),
            'estabilidad' => min(100, $months / 24 * 100),
            'resiliencia' => min(100, $savings / max(1, $income) * 100),
        ];
        $weightedValue = collect($version->weights)
            ->map(fn ($weight, $factor) => ($factors[$factor] ?? 0) * $weight / 100)
            ->sum();
        $score = (int) round($weightedValue * 10);
        $category = match (true) {
            $score >= 850 => 'Excelente', $score >= 700 => 'Bueno', $score >= 550 => 'Moderado', $score >= 400 => 'Bajo', default => 'Crítico'
        };
        $calculation = ScoreCalculation::create([
            'person_id' => $person->id, 'score_version_id' => $version->id, 'score' => $score,
            'category' => $category, 'confidence' => min(100, 50 + $months * 2),
            'factors' => $factors, 'input_snapshot' => compact('months', 'savings', 'debt', 'due'), 'calculated_at' => now(),
        ]);
        $this->audit->record('score.calculated', $calculation, ['person_id' => $person->id, 'score' => $score], 'Evaluación financiera');

        return $calculation;
    }
}
