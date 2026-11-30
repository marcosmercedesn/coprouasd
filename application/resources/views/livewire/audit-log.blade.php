<div class="stack-lg">
    <section class="panel">
        <div class="panel-heading"><h3>Buscar actividad</h3><span class="status-pill">Solo lectura</span></div>
        <form wire:submit="applyFilters" class="form-grid">
            <label>Acción<input type="search" wire:model="search" maxlength="100" placeholder="Ej. loan.payment"></label>
            <label>Usuario<select wire:model="actor"><option value="">Todos los usuarios</option>@foreach($actors as $actor)<option value="{{ $actor->id }}">{{ $actor->name }}</option>@endforeach</select></label>
            <label>Desde<input type="date" wire:model="from"></label>
            <label>Hasta<input type="date" wire:model="until"></label>
            @if($invalid)<p class="notice form-errors span-2" role="alert">Revisa la búsqueda y el intervalo de fechas.</p>@endif
            <div class="form-actions"><a class="button ghost" href="{{ route('audit') }}">Limpiar filtros</a><button type="submit" class="button primary">Aplicar filtros</button></div>
        </form>
    </section>
    <section class="panel table-panel">
        <div class="table-wrap">
            <table>
                <thead><tr><th>Fecha</th><th>Acción</th><th>Actor</th><th>Objeto</th><th>Finalidad</th><th>Resultado</th></tr></thead>
                <tbody>
                    @forelse($events as $event)
                        <tr wire:key="audit-{{ $event->id }}">
                            <td>{{ $event->created_at->format('d/m/Y H:i:s') }}</td>
                            <td><strong>{{ $event->action }}</strong></td>
                            <td>{{ $event->actor?->name ?? 'Sistema' }}</td>
                            <td>
                                @if($link = $event->recordLink())
                                    <a class="text-link" href="{{ $link }}">{{ class_basename($event->auditable_type) }} #{{ $event->auditable_id }}</a>
                                @else
                                    {{ class_basename($event->auditable_type) }} {{ $event->auditable_id ? '#'.$event->auditable_id : '' }}
                                @endif
                                @if(isset($event->metadata['original_reference']))<small>Referencia original: {{ $event->metadata['original_reference'] }}</small>@endif
                                @if(isset($event->metadata['reason']))<small>{{ $event->metadata['reason'] }}</small>@endif
                            </td>
                            <td>{{ $event->purpose ?? '—' }}</td>
                            <td><span class="badge {{ $event->result === 'success' ? 'success' : 'warning' }}">{{ $event->result === 'success' ? 'Registrado' : $event->result }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty">No se encontraron eventos.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-page-links :pages="$events" label="Páginas de auditoría" live />
    </section>
</div>
