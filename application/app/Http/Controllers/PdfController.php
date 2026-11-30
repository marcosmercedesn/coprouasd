<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\SavingsAccount;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PdfController extends Controller
{
    public function statement(Request $request, SavingsAccount $account): Response
    {
        abort_unless($request->user()->canViewMembership($account->membership), 404);
        $account->load(['membership.person', 'transactions' => fn ($query) => $query->latest('effective_at')]);

        return Pdf::loadView('pdf.statement', compact('account'))->download("estado-{$account->account_number}.pdf");
    }

    public function schedule(Request $request, Loan $loan): Response
    {
        abort_unless($request->user()->canViewMembership($loan->application?->membership), 404);
        $loan->load(['application.membership.person', 'installments' => fn ($query) => $query->orderBy('number')]);

        return Pdf::loadView('pdf.schedule', compact('loan'))->download("cuotas-{$loan->loan_number}.pdf");
    }
}
