<?php

namespace App\Livewire;

use App\Models\Membership;
use App\Models\SavingsAccount;
use App\Models\SavingsTransaction;
use App\Services\AuditService;
use App\Services\SavingsService;
use Livewire\Component;

class Savings extends Component
{
    public ?int $membershipId = null;

    public ?int $accountId = null;

    public string $type = 'deposit';

    public string $amount = '';

    public string $description = '';

    public function openAccount(AuditService $audit): void
    {
        abort_unless(auth()->user()->hasAnyRole('cashier', 'cooperative_admin'), 403);
        $this->validate(['membershipId' => ['required', 'exists:memberships,id']]);
        $account = SavingsAccount::firstOrCreate(['membership_id' => $this->membershipId], ['cooperative_id' => auth()->user()->cooperative_id, 'account_number' => 'AHO-'.str_pad((string) (SavingsAccount::withoutGlobalScopes()->count() + 1), 6, '0', STR_PAD_LEFT), 'product_name' => 'Ahorro ordinario', 'currency' => 'DOP', 'balance' => 0, 'status' => 'active']);
        $audit->record('savings.opened', $account);
        $this->accountId = $account->id;
        session()->flash('success', 'La cuenta de ahorro está disponible.');
    }

    public function post(SavingsService $service): void
    {
        abort_unless(auth()->user()->hasAnyRole('cashier', 'cooperative_admin'), 403);
        $this->validate(['accountId' => ['required', 'exists:savings_accounts,id'], 'type' => ['required', 'in:deposit,withdrawal'], 'amount' => ['required', 'numeric', 'min:0.01'], 'description' => ['nullable', 'string', 'max:200']]);
        $service->post(SavingsAccount::findOrFail($this->accountId), $this->type, (float) $this->amount, $this->description);
        $this->reset(['amount', 'description']);
        session()->flash('success', 'La operación fue registrada de forma inmutable.');
    }

    public function reverse(int $transactionId, SavingsService $service): void
    {
        abort_unless(auth()->user()->hasAnyRole('cooperative_admin'), 403);
        $service->reverse(SavingsTransaction::findOrFail($transactionId), 'Reverso autorizado desde ahorros');
        session()->flash('success', 'La operación fue reversada mediante un nuevo movimiento.');
    }

    public function render()
    {
        $personId = auth()->user()->role === 'member' ? auth()->user()->person_id : null;

        return view('livewire.savings', [
            'memberships' => Membership::with('person')->where('status', 'active')->when($personId, fn ($query) => $query->where('person_id', $personId))->get(),
            'accounts' => SavingsAccount::with('membership.person')->when($personId, fn ($query) => $query->whereHas('membership', fn ($membership) => $membership->where('person_id', $personId)))->latest()->get(),
            'transactions' => SavingsTransaction::with('account.membership.person')->when($personId, fn ($query) => $query->whereHas('account.membership', fn ($membership) => $membership->where('person_id', $personId)))->latest('effective_at')->limit(20)->get(),
        ])
            ->layout('components.layouts.app', ['title' => 'Ahorros']);
    }
}
