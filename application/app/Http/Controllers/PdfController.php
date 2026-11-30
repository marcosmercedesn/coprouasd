<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Payment;
use App\Models\SavingsAccount;
use App\Models\SavingsTransaction;
use App\Services\AuditService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PdfController extends Controller
{
    public function statement(Request $request, SavingsAccount $account, AuditService $audit): Response
    {
        abort_unless($request->user()->canViewMembership($account->membership), 404);
        $account->load(['membership.person', 'transactions' => fn ($query) => $query->latest('effective_at')]);
        $audit->record('savings.statement_exported', $account);

        return Pdf::loadView('pdf.statement', compact('account'))->download("estado-{$account->account_number}.pdf");
    }

    public function schedule(Request $request, Loan $loan, AuditService $audit): Response
    {
        abort_unless($request->user()->canViewMembership($loan->application?->membership), 404);
        $loan->load(['application.membership.person', 'installments' => fn ($query) => $query->orderBy('number')]);
        $audit->record('loan.schedule_exported', $loan);

        return Pdf::loadView('pdf.schedule', compact('loan'))->download("cuotas-{$loan->loan_number}.pdf");
    }

    public function savingsReceipt(Request $request, SavingsAccount $account, SavingsTransaction $transaction, AuditService $audit): Response
    {
        $account->load('membership.person');
        abort_unless($account->id === $transaction->savings_account_id && $request->user()->canViewMembership($account->membership), 404);
        $audit->record('savings.receipt_exported', $transaction);

        return $this->receipt(SavingsTransaction::TYPE_LABELS[$transaction->type], $transaction->reference, [
            'Cooperativa' => $account->membership->cooperative->name,
            'Socio' => $account->membership->person->full_name,
            'Cuenta' => $account->account_number,
            'Fecha de operación' => $transaction->effective_at->format('d/m/Y H:i'),
            'Monto' => $account->currency.' '.number_format($transaction->amount, 2),
            'Saldo posterior' => $account->currency.' '.number_format($transaction->balance_after, 2),
        ]);
    }

    public function paymentReceipt(Request $request, Loan $loan, Payment $payment, AuditService $audit): Response
    {
        $loan->load('application.membership.person');
        $membership = $loan->application?->membership;
        abort_unless($loan->id === $payment->loan_id && $request->user()->canViewMembership($membership), 404);
        $audit->record('loan.payment_receipt_exported', $payment);

        return $this->receipt($payment->mode->label(), $payment->reference, [
            'Cooperativa' => $membership->cooperative->name,
            'Socio' => $membership->person->full_name,
            'Préstamo' => $loan->loan_number,
            'Fecha de pago' => $payment->paid_at->format('d/m/Y H:i'),
            'Monto' => 'RD$ '.number_format($payment->amount, 2),
            'Capital aplicado' => 'RD$ '.number_format($payment->principal_applied, 2),
            'Interés aplicado' => 'RD$ '.number_format($payment->interest_applied, 2),
            'Estado' => $payment->reversal ? 'Reversado · '.$payment->reversal->reference : 'Registrado',
        ]);
    }

    public function disbursementReceipt(Request $request, Loan $loan, AuditService $audit): Response
    {
        $loan->load('application.membership.person');
        $membership = $loan->application?->membership;
        abort_unless($request->user()->canViewMembership($membership), 404);
        $audit->record('loan.disbursement_receipt_exported', $loan);

        return $this->receipt('Desembolso de préstamo', $loan->loan_number, [
            'Cooperativa' => $membership->cooperative->name,
            'Socio' => $membership->person->full_name,
            'Préstamo' => $loan->loan_number,
            'Fecha de desembolso' => $loan->disbursed_at->format('d/m/Y'),
            'Principal' => 'RD$ '.number_format($loan->principal, 2),
            'Tasa anual' => $loan->annual_rate.'%',
        ]);
    }

    private function receipt(string $title, string $reference, array $fields): Response
    {
        return Pdf::loadView('pdf.receipt', compact('title', 'reference', 'fields'))->download("comprobante-{$reference}.pdf");
    }
}
