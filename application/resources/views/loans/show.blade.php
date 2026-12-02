<x-layouts.app title="Detalle del préstamo">
    @php($application = $loan->application)
    @php($remaining = $loan->installments->where('status', '!=', 'paid'))
    <div class="stack-lg">
        <div class="toolbar">
            <div><span class="eyebrow">{{ $application->productName() }}</span><h2>{{ $loan->loan_number }}</h2></div>
            <div class="button-group">
                <a class="button ghost" href="{{ route('loans') }}"><i data-lucide="arrow-left"></i> Volver a préstamos</a>
                <a class="button secondary" href="{{ route('pdf.schedule', $loan) }}"><i data-lucide="download"></i> Calendario PDF</a>
                <a class="button ghost" href="{{ route('pdf.loan.disbursement', $loan) }}">Comprobante de desembolso</a>
                @if($payoff > 0)
                    <a class="button primary" href="#registrar-pago"><i data-lucide="wallet"></i> Registrar pago</a>
                @endif
            </div>
        </div>

        <section class="metric-grid" aria-label="Resumen del préstamo">
            <article class="metric"><span>Principal desembolsado</span><strong>RD$ {{ number_format($loan->principal, 2) }}</strong></article>
            <article class="metric"><span>Saldo de capital</span><strong>RD$ {{ number_format($loan->outstanding_balance, 2) }}</strong></article>
            <article class="metric"><span>Tasa anual</span><strong>{{ number_format($loan->annual_rate, 4) }}%</strong></article>
            <article class="metric"><span>Cuotas pendientes</span><strong>{{ $remaining->count() }}</strong><small>Plazo original: {{ $application->term_months }} meses</small></article>
        </section>

        <section class="panel">
            <div class="panel-heading">
                <h3>Datos del préstamo</h3>
                <span class="badge {{ $loan->status === 'active' ? 'success' : 'neutral' }}">{{ \App\Models\Loan::STATUS_LABELS[$loan->status] ?? $loan->status }}</span>
            </div>
            <dl class="form-grid record-details">
                <div><dt>Socio</dt><dd><a class="text-link" href="{{ route('members.show', $application->membership) }}">{{ $application->membership->person->full_name }}</a></dd></div>
                <div><dt>Fecha de desembolso</dt><dd>{{ $loan->disbursed_at->format('d/m/Y') }}</dd></div>
                <div><dt>Solicitud de origen</dt><dd><a class="text-link" href="{{ route('loans.applications.show', $application) }}">Ver solicitud #{{ $application->id }}</a></dd></div>
                @if($remaining->isNotEmpty())
                    <div><dt>Saldo de la primera cuota pendiente</dt><dd>RD$ {{ number_format($remaining->first()->principal_due + $remaining->first()->interest_due - $remaining->first()->amount_paid, 2) }}</dd></div>
                    <div><dt>Último vencimiento pendiente</dt><dd>{{ $remaining->last()->due_date->format('d/m/Y') }}</dd></div>
                @endif
                <div class="span-2"><dt>Finalidad</dt><dd>{{ $application->purpose }}</dd></div>
            </dl>
        </section>

        @if($canCollect && ($loan->status === 'active' || $errors->hasAny(['amount', 'mode'])))
            @include('payments.form', ['action' => route('loans.payments.store', $loan)])
        @endif

        <section class="panel table-panel">
            <div class="panel-heading"><h3>Calendario de cuotas</h3><span class="count">{{ trans_choice('{1} :count cuota|[0,*] :count cuotas', $loan->installments->count()) }}</span></div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Cuota</th><th>Vencimiento</th><th>Capital</th><th>Interés</th><th>Total de cuota</th><th>Pagado</th><th>Estado</th></tr></thead>
                    <tbody>
                        @forelse($loan->installments as $installment)
                            @php($overdue = $installment->status !== 'paid' && $installment->due_date->isBefore(today()))
                            <tr>
                                <td>{{ $installment->number }}</td>
                                <td>{{ $installment->due_date->format('d/m/Y') }}</td>
                                <td>RD$ {{ number_format($installment->principal_due, 2) }}</td>
                                <td>RD$ {{ number_format($installment->interest_due, 2) }}</td>
                                <td>RD$ {{ number_format($installment->principal_due + $installment->interest_due, 2) }}</td>
                                <td>RD$ {{ number_format($installment->amount_paid, 2) }}</td>
                                <td>
                                    <span class="badge {{ $installment->status === 'paid' ? 'success' : 'neutral' }}">{{ ['paid' => 'Pagada', 'pending' => 'Pendiente', 'partial' => 'Parcial'][$installment->status] ?? $installment->status }}</span>
                                    @if($overdue)<span class="badge warning">Vencida</span>@endif
                                </td>
                            </tr>
                        @empty
                            <tr><td class="empty" colspan="7">No hay cuotas registradas para este préstamo.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel table-panel">
            <div class="panel-heading"><h3>Historial de pagos</h3><span class="count">{{ trans_choice('{1} :count pago|[0,*] :count pagos', $payments->total()) }}</span></div>
            @foreach(['reason', 'reversal'] as $field)
                @error($field)<p class="notice form-errors" role="alert">{{ $message }}</p>@enderror
            @endforeach
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Fecha</th><th>Referencia</th><th>Tipo de pago</th><th>Monto</th><th>Capital aplicado</th><th>Interés aplicado</th><th>Estado</th></tr></thead>
                    <tbody>
                        @forelse($payments as $payment)
                            <tr>
                                <td>{{ $payment->paid_at->format('d/m/Y H:i') }}</td>
                                <td><code>{{ $payment->reference }}</code><small><a class="text-link" href="{{ route('pdf.loan.payment.receipt', ['loan' => $loan, 'payment' => $payment]) }}">Comprobante PDF</a></small></td>
                                <td>{{ $payment->mode->label() }} @if((float) $payment->extra_principal > 0)<small>Abono extra: RD$ {{ number_format($payment->extra_principal, 2) }}</small>@endif</td>
                                <td>RD$ {{ number_format($payment->amount, 2) }}</td>
                                <td>RD$ {{ number_format($payment->principal_applied, 2) }}</td>
                                <td>RD$ {{ number_format($payment->interest_applied, 2) }}</td>
                                <td>
                                    @if($payment->reversal)
                                        <span class="badge warning">Reversado</span><small>{{ $payment->reversal->reference }}</small>
                                    @elseif($payment->id === $latestPaymentId && $payment->before_payment && $loan->application->membership->status !== 'withdrawn')
                                        <details class="disclosure">
                                            <summary>Reversar último pago</summary>
                                            <form method="post" class="stack" action="{{ route('loans.payments.reverse', ['loan' => $loan, 'payment' => $payment]) }}">
                                                @csrf
                                                <label>Motivo<input name="reason" minlength="8" maxlength="500" required></label>
                                                <button class="button danger" type="submit">Confirmar reverso</button>
                                            </form>
                                        </details>
                                    @else
                                        <span class="badge success">Registrado</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td class="empty" colspan="7">Todavía no hay pagos registrados.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <x-page-links :pages="$payments" label="Páginas del historial de pagos" />
        </section>
    </div>
</x-layouts.app>
