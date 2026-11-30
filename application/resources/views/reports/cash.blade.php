<x-layouts.app title="Cuadre de caja">
    <div class="stack-lg">
        <section class="panel">
            <div class="panel-heading">
                <div><h3>Movimientos registrados</h3><p class="count">Los reversos se reflejan en la fecha en que se registraron. Este reporte no certifica el efectivo físico.</p></div>
                <div class="button-group"><a class="button ghost" href="{{ route('reports') }}">Cartera</a><a class="button secondary" href="{{ route('reports.cash.export', $filters) }}">Exportar CSV</a></div>
            </div>
            <form method="get" action="{{ route('reports.cash') }}" class="form-grid">
                <label>Desde<input type="date" name="from" value="{{ $filters['from'] }}" required></label>
                <label>Hasta<input type="date" name="until" value="{{ $filters['until'] }}" required></label>
                <label>Usuario<select name="actor">
                    <option value="">Todos los usuarios</option>
                    @foreach($actors as $actor)
                        <option value="{{ $actor->id }}" @selected((string) ($filters['actor'] ?? '') === (string) $actor->id)>{{ $actor->name }}</option>
                    @endforeach
                </select></label>
                @if($errors->any())
                    <ul class="notice form-errors span-2" role="alert">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                @endif
                <div class="form-actions"><button class="button primary" type="submit">Aplicar filtros</button></div>
            </form>
        </section>
        <section class="metric-grid" aria-label="Totales de caja">
            <article class="metric"><span>Entradas</span><strong>RD$ {{ number_format($totals->inflow, 2) }}</strong></article>
            <article class="metric"><span>Salidas</span><strong>RD$ {{ number_format($totals->outflow, 2) }}</strong></article>
            <article class="metric"><span>Neto</span><strong>RD$ {{ number_format($totals->net, 2) }}</strong></article>
        </section>
        <section class="panel table-panel">
            <div class="panel-heading"><h3>Detalle del período</h3></div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Fecha</th><th>Operación</th><th>Referencia</th><th>Usuario</th><th>Monto</th></tr></thead>
                    <tbody>
                        @forelse($movements as $movement)
                            <tr><td>{{ $movement->occurred_at }}</td><td>{{ $movement->operation }}</td><td><code>{{ $movement->reference }}</code></td><td>{{ $movement->actor ?? 'Sin usuario registrado' }}</td><td>RD$ {{ number_format($movement->amount, 2) }}</td></tr>
                        @empty
                            <tr><td colspan="5" class="empty">No hay operaciones en el período seleccionado.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <x-page-links :pages="$movements" label="Páginas del cuadre" />
        </section>
    </div>
</x-layouts.app>
