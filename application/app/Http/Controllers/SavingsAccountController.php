<?php

namespace App\Http\Controllers;

use App\Models\SavingsAccount;
use App\Models\SavingsTransaction;
use App\Services\SavingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SavingsAccountController extends Controller
{
    public function show(Request $request, SavingsAccount $account): View
    {
        $account->load('membership.person');
        abort_unless($request->user()->canViewMembership($account->membership), 404);

        return view('savings.show', [
            'account' => $account,
            'transactions' => $account->transactions()->with('reversalOf')->withExists('reversal')->latest('effective_at')->latest('id')->paginate(20),
        ]);
    }

    public function reverse(Request $request, SavingsAccount $account, SavingsTransaction $transaction, SavingsService $service): RedirectResponse
    {
        abort_unless($account->id === $transaction->savings_account_id, 404);
        $data = $request->validate(['reason' => ['required', 'string', 'min:8', 'max:200']], [
            'reason.required' => 'Indica el motivo del reverso.',
            'reason.min' => 'Escribe al menos 8 caracteres para explicar el reverso.',
        ]);
        $reversal = $service->reverse($transaction, $data['reason']);

        return to_route('savings.show', $account)->with('success', 'Se registró el reverso '.$reversal->reference.'.');
    }
}
