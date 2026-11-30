<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Services\LoanService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function show(Request $request, Loan $loan, LoanService $service): View
    {
        $loan->load('application.membership');
        abort_unless($request->user()->canViewMembership($loan->application?->membership), 404);
        $canCollect = $request->user()->hasAnyRole('cooperative_admin', 'cashier');
        $canPay = $canCollect && $loan->status === 'active';

        return view('loans.show', [
            'loan' => $loan->load(['application.membership.person', 'application.product', 'installments' => fn ($query) => $query->orderBy('number')]),
            'payments' => $loan->payments()->latest('paid_at')->latest('id')->paginate(15),
            'canCollect' => $canCollect,
            'payoff' => $canPay ? $loan->payoffAmount() : null,
            'prepayment' => $canPay ? $service->prepaymentQuote($loan) : null,
        ]);
    }
}
