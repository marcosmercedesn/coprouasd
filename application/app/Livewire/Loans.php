<?php

namespace App\Livewire;

use App\Models\Loan;
use App\Models\LoanApplication;
use App\Models\LoanProduct;
use App\Models\Membership;
use App\Services\AuditService;
use App\Services\LoanService;
use App\Services\ScoreService;
use Livewire\Component;

class Loans extends Component
{
    public ?int $membershipId = null;

    public ?int $productId = null;

    public ?int $paymentLoanId = null;

    public string $amount = '';

    public string $purpose = '';

    public string $decisionReason = '';

    public string $paymentAmount = '';

    public int $termMonths = 12;

    public function submit(ScoreService $scores, AuditService $audit): void
    {
        $data = $this->validate(['membershipId' => ['required', 'exists:memberships,id'], 'productId' => ['required', 'exists:loan_products,id'], 'amount' => ['required', 'numeric', 'min:1000'], 'termMonths' => ['required', 'integer', 'min:3', 'max:60'], 'purpose' => ['required', 'string', 'max:500']]);
        $membership = Membership::with('person')->findOrFail($data['membershipId']);
        $score = $membership->person->scoreCalculations()->latest('calculated_at')->first() ?? $scores->calculate($membership->person);
        $application = LoanApplication::create(['cooperative_id' => auth()->user()->cooperative_id, 'membership_id' => $data['membershipId'], 'loan_product_id' => $data['productId'], 'amount' => $data['amount'], 'term_months' => $data['termMonths'], 'purpose' => $data['purpose'], 'status' => 'submitted', 'score_snapshot' => $score->score, 'recommendation' => $score->score !== null && $score->score >= 550 ? 'Evaluación favorable sujeta a revisión humana.' : 'Revisión reforzada recomendada.']);
        $audit->record('loan.submitted', $application);
        $this->reset(['membershipId', 'productId', 'amount', 'purpose']);
        session()->flash('success', 'La solicitud fue enviada para revisión humana.');
    }

    public function approve(int $id, LoanService $service): void
    {
        abort_unless(auth()->user()->hasAnyRole('loan_officer', 'cooperative_admin'), 403);
        $this->validate(['decisionReason' => ['required', 'string', 'min:8']]);
        $service->approveAndDisburse(LoanApplication::findOrFail($id), $this->decisionReason);
        $this->reset('decisionReason');
        session()->flash('success', 'El préstamo fue aprobado, desembolsado y calendarizado.');
    }

    public function reject(int $id, LoanService $service): void
    {
        abort_unless(auth()->user()->hasAnyRole('loan_officer', 'cooperative_admin'), 403);
        $this->validate(['decisionReason' => ['required', 'string', 'min:8']]);
        $service->reject(LoanApplication::findOrFail($id), $this->decisionReason);
        $this->reset('decisionReason');
        session()->flash('success', 'La solicitud fue rechazada con justificación.');
    }

    public function pay(LoanService $service): void
    {
        abort_unless(auth()->user()->hasAnyRole('cashier', 'cooperative_admin'), 403);
        $this->validate(['paymentLoanId' => ['required', 'exists:loans,id'], 'paymentAmount' => ['required', 'numeric', 'min:0.01']]);
        $service->pay(Loan::findOrFail($this->paymentLoanId), (float) $this->paymentAmount);
        $this->reset(['paymentLoanId', 'paymentAmount']);
        session()->flash('success', 'El pago fue aplicado a intereses y capital.');
    }

    public function render()
    {
        $personId = auth()->user()->role === 'member' ? auth()->user()->person_id : null;

        return view('livewire.loans', [
            'memberships' => Membership::with('person')->where('status', 'active')->when($personId, fn ($query) => $query->where('person_id', $personId))->get(),
            'products' => LoanProduct::where('active', true)->get(),
            'applications' => LoanApplication::with(['membership.person', 'product', 'loan'])->when($personId, fn ($query) => $query->whereHas('membership', fn ($membership) => $membership->where('person_id', $personId)))->latest()->get(),
            'loans' => Loan::with('application.membership.person')->when($personId, fn ($query) => $query->whereHas('application.membership', fn ($membership) => $membership->where('person_id', $personId)))->latest()->get(),
        ])
            ->layout('components.layouts.app', ['title' => 'Préstamos']);
    }
}
