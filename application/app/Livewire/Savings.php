<?php

namespace App\Livewire;

use App\Models\Membership;
use App\Models\SavingsAccount;
use App\Models\SavingsTransaction;
use App\Services\AuditService;
use App\Services\SavingsService;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Savings extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    public ?int $membershipId = null;

    public ?int $accountId = null;

    public string $type = 'deposit';

    public string $amount = '';

    public string $description = '';

    #[Locked]
    public string $postingKey;

    public function mount(): void
    {
        $this->postingKey = (string) Str::uuid();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function openAccount(AuditService $audit): void
    {
        abort_unless(auth()->user()->hasAnyRole('cashier', 'cooperative_admin'), 403);
        $this->validate(['membershipId' => ['required', 'integer', 'min:1']]);
        $membership = Membership::where('status', 'active')->find($this->membershipId);
        if (! $membership) {
            $this->addError('membershipId', 'Selecciona un socio activo de la cooperativa.');

            return;
        }
        $account = SavingsAccount::firstOrCreate(['membership_id' => $membership->id], ['cooperative_id' => $membership->cooperative_id, 'account_number' => 'AHO-'.str_pad((string) (SavingsAccount::withoutGlobalScopes()->count() + 1), 6, '0', STR_PAD_LEFT), 'product_name' => 'Ahorro ordinario', 'currency' => 'DOP', 'balance' => 0, 'status' => 'active']);
        $audit->record('savings.opened', $account);
        $this->accountId = $account->id;
        session()->flash('success', 'La cuenta de ahorro está disponible.');
    }

    public function post(SavingsService $service): void
    {
        abort_unless(auth()->user()->hasAnyRole('cashier', 'cooperative_admin'), 403);
        $this->validate(['accountId' => ['required', 'integer', 'min:1'], 'type' => ['required', 'in:deposit,withdrawal'], 'amount' => ['required', 'numeric', 'min:0.01', 'max:999999999999.99', 'decimal:0,2'], 'description' => ['nullable', 'string', 'max:200']]);
        $transaction = $service->post(SavingsAccount::findOrFail($this->accountId), $this->type, (float) $this->amount, $this->description, $this->postingKey);
        $this->reset(['amount', 'description']);
        $this->postingKey = (string) Str::uuid();
        session()->flash('success', 'La operación fue registrada de forma inmutable.');
        $this->redirectRoute('savings.show', $transaction->account);
    }

    public function render()
    {
        $user = auth()->user();
        $canOperate = $user->hasAnyRole('cooperative_admin', 'cashier');
        $visibleMembership = fn ($query) => $query->when($user->role === 'member', fn ($membership) => $membership->where('person_id', $user->person_id));
        $visibleAccounts = SavingsAccount::with('membership.person')->whereHas('membership', $visibleMembership);
        $searchTooLong = mb_strlen(trim($this->search)) > 100;
        $directory = (clone $visibleAccounts)->when($searchTooLong,
            fn ($query) => $query->whereRaw('1 = 0'),
            fn ($query) => $query->searchMemberOrAccount($this->search));

        return view('livewire.savings', [
            'canOperate' => $canOperate,
            'searchTooLong' => $searchTooLong,
            'memberships' => $canOperate ? Membership::with('person')->where('status', 'active')->get() : collect(),
            'operationAccounts' => $canOperate ? $visibleAccounts->orderBy('account_number')->get() : collect(),
            'accounts' => $directory->latest('id')->paginate(15),
            'transactions' => SavingsTransaction::with('account.membership.person')->whereHas('account.membership', $visibleMembership)->latest('effective_at')->latest('id')->limit(20)->get(),
        ])
            ->layout('components.layouts.app', ['title' => 'Ahorros']);
    }
}
