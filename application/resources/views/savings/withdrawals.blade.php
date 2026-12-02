<x-layouts.app title="Retiros de ahorros">
    <div class="stack-lg">
        <div class="toolbar">
            <div><span class="eyebrow">Caja</span><h2>Retiros de ahorros</h2></div>
            <a class="button ghost" href="{{ route('savings.show', $account) }}"><i data-lucide="arrow-left"></i> Volver al detalle de la cuenta</a>
        </div>

        <section class="panel stack">
            <div class="panel-heading"><h3>Registrar retiro</h3></div>
            <dl class="form-grid record-details">
                <div><dt>Cuenta</dt><dd>{{ $account->account_number }}</dd></div>
                <div><dt>Socio</dt><dd>{{ $account->membership->person->full_name }} · {{ $account->membership->member_number }}</dd></div>
                <div><dt>Saldo disponible</dt><dd><strong>{{ $account->currency }} {{ number_format($account->balance, 2) }}</strong></dd></div>
            </dl>

            @if($errors->any())
                <ul class="notice form-errors" role="alert">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            @endif

            @if($account->status === 'active' && $account->membership->status === 'active')
                <form method="post" class="stack" action="{{ route('savings.withdrawals.store', $account) }}">
                    @csrf
                    <input type="hidden" name="submission_key" value="{{ \Illuminate\Support\Str::uuid() }}">
                    <div class="form-grid">
                        <label>Monto ({{ $account->currency }})<input name="amount" type="number" step="0.01" min="0.01" max="999999999999.99" value="{{ is_scalar(old('amount')) ? old('amount') : '' }}" required></label>
                        <label>Concepto (opcional)<input name="description" maxlength="200" value="{{ is_string(old('description')) ? old('description') : '' }}"></label>
                    </div>
                    <div class="form-actions"><button class="button primary" type="submit">Confirmar retiro</button></div>
                </form>
            @else
                <p class="empty">Solo se permiten retiros en cuentas y membresías activas.</p>
            @endif
        </section>

        <section class="panel table-panel">
            <div class="panel-heading">
                <h3>Historial de retiros</h3>
                <span class="count">{{ trans_choice('{1} :count retiro|[0,*] :count retiros', $withdrawals->total()) }}</span>
            </div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Fecha</th><th>Referencia y concepto</th><th>Monto</th><th>Saldo después</th><th>Estado</th><th>Documento</th></tr></thead>
                    <tbody>
                        @forelse($withdrawals as $withdrawal)
                            <tr>
                                <td>{{ $withdrawal->effective_at->format('d/m/Y H:i') }}</td>
                                <td><code>{{ $withdrawal->reference }}</code>@if($withdrawal->description)<small>{{ $withdrawal->description }}</small>@endif</td>
                                <td>{{ $account->currency }} {{ number_format($withdrawal->amount, 2) }}</td>
                                <td>{{ $account->currency }} {{ number_format($withdrawal->balance_after, 2) }}</td>
                                <td><span class="badge {{ $withdrawal->reversal_exists ? 'warning' : 'success' }}">{{ $withdrawal->reversal_exists ? 'Reversado' : 'Registrado' }}</span></td>
                                <td><a class="text-link" href="{{ route('pdf.savings.receipt', ['account' => $account, 'transaction' => $withdrawal]) }}">Comprobante PDF</a></td>
                            </tr>
                        @empty
                            <tr><td class="empty" colspan="6">Esta cuenta todavía no tiene retiros.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <x-page-links :pages="$withdrawals" label="Páginas del historial de retiros" />
        </section>
    </div>
</x-layouts.app>
