<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Membership;
use App\Models\SavingsAccount;
use App\Services\AuditService;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function export(AuditService $audit): StreamedResponse
    {
        abort_unless(auth()->user()->hasAnyRole('cooperative_admin', 'auditor'), 403);
        $audit->record('report.exported', 'portfolio', [], 'Reporte de cartera');

        return response()->streamDownload(function (): void {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['Indicador', 'Valor', 'Fecha de corte']);
            fputcsv($output, ['Socios activos', Membership::where('status', 'active')->count(), now()->toDateString()]);
            fputcsv($output, ['Ahorros DOP', SavingsAccount::sum('balance'), now()->toDateString()]);
            fputcsv($output, ['Cartera DOP', Loan::sum('outstanding_balance'), now()->toDateString()]);
            fclose($output);
        }, 'reporte-orcodom-'.now()->format('Ymd').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
