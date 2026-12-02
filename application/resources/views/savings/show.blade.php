<x-layouts.app title="Detalle de la cuenta de ahorro">
    <div class="stack-lg">
        <div class="toolbar">
            <div><span class="eyebrow">{{ $account->product_name }}</span><h2>{{ $account->account_number }}</h2></div>
            <div class="button-group">
                <a class="button ghost" href="{{ route('savings') }}"><i data-lucide="arrow-left"></i> Volver a ahorros</a>
                <a class="button secondary" href="{{ route('pdf.statement', $account) }}"><i data-lucide="download"></i> Estado de cuenta PDF</a>
                @if(auth()->user()->hasAnyRole('cooperative_admin', 'cashier'))
                    <a class="button primary" href="{{ route('savings.withdrawals.index', $account) }}">Gestionar retiros</a>
                @endif
            </div>
        </div>

        <section class="panel">
            <div class="panel-heading">
                <h3>Datos de la cuenta</h3>
                <span class="badge {{ $account->status === 'active' ? 'success' : 'neutral' }}">{{ $account->status === 'active' ? 'Activa' : $account->status }}</span>
            </div>
            <dl class="form-grid record-details">
                <div><dt>Saldo disponible</dt><dd><strong>{{ $account->currency }} {{ number_format($account->balance, 2) }}</strong></dd></div>
                <div><dt>Socio</dt><dd><a class="text-link" href="{{ route('members.show', $account->membership) }}">{{ $account->membership->person->full_name }}</a> · {{ $account->membership->member_number }}</dd></div>
                <div><dt>Producto</dt><dd>{{ $account->product_name }}</dd></div>
                <div><dt>Fecha de apertura</dt><dd>{{ $account->created_at->format('d/m/Y') }}</dd></div>
            </dl>
        </section>

        <section class="panel table-panel">
            <div class="panel-heading">
                <h3>Historial de movimientos</h3>
                <span class="count">{{ trans_choice('{1} :count movimiento|[0,*] :count movimientos', $transactions->total()) }}</span>
            </div>
            @if($errors->any())
                <ul class="notice form-errors" role="alert">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            @endif
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Fecha</th><th>Tipo</th><th>Referencia</th><th>Concepto</th><th>Monto</th><th>Saldo después</th><th>Acciones</th></tr></thead>
                    <tbody>
                        @forelse($transactions as $transaction)
                            <tr>
                                <td>{{ $transaction->effective_at->format('d/m/Y H:i') }}</td>
                                <td><span class="badge {{ $transaction->type === 'deposit' ? 'success' : 'warning' }}">{{ \App\Models\SavingsTransaction::TYPE_LABELS[$transaction->type] ?? $transaction->type }}</span></td>
                                <td>
                                    <code>{{ $transaction->reference }}</code>
                                    @if($transaction->reversalOf)<small>Reverso de {{ $transaction->reversalOf->reference }}</small>@endif
                                </td>
                                <td>{{ $transaction->description ?: '—' }}</td>
                                <td>{{ $account->currency }} {{ number_format($transaction->amount, 2) }}</td>
                                <td>{{ $account->currency }} {{ number_format($transaction->balance_after, 2) }}</td>
                                <td>
                                    <a class="text-link" href="{{ route('pdf.savings.receipt', ['account' => $account, 'transaction' => $transaction]) }}">Comprobante PDF</a>
                                    @if(auth()->user()->role === 'cooperative_admin' && $account->membership->status !== 'withdrawn' && ! $transaction->reversal_of_id && ! $transaction->reversal_exists)
                                        <details class="disclosure">
                                            <summary>Reversar movimiento</summary>
                                            <form method="post" class="stack" action="{{ route('savings.reverse', ['account' => $account, 'transaction' => $transaction]) }}">
                                                @csrf
                                                <label>Motivo<input name="reason" minlength="8" maxlength="200" required></label>
                                                <button class="button danger" type="submit">Confirmar reverso</button>
                                            </form>
                                        </details>
                                    @elseif($transaction->reversal_exists)
                                        <small>Reversado</small>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td class="empty" colspan="7">Esta cuenta todavía no tiene movimientos.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <x-page-links :pages="$transactions" label="Páginas del historial de movimientos" />
        </section>
    </div>
</x-layouts.app>
