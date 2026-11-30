<x-layouts.app title="Cobros">
    <div class="stack-lg">
        <section class="panel">
            <div class="panel-heading">
                <div>
                    <span class="eyebrow">Cobranza</span>
                    <h3>Buscar préstamos para cobrar</h3>
                    <p class="count">Las cuotas vencidas son las que aún tienen saldo y cuya fecha de pago ya pasó.</p>
                </div>
            </div>
            <form method="get" action="{{ route('collections.index') }}" class="form-grid">
                <label>Buscar socio o préstamo<input name="search" value="{{ $filters['search'] ?? '' }}" maxlength="100" placeholder="Nombre, apellido o número de préstamo"></label>
                <label>Estado de cuotas
                    <select name="due">
                        <option value="">Todos los préstamos activos</option>
                        <option value="overdue" @selected(($filters['due'] ?? '') === 'overdue')>Con cuotas vencidas</option>
                        <option value="current" @selected(($filters['due'] ?? '') === 'current')>Sin cuotas vencidas</option>
                    </select>
                </label>
                @if($errors->hasAny(['search', 'due', 'loan']))
                    <ul class="notice form-errors span-2" role="alert">
                        @foreach(['search', 'due', 'loan'] as $field)
                            @error($field)<li>{{ $message }}</li>@enderror
                        @endforeach
                    </ul>
                @endif
                <div class="form-actions">
                    <a class="button ghost" href="{{ route('collections.index') }}">Limpiar filtros</a>
                    <button class="button primary" type="submit">Aplicar filtros</button>
                </div>
            </form>
        </section>

        @if($selected)
            @include('payments.form', ['loan' => $selected, 'action' => route('collections.store', ['loan' => $selected] + $filters)])
        @endif

        <section class="panel table-panel">
            <div class="panel-heading">
                <h3>Préstamos activos</h3>
                <span class="count">{{ trans_choice('{1} :count préstamo|[0,*] :count préstamos', $loans->total()) }}</span>
            </div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Préstamo</th><th>Socio</th><th>Saldo de capital</th><th>Cuotas vencidas</th><th>Importe vencido</th></tr></thead>
                    <tbody>
                        @forelse($loans as $loan)
                            <tr>
                                <td>
                                    <a class="text-link" href="{{ route('loans.show', $loan) }}">{{ $loan->loan_number }}</a>
                                    <small><a class="text-link" href="{{ route('collections.index', $filters + ['loan' => $loan->id]) }}#registrar-pago" aria-label="Registrar pago de {{ $loan->loan_number }}">Registrar pago</a></small>
                                </td>
                                <td>
                                    <a class="text-link" href="{{ route('members.show', $loan->application->membership) }}">{{ $loan->application->membership->person->full_name }}</a>
                                    <small>{{ $loan->application->membership->member_number }}</small>
                                </td>
                                <td>RD$ {{ number_format($loan->outstanding_balance, 2) }}</td>
                                <td>
                                    @if($loan->overdue_installments_count)
                                        <span class="badge warning">{{ trans_choice('{1} :count vencida|[0,*] :count vencidas', $loan->overdue_installments_count) }}</span>
                                    @else
                                        <span class="badge neutral">Sin atraso</span>
                                    @endif
                                </td>
                                <td>RD$ {{ number_format($loan->overdue_balance ?? 0, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td class="empty" colspan="5">No hay préstamos activos que coincidan con los filtros.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <x-page-links :pages="$loans" label="Páginas de préstamos para cobrar" />
        </section>
    </div>
</x-layouts.app>
