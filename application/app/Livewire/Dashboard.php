<?php

namespace App\Livewire;

use App\Models\AuditEvent;
use App\Models\Cooperative;
use App\Models\Loan;
use App\Models\LoanApplication;
use App\Models\Membership;
use App\Models\SavingsAccount;
use App\Models\User;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $platform = auth()->user()->isPlatformAdmin();
        $metrics = $platform
            ? ['Cooperativas' => Cooperative::count(), 'Usuarios' => User::count(), 'Socios' => Membership::withoutGlobalScopes()->where('status', 'active')->count(), 'Eventos' => AuditEvent::withoutGlobalScopes()->count()]
            : ['Socios activos' => Membership::where('status', 'active')->count(), 'Ahorros' => SavingsAccount::sum('balance'), 'Cartera activa' => Loan::sum('outstanding_balance'), 'Solicitudes pendientes' => LoanApplication::where('status', 'submitted')->count()];

        return view('livewire.dashboard', ['metrics' => $metrics, 'pending' => $platform ? collect() : LoanApplication::with('membership.person')->where('status', 'submitted')->latest()->limit(5)->get(), 'events' => AuditEvent::latest()->limit(6)->get()])
            ->layout('components.layouts.app', ['title' => 'Resumen']);
    }
}
