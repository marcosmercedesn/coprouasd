<?php

namespace App\Http\Controllers;

use App\Models\SavingsAccount;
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
            'transactions' => $account->transactions()->with('reversalOf')->latest('effective_at')->latest('id')->paginate(20),
        ]);
    }
}
