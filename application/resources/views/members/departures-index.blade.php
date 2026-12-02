<x-layouts.app title="Desvinculaciones">
    <div class="stack-lg">
        <div class="toolbar">
            <div><span class="eyebrow">Membresías</span><h2>Solicitudes de desvinculación</h2></div>
            <a class="button ghost" href="{{ route('members') }}"><i data-lucide="arrow-left"></i> Volver a socios</a>
        </div>
        <section class="panel table-panel">
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Socio</th><th>Fecha de solicitud</th><th>Estado</th><th>Acción</th></tr></thead>
                    <tbody>
                        @forelse($departures as $departure)
                            <tr>
                                <td><strong>{{ $departure->membership->person->full_name }}</strong><small>{{ $departure->membership->member_number }}</small></td>
                                <td>{{ $departure->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ \App\Models\MembershipDeparture::STATUS_LABELS[$departure->status] }}</td>
                                <td><a class="text-link" href="{{ route('members.departure.show', $departure->membership) }}">Ver desvinculación</a></td>
                            </tr>
                        @empty
                            <tr><td class="empty" colspan="4">No hay solicitudes de desvinculación.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <x-page-links :pages="$departures" label="Páginas de solicitudes de desvinculación" />
        </section>
    </div>
</x-layouts.app>
