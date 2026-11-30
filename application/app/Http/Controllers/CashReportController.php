<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\LoanPaymentReversal;
use App\Models\Payment;
use App\Models\SavingsTransaction;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CashReportController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->filters($request);
        $movements = $this->movements($filters);
        $totals = (clone $movements)->selectRaw('COALESCE(SUM(amount), 0) as net, COALESCE(SUM(CASE WHEN amount > 0 THEN amount ELSE 0 END), 0) as inflow, COALESCE(SUM(CASE WHEN amount < 0 THEN -amount ELSE 0 END), 0) as outflow')->first();

        return view('reports.cash', [
            'filters' => $filters, 'totals' => $totals,
            'movements' => $this->ordered($movements)->paginate(25)->appends($filters),
            'actors' => User::where('cooperative_id', $request->user()->cooperative_id)->orderBy('name')->get(),
        ]);
    }

    public function export(Request $request, AuditService $audit): StreamedResponse
    {
        $filters = $this->filters($request);
        $movements = $this->ordered($this->movements($filters));
        $audit->record('report.cash_exported', 'cash_report', $filters, 'Cuadre de caja');

        return response()->streamDownload(function () use ($movements): void {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['Fecha', 'Operación', 'Referencia', 'Usuario', 'Monto (DOP)'], escape: '');
            foreach ($movements->lazy(250) as $movement) {
                $actor = $movement->actor ?? 'Sin usuario registrado';
                fputcsv($output, [$movement->occurred_at, $movement->operation, $movement->reference,
                    preg_match('/^\s*[=+\-@]|^[\t\r\n]/u', $actor) ? "'".$actor : $actor, $movement->amount], escape: '');
            }
            fclose($output);
        }, 'cuadre-de-caja-'.$filters['from'].'-'.$filters['until'].'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function filters(Request $request): array
    {
        $data = $request->validate([
            'from' => ['nullable', 'required_with:until', 'date_format:Y-m-d'],
            'until' => ['nullable', 'required_with:from', 'date_format:Y-m-d', 'after_or_equal:from'],
            'actor' => ['nullable', 'integer', 'min:1'],
        ]);

        return array_filter($data, fn ($value) => $value !== null) + ['from' => today()->toDateString(), 'until' => today()->toDateString()];
    }

    private function movements(array $filters): Builder
    {
        $savings = SavingsTransaction::query()
            ->leftJoin('savings_transactions as original', 'original.id', '=', 'savings_transactions.reversal_of_id')
            ->selectRaw("savings_transactions.id, savings_transactions.user_id, savings_transactions.effective_at as occurred_at,
                CAST(savings_transactions.reference AS varchar) as reference,
                CASE savings_transactions.type WHEN 'deposit' THEN 'Depósito de ahorro' WHEN 'withdrawal' THEN 'Retiro de ahorro' ELSE 'Reverso de ahorro' END as operation,
                CASE WHEN savings_transactions.type = 'withdrawal' OR original.type = 'deposit' THEN -savings_transactions.amount ELSE savings_transactions.amount END as amount");
        $payments = Payment::query()->selectRaw("payments.id, payments.user_id, payments.paid_at as occurred_at, CAST(payments.reference AS varchar) as reference, 'Pago de préstamo' as operation, payments.amount");
        $reversals = LoanPaymentReversal::query()->join('payments', 'payments.id', '=', 'loan_payment_reversals.payment_id')
            ->selectRaw("loan_payment_reversals.id, loan_payment_reversals.user_id, loan_payment_reversals.created_at as occurred_at, CAST(loan_payment_reversals.reference AS varchar) as reference, 'Reverso de pago' as operation, -payments.amount as amount");
        $disbursements = Loan::query()->join('loan_applications', 'loan_applications.id', '=', 'loans.loan_application_id')
            ->selectRaw("loans.id, loan_applications.disbursed_by as user_id, loans.disbursed_at as occurred_at, loans.loan_number as reference, 'Desembolso de préstamo' as operation, -loans.principal as amount");
        $ledger = $savings->toBase()->unionAll($payments->toBase())->unionAll($reversals->toBase())->unionAll($disbursements->toBase());

        return DB::query()->fromSub($ledger, 'ledger')
            ->leftJoin('users', 'users.id', '=', 'ledger.user_id')
            ->where('ledger.occurred_at', '>=', $filters['from'])
            ->where('ledger.occurred_at', '<', Carbon::parse($filters['until'])->addDay()->toDateString())
            ->when(isset($filters['actor']), fn ($query) => $query->where('ledger.user_id', $filters['actor']));
    }

    private function ordered(Builder $movements): Builder
    {
        return $movements->select('ledger.*', 'users.name as actor')->orderByDesc('ledger.occurred_at')->orderBy('ledger.operation')->orderByDesc('ledger.id');
    }
}
