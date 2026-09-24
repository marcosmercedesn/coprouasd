<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\SavingsAccount;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class PdfController extends Controller
{
    public function statement(SavingsAccount $account): Response
    {
        $account->load(['membership.person', 'transactions' => fn ($query) => $query->latest('effective_at')]);

        return Pdf::loadView('pdf.statement', compact('account'))->download("estado-{$account->account_number}.pdf");
    }

    public function schedule(Loan $loan): Response
    {
        $loan->load(['application.membership.person', 'installments']);

        return Pdf::loadView('pdf.schedule', compact('loan'))->download("cuotas-{$loan->loan_number}.pdf");
    }
}
