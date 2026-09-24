<?php

namespace App\Livewire;

use App\Models\Loan;
use App\Models\LoanApplication;
use App\Models\Membership;
use App\Models\SavingsAccount;
use Livewire\Component;

class Reports extends Component
{
    public function render()
    {
        $metrics = ['Socios activos' => Membership::where('status', 'active')->count(), 'Ahorros totales' => SavingsAccount::sum('balance'), 'Cartera vigente' => Loan::sum('outstanding_balance'), 'Solicitudes pendientes' => LoanApplication::where('status', 'submitted')->count()];

        return view('livewire.reports', ['metrics' => $metrics, 'loans' => Loan::with('application.membership.person')->latest()->get()])->layout('components.layouts.app', ['title' => 'Reportes']);
    }
}
