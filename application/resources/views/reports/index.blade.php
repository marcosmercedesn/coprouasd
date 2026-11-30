<x-layouts.app title="Reportes">
    <div class="stack-lg">
        <div class="button-group"><a class="button ghost" href="{{ route('reports.cash') }}">Ver cuadre de caja</a></div>
        <section class="panel">
            <div class="panel-heading">
                <div>
                    <span class="eyebrow">Cartera de crédito</span>
                    <h3>Préstamos desembolsados</h3>
                    <p class="count">Las fechas filtran por desembolso. Los saldos y estados son actuales, no históricos.</p>
                </div>
                <a class="button secondary" href="{{ route('reports.export', $filters) }}"><i data-lucide="download"></i> Exportar CSV</a>
            </div>
            <form method="get" action="{{ route('reports') }}" class="form-grid">
                <label>Buscar socio o préstamo<input name="search" value="{{ $filters['search'] ?? '' }}" maxlength="100" placeholder="Nombre, apellido o número de préstamo"></label>
                <label>Estado
                    <select name="status">
                        <option value="">Todos los estados</option>
                        @foreach(\App\Models\Loan::STATUS_LABELS as $status => $label)
                            <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Desembolso desde<input type="date" name="from" value="{{ $filters['from'] ?? '' }}"></label>
                <label>Desembolso hasta<input type="date" name="until" value="{{ $filters['until'] ?? '' }}"></label>
                @if($errors->any())
                    <ul class="notice form-errors span-2" role="alert">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                @endif
                <div class="form-actions">
                    <a class="button ghost" href="{{ route('reports') }}">Limpiar filtros</a>
                    <button class="button primary" type="submit">Aplicar filtros</button>
                </div>
            </form>
        </section>

        <section class="metric-grid" aria-label="Totales de la selección">
            <article class="metric"><span>Préstamos en la selección</span><strong>{{ number_format($totals->loan_count) }}</strong></article>
            <article class="metric"><span>Préstamos activos</span><strong>{{ number_format($totals->active_count) }}</strong></article>
            <article class="metric"><span>Principal desembolsado</span><strong>RD$ {{ number_format($totals->principal, 2) }}</strong></article>
            <article class="metric"><span>Saldo pendiente actual</span><strong>RD$ {{ number_format($totals->outstanding, 2) }}</strong></article>
        </section>

        <section class="panel table-panel">
            <div class="panel-heading"><h3>Detalle de cartera</h3><span class="count">{{ trans_choice('{1} :count préstamo|[0,*] :count préstamos', $loans->total()) }}</span></div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Préstamo</th><th>Socio</th><th>Producto</th><th>Principal</th><th>Saldo actual</th><th>Desembolso</th><th>Estado</th></tr></thead>
                    <tbody>
                        @forelse($loans as $loan)
                            <tr>
                                <td><a class="text-link" href="{{ route('loans.show', $loan) }}">{{ $loan->loan_number }}</a></td>
                                <td><a class="text-link" href="{{ route('members.show', $loan->application->membership) }}">{{ $loan->application->membership->person->full_name }}</a></td>
                                <td>{{ $loan->application->productName() }}</td>
                                <td>RD$ {{ number_format($loan->principal, 2) }}</td>
                                <td>RD$ {{ number_format($loan->outstanding_balance, 2) }}</td>
                                <td>{{ $loan->disbursed_at->format('d/m/Y') }}</td>
                                <td><span class="badge {{ $loan->status === 'active' ? 'success' : 'neutral' }}">{{ \App\Models\Loan::STATUS_LABELS[$loan->status] ?? $loan->status }}</span></td>
                            </tr>
                        @empty
                            <tr><td class="empty" colspan="7">No hay préstamos que coincidan con los filtros.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <x-page-links :pages="$loans" label="Páginas de la cartera" />
        </section>
    </div>
</x-layouts.app>
