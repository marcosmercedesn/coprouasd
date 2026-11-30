<?php

namespace App\Http\Controllers;

use App\Models\Installment;
use App\Models\Loan;
use App\Models\LoanPaymentMode;
use App\Models\Payment;
use App\Services\LoanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LoanPaymentController extends Controller
{
    private const FILTERS = [
        'search' => ['nullable', 'string', 'max:100'],
        'due' => ['nullable', 'in:overdue,current'],
    ];

    public function index(Request $request, LoanService $service): View
    {
        $data = $request->validate(self::FILTERS + ['loan' => ['nullable', 'integer', 'min:1']]);
        $filters = Arr::only($data, array_keys(self::FILTERS));
        $selected = isset($data['loan'])
            ? Loan::with('application.membership.person')->findOrFail($data['loan'])
            : null;

        $loans = Loan::with('application.membership.person')
            ->where('status', 'active')
            ->searchBorrowerOrNumber($filters['search'] ?? '')
            ->when(($filters['due'] ?? null) === 'overdue', fn ($query) => $query->has('overdueInstallments'))
            ->when(($filters['due'] ?? null) === 'current', fn ($query) => $query->doesntHave('overdueInstallments'))
            ->withCount('overdueInstallments')
            ->withSum('overdueInstallments as overdue_balance', DB::raw(Installment::REMAINING_BALANCE_SQL))
            ->orderByDesc('overdue_installments_count')
            ->orderBy('id')
            ->paginate(15)
            ->appends($filters);

        return view('payments.index', [
            'filters' => $filters,
            'selected' => $selected,
            'payoff' => $selected?->payoffAmount(),
            'prepayment' => $selected ? $service->prepaymentQuote($selected) : null,
            'loans' => $loans,
        ]);
    }

    public function store(Request $request, Loan $loan, LoanService $service): RedirectResponse
    {
        $fromCollections = $request->routeIs('collections.store');
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:999999999999.99'],
            'mode' => ['sometimes', 'required', Rule::enum(LoanPaymentMode::class)],
            'submission_key' => ['nullable', 'uuid'],
        ] + ($fromCollections ? self::FILTERS : []), [
            'amount.required' => 'Indica el monto que vas a cobrar.',
            'amount.numeric' => 'Indica un monto válido.',
            'amount.decimal' => 'Indica un monto con hasta dos decimales.',
            'amount.min' => 'El monto del pago debe ser de al menos RD$ 0.01.',
            'amount.max' => 'El monto supera el máximo permitido.',
            'mode.enum' => 'Selecciona un tipo de pago válido.',
        ]);
        $amount = (float) $data['amount'];
        $mode = isset($data['mode']) ? LoanPaymentMode::from($data['mode']) : LoanPaymentMode::Installments;
        $payment = $service->pay($loan, $amount, $mode, $data['submission_key'] ?? null);
        $applied = 'RD$ '.number_format($payment->amount, 2);
        $message = (float) $payment->amount < $amount
            ? "Se registró solo el saldo pendiente de {$applied}. Referencia: {$payment->reference}."
            : "Pago de {$applied} registrado. Referencia: {$payment->reference}.";
        if (! $payment->wasRecentlyCreated) {
            $message = "Esta operación ya fue registrada. Referencia: {$payment->reference}.";
        } elseif ($mode !== LoanPaymentMode::Installments) {
            $extra = number_format($payment->extra_principal, 2);
            $message .= " Abono a capital: RD$ {$extra}. Se actualizó el calendario de cuotas.";
        }

        $destination = $fromCollections
            ? to_route('collections.index', Arr::only($data, array_keys(self::FILTERS)) + ['loan' => $loan->id])
            : to_route('loans.show', $loan);

        return $destination->with('success', $message);
    }

    public function reverse(Request $request, Loan $loan, Payment $payment, LoanService $service): RedirectResponse
    {
        abort_unless($loan->id === $payment->loan_id, 404);
        $data = $request->validate(['reason' => ['required', 'string', 'min:8', 'max:500']]);
        $reversal = $service->reversePayment($loan, $payment, $data['reason']);

        return to_route('loans.show', $loan)->with('success', 'Se registró el reverso '.$reversal->reference.'.');
    }
}
