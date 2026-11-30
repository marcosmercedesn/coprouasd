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
        $user = auth()->user();
        $platform = $user->isPlatformAdmin();
        $queue = match ($user->role) {
            'loan_officer' => ['submitted', 'Por evaluar'],
            'cooperative_admin' => ['assessed', 'Por decidir'],
            'cashier' => ['approved', 'Por desembolsar'],
            'auditor' => ['submitted', 'Solicitudes en evaluación'],
            default => null,
        };
        $member = $user->role === 'member';
        $ownMemberships = Membership::where('person_id', $user->person_id)->select('id');
        $ownApplications = LoanApplication::whereIn('membership_id', $ownMemberships);
        $metrics = $platform
            ? ['Cooperativas' => Cooperative::count(), 'Usuarios' => User::count(), 'Socios' => Membership::withoutGlobalScopes()->where('status', 'active')->count(), 'Eventos' => AuditEvent::withoutGlobalScopes()->count()]
            : ['Socios activos' => Membership::where('status', 'active')->count(), 'Ahorros' => SavingsAccount::sum('balance'), 'Cartera activa' => Loan::sum('outstanding_balance'), 'Solicitudes pendientes' => LoanApplication::where('status', 'submitted')->count()];

        if ($member) {
            $metrics = [
                'Mis cuentas' => SavingsAccount::whereIn('membership_id', $ownMemberships)->count(),
                'Mis ahorros' => SavingsAccount::whereIn('membership_id', $ownMemberships)->sum('balance'),
                'Mi saldo de préstamos' => Loan::whereIn('loan_application_id', (clone $ownApplications)->select('id'))->sum('outstanding_balance'),
                'Mis solicitudes pendientes' => (clone $ownApplications)->whereIn('status', ['submitted', 'assessed', 'returned', 'approved'])->whereDoesntHave('loan')->count(),
            ];
        }

        $pending = $queue ? LoanApplication::with('membership.person')->where('status', $queue[0])->whereDoesntHave('loan')->latest('id')->limit(5)->get() : collect();

        return view('livewire.dashboard', [
            'metrics' => $metrics,
            'member' => $member,
            'pending' => $pending,
            'queueLabel' => $queue[1] ?? null,
            'events' => $user->hasAnyRole('platform_admin', 'cooperative_admin', 'auditor') ? AuditEvent::latest()->limit(6)->get() : collect(),
        ])
            ->layout('components.layouts.app', ['title' => 'Resumen']);
    }
}
