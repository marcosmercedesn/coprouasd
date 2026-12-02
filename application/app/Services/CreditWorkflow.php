<?php

namespace App\Services;

use App\Models\Document;
use App\Models\LoanApplication;
use App\Models\LoanProduct;
use App\Models\Membership;
use App\Models\ScoreVersion;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreditWorkflow
{
    public function __construct(private ScoreService $scores, private AuditService $audit, private LoanService $loans) {}

    public function submit(User $user, int $membershipId, int $productId, string $amount, int $termMonths, string $purpose): LoanApplication
    {
        return DB::transaction(function () use ($user, $membershipId, $productId, $amount, $termMonths, $purpose): LoanApplication {
            $membership = Membership::with('person')->where('status', 'active')->lockForUpdate()->find($membershipId);
            if (! $user->canViewMembership($membership)) {
                throw ValidationException::withMessages(['membershipId' => 'Selecciona una membresía activa disponible para tu usuario.']);
            }
            $product = LoanProduct::where('active', true)->lockForUpdate()->find($productId);
            if (! $product) {
                throw ValidationException::withMessages(['productId' => 'El producto no está disponible para nuevas solicitudes.']);
            }
            $terms = $product->terms();
            $this->validateAmountAndTerm($amount, $termMonths, $terms);
            $this->validateDocuments($membership, $terms);

            $score = ScoreVersion::where('active', true)->where('effective_at', '<=', now())->exists() ? $this->scores->calculate($membership->person) : null;
            $application = LoanApplication::create([
                'cooperative_id' => $membership->cooperative_id, 'membership_id' => $membership->id,
                'loan_product_id' => $product->id, 'product_terms' => $terms, 'amount' => $amount,
                'term_months' => $termMonths, 'purpose' => $purpose, 'status' => 'submitted',
                'score_snapshot' => $score?->score, 'score_calculation_id' => $score?->id,
                'recommendation' => match (true) {
                    $score?->score === null => 'No hay puntaje disponible; se requiere evaluación humana.',
                    $score->score >= 550 => 'Evaluación favorable sujeta a revisión humana.',
                    default => 'Revisión reforzada recomendada.',
                },
            ]);
            $this->audit->record('loan.submitted', $application, ['product_version' => $terms['version']]);

            return $application;
        });
    }

    public function transition(User $user, LoanApplication $application, string $action, ?string $reason): void
    {
        DB::transaction(function () use ($user, $application, $action, $reason): void {
            $membership = Membership::lockForUpdate()->findOrFail($application->membership_id);
            $application = LoanApplication::lockForUpdate()->findOrFail($application->id);
            $application->setRelation('membership', $membership);
            abort_unless($user->canViewMembership($application->membership), 404);
            abort_unless(in_array($action, $this->actions($user, $application), true), 403);

            if (in_array($action, ['approve', 'disburse', 'resubmit'], true)) {
                if ($application->membership->status !== 'active') {
                    throw ValidationException::withMessages(['review' => 'La membresía ya no está activa.']);
                }
                if ($application->product_terms === null) {
                    throw ValidationException::withMessages(['review' => 'La solicitud no tiene condiciones congeladas.']);
                }
                $this->validateAmountAndTerm($application->amount, $application->term_months, $application->product_terms, false);
                $this->validateDocuments($application->membership, $application->product_terms, $application->id);
            }
            if ($action === 'disburse') {
                $this->loans->disburse($application);

                return;
            }
            $attributes = match ($action) {
                'assess' => ['status' => 'assessed', 'assessment' => $reason, 'assessed_by' => $user->id, 'assessed_at' => now()],
                'approve' => ['status' => 'approved', 'decision_reason' => $reason, 'decided_by' => $user->id, 'decided_at' => now()],
                'return' => ['status' => 'returned', 'decision_reason' => $reason, 'decided_by' => $user->id, 'decided_at' => now()],
                'reject' => ['status' => 'rejected', 'decision_reason' => $reason, 'decided_by' => $user->id, 'decided_at' => now()],
                'cancel' => ['status' => 'cancelled', 'decision_reason' => $reason, 'decided_by' => $user->id, 'decided_at' => now()],
                'resubmit' => ['status' => 'submitted', 'assessment' => null, 'assessed_by' => null, 'assessed_at' => null, 'decision_reason' => null, 'decided_by' => null, 'decided_at' => null],
            };
            $application->update($attributes);
            $this->audit->record('loan.'.$application->status, $application, $reason === null ? [] : ['reason' => $reason]);
        });
    }

    public function actions(User $user, LoanApplication $application): array
    {
        $actions = match (true) {
            $application->status === 'submitted' && $user->role === 'loan_officer' => ['assess'],
            $application->status === 'assessed' && $user->role === 'cooperative_admin' && $user->id !== $application->assessed_by => ['approve', 'return', 'reject'],
            $application->status === 'approved' && $user->role === 'cashier' && $application->decided_by !== null && $user->id !== $application->decided_by && $user->id !== $application->assessed_by && ! $application->loan()->exists() => ['disburse'],
            $application->status === 'returned' && $user->hasAnyRole('member', 'loan_officer', 'cooperative_admin') => ['resubmit'],
            default => [],
        };
        if ($user->role === 'cooperative_admin' && in_array($application->status, LoanApplication::OPEN_STATUSES, true)
            && ! $application->loan()->exists() && $application->membership->departures()->where('status', 'pending')->exists()) {
            $actions[] = 'cancel';
        }

        return $actions;
    }

    public function simulate(LoanProduct $product, string $amount, int $termMonths): float
    {
        $this->validateAmountAndTerm($amount, $termMonths, $product->terms());

        return LoanService::monthlyPayment((float) $amount, (float) $product->annual_rate / 1200, $termMonths);
    }

    private function validateAmountAndTerm(string $amount, int $term, array $terms, bool $isIntake = true): void
    {
        $errors = [];
        if ((float) $amount < (float) $terms['minimum_amount'] || (float) $amount > (float) $terms['maximum_amount']) {
            $errors[$isIntake ? 'amount' : 'review'][] = 'El monto debe estar entre RD$ '.number_format($terms['minimum_amount'], 2).' y RD$ '.number_format($terms['maximum_amount'], 2).'.';
        }
        if ($term < $terms['minimum_term_months'] || $term > $terms['maximum_term_months']) {
            $errors[$isIntake ? 'termMonths' : 'review'][] = 'El plazo debe estar entre '.$terms['minimum_term_months'].' y '.$terms['maximum_term_months'].' meses.';
        }
        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }

    private function validateDocuments(Membership $membership, array $terms, ?int $applicationId = null): void
    {
        if ($terms['required_documents'] === []) {
            return;
        }
        $types = $membership->documents()->where(fn ($query) => $query->whereNull('loan_application_id')
            ->when($applicationId !== null, fn ($query) => $query->orWhere('loan_application_id', $applicationId)))->pluck('type')->all();
        $missing = array_diff($terms['required_documents'], $types);
        if ($missing !== []) {
            $labels = array_map(fn (string $type) => Document::TYPE_LABELS[$type], $missing);
            throw ValidationException::withMessages([
                $applicationId === null ? 'productId' : 'review' => 'Faltan documentos del expediente: '.implode(', ', $labels).'.',
            ]);
        }
    }
}
