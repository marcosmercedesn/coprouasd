<?php

namespace App\Livewire;

use App\Models\Loan;
use App\Models\LoanApplication;
use App\Models\LoanProduct;
use App\Models\Membership;
use App\Services\CreditWorkflow;
use Livewire\Component;
use Livewire\WithPagination;

class Loans extends Component
{
    use WithPagination;

    public ?int $membershipId = null;

    public ?int $productId = null;

    public string $amount = '';

    public string $purpose = '';

    public string $termMonths = '12';

    public ?array $simulation = null;

    public function submit(CreditWorkflow $workflow): void
    {
        $user = auth()->user();
        abort_unless($user->hasAnyRole('member', 'loan_officer', 'cooperative_admin'), 403);
        $data = $this->validate($this->amountRules() + [
            'membershipId' => ['required', 'integer', 'min:1'],
            'purpose' => ['required', 'string', 'max:500'],
        ], [], ['membershipId' => 'socio', 'productId' => 'producto', 'amount' => 'monto', 'termMonths' => 'plazo', 'purpose' => 'finalidad']);
        $application = $workflow->submit($user, $data['membershipId'], $data['productId'], $data['amount'], (int) $data['termMonths'], $data['purpose']);
        session()->flash('success', 'La solicitud fue enviada para revisión humana.');
        $this->redirectRoute('loans.applications.show', $application);
    }

    public function simulate(CreditWorkflow $workflow): void
    {
        abort_unless(auth()->user()->hasAnyRole('member', 'loan_officer', 'cooperative_admin'), 403);
        $this->reset('simulation');
        $data = $this->validate($this->amountRules(), [], ['productId' => 'producto', 'amount' => 'monto', 'termMonths' => 'plazo']);
        $product = LoanProduct::where('active', true)->findOrFail($data['productId']);
        $monthly = $workflow->simulate($product, $data['amount'], (int) $data['termMonths']);
        $this->simulation = ['monthly' => $monthly, 'total' => $monthly * (int) $data['termMonths']];
    }

    public function updating(string $property): void
    {
        if (in_array($property, ['productId', 'amount', 'termMonths'], true)) {
            $this->reset('simulation');
        }
    }

    private function amountRules(): array
    {
        return [
            'productId' => ['required', 'integer', 'min:1'],
            'amount' => ['required', 'numeric', 'min:1', 'max:999999999999.99', 'decimal:0,2'],
            'termMonths' => ['required', 'integer', 'min:1', 'max:360'],
        ];
    }

    public function render()
    {
        $user = auth()->user();
        $isMember = $user->role === 'member';
        $ownMembership = fn ($query) => $query->when($isMember, fn ($membership) => $membership->where('person_id', $user->person_id));
        $queueStatus = match ($user->role) {
            'cooperative_admin' => 'assessed',
            'loan_officer' => 'submitted',
            'cashier' => 'approved',
            default => '',
        };

        return view('livewire.loans', [
            'memberships' => $ownMembership(Membership::with('person')->where('status', 'active'))->get(),
            'products' => LoanProduct::where('active', true)->orderBy('name')->get(),
            'applications' => LoanApplication::with(['membership.person', 'product', 'loan'])->whereHas('membership', $ownMembership)
                ->orderByRaw('CASE WHEN status = ? THEN 0 ELSE 1 END', [$queueStatus])->latest('id')->paginate(15, pageName: 'solicitudes'),
            'loans' => Loan::with('application.membership.person')->whereHas('application.membership', $ownMembership)->latest('id')->paginate(15, pageName: 'cartera'),
        ])
            ->layout('components.layouts.app', ['title' => 'Préstamos']);
    }
}
