<div class="stack-lg">
    <section class="panel table-panel">
        <div class="panel-heading">
            <div>
                <span class="eyebrow">Directorio</span>
                <h3>Cuentas de ahorro</h3>
                <span class="count">{{ trans_choice('{1} :count cuenta|[0,*] :count cuentas', $accounts->total()) }}</span>
            </div>
            <label>
                Buscar socio o cuenta
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="Nombre, número de socio o de cuenta" maxlength="100">
            </label>
        </div>
        @if($searchTooLong)<p class="empty" role="alert">La búsqueda no puede superar los 100 caracteres.</p>@endif
        <div class="table-wrap">
            <table>
                <thead><tr><th>Cuenta</th><th>Socio</th><th>Producto</th><th>Saldo</th><th>Estado</th><th>Documento</th></tr></thead>
                <tbody>
                    @forelse($accounts as $account)
                        <tr wire:key="savings-account-{{ $account->id }}">
                            <td>
                                <strong>{{ $account->account_number }}</strong>
                                <small><a class="text-link" href="{{ route('savings.show', $account) }}" aria-label="Ver detalle de la cuenta {{ $account->account_number }}">Ver detalle</a></small>
                            </td>
                            <td>
                                <a class="text-link" href="{{ route('members.show', $account->membership) }}">{{ $account->membership->person->full_name }}</a>
                                <small>{{ $account->membership->member_number }}</small>
                            </td>
                            <td>{{ $account->product_name }}</td>
                            <td>{{ $account->currency }} {{ number_format($account->balance, 2) }}</td>
                            <td>{{ $account->status === 'active' ? 'Activa' : $account->status }}</td>
                            <td><a class="text-link" href="{{ route('pdf.statement', $account) }}">Estado de cuenta PDF</a></td>
                        </tr>
                    @empty
                        <tr><td class="empty" colspan="6">No se encontraron cuentas de ahorro.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-page-links :pages="$accounts" label="Páginas de cuentas de ahorro" live />
    </section>

    @if($canOperate)
        <section class="action-grid">
            <form wire:submit="openAccount" class="panel stack">
                <div><span class="eyebrow">Apertura</span><h3>Nueva cuenta</h3></div>
                <label>Socio
                    <select wire:model="membershipId">
                        <option value="">Selecciona</option>
                        @foreach($memberships as $item)
                            <option value="{{ $item->id }}">{{ $item->person->full_name }} · {{ $item->member_number }}</option>
                        @endforeach
                    </select>
                </label>
                @error('membershipId')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                <button class="button secondary" type="submit">Abrir ahorro ordinario</button>
            </form>
            <form wire:submit="post" class="panel stack">
                <div><span class="eyebrow">Caja</span><h3>Registrar movimiento</h3></div>
                <label>Cuenta
                    <select wire:model="accountId">
                        <option value="">Selecciona</option>
                        @foreach($operationAccounts as $account)
                            <option value="{{ $account->id }}">{{ $account->account_number }} · {{ $account->membership->person->full_name }}</option>
                        @endforeach
                    </select>
                </label>
                <div class="two-cols">
                    <label>Tipo<select wire:model="type"><option value="deposit">Depósito</option><option value="withdrawal">Retiro</option></select></label>
                    <label>Monto<input wire:model="amount" type="number" step="0.01" min="0.01"></label>
                </div>
                <label>Concepto<input wire:model="description"></label>
                @foreach(['accountId', 'type', 'amount', 'description'] as $field)
                    @error($field)<p class="field-error" role="alert">{{ $message }}</p>@enderror
                @endforeach
                <button class="button primary" type="submit">Confirmar operación</button>
            </form>
        </section>
    @endif

    <section class="panel table-panel">
        <div class="panel-heading"><div><span class="eyebrow">Libro inmutable</span><h3>Movimientos recientes</h3></div></div>
        @error('transaction')<p class="empty field-error" role="alert">{{ $message }}</p>@enderror
        <div class="table-wrap">
            <table>
                <thead><tr><th>Referencia</th><th>Cuenta y socio</th><th>Tipo</th><th>Monto</th><th>Saldo</th><th>Fecha</th><th></th></tr></thead>
                <tbody>
                    @forelse($transactions as $transaction)
                        <tr wire:key="savings-movement-{{ $transaction->id }}">
                            <td><code>{{ str($transaction->reference)->limit(10) }}</code></td>
                            <td>
                                <a class="text-link" href="{{ route('savings.show', $transaction->account) }}">{{ $transaction->account->account_number }}</a>
                                <small>{{ $transaction->account->membership->person->full_name }}</small>
                            </td>
                            <td><span class="badge {{ $transaction->type === 'deposit' ? 'success' : 'warning' }}">{{ \App\Models\SavingsTransaction::TYPE_LABELS[$transaction->type] ?? $transaction->type }}</span></td>
                            <td>{{ $transaction->account->currency }} {{ number_format($transaction->amount, 2) }}</td>
                            <td>{{ $transaction->account->currency }} {{ number_format($transaction->balance_after, 2) }}</td>
                            <td>{{ $transaction->effective_at->format('d/m/Y H:i') }}</td>
                            <td>
                                @if(auth()->user()->role === 'cooperative_admin' && ! $transaction->reversal_of_id)
                                    <button class="icon-button small" wire:click="reverse({{ $transaction->id }})" title="Reversar" aria-label="Reversar movimiento {{ $transaction->reference }}"><i data-lucide="undo-2"></i></button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td class="empty" colspan="7">No hay movimientos recientes.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
