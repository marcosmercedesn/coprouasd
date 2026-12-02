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

    public function withdrawals(Request $request, SavingsAccount $account): View
    {
        $account->load('membership.person');
        abort_unless($request->user()->canViewMembership($account->membership), 404);

        return view('savings.withdrawals', [
            'account' => $account,
            'withdrawals' => $account->transactions()->where('type', 'withdrawal')->withExists('reversal')
                ->latest('effective_at')->latest('id')->paginate(20),
        ]);
    }

    public function withdraw(Request $request, SavingsAccount $account, SavingsService $service): RedirectResponse
    {
        abort_unless($request->user()->canViewMembership($account->membership), 404);
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:999999999999.99'],
            'description' => ['nullable', 'string', 'max:200'],
            'submission_key' => ['required', 'uuid'],
        ], [
            'amount.required' => 'Indica el monto que vas a retirar.',
            'amount.numeric' => 'Indica un monto válido.',
            'amount.decimal' => 'Indica un monto con hasta dos decimales.',
            'amount.min' => 'El monto del retiro debe ser de al menos RD$ 0.01.',
            'amount.max' => 'El monto supera el máximo permitido.',
            'description.max' => 'El concepto no puede superar los 200 caracteres.',
        ]);
        $withdrawal = $service->post($account, 'withdrawal', (float) $data['amount'], $data['description'] ?? '', $data['submission_key']);
        $amount = $account->currency.' '.number_format($withdrawal->amount, 2);
        $message = $withdrawal->wasRecentlyCreated ? "Retiro de {$amount} registrado." : 'Este retiro ya fue registrado.';

        return to_route('savings.withdrawals.index', $account)->with('success', "{$message} Referencia: {$withdrawal->reference}.");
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
