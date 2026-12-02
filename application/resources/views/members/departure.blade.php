<x-layouts.app title="Desvinculación del socio">
    <div class="stack-lg">
        <div class="toolbar">
            <div><span class="eyebrow">{{ $membership->member_number }}</span><h2>{{ $membership->person->full_name }}</h2></div>
            <div class="button-group">
                <a class="button ghost" href="{{ route('members.show', $membership) }}">Volver a la ficha</a>
                @if(auth()->user()->hasAnyRole('cooperative_admin', 'auditor'))
                    <a class="button secondary" href="{{ route('members.departure.index') }}">Ver bandeja</a>
                @endif
            </div>
        </div>

        <section class="panel stack">
            <div class="panel-heading">
                <h3>Desvinculación del socio</h3>
                <span class="badge neutral">{{ \App\Models\Membership::STATUS_LABELS[$membership->status] }}</span>
            </div>
            <p>La administración solo puede aprobar la baja cuando estén liquidados los ahorros y no queden préstamos ni solicitudes de crédito pendientes. La baja quita el acceso a esta cooperativa, sin borrar el historial ni cambiar el acceso a otras cooperativas.</p>
            @if($errors->departure->any())
                <ul class="notice form-errors" role="alert">
                    @foreach($errors->departure->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            @endif
            @if($canRequest)
                <form method="post" class="form-grid" action="{{ route('members.departure.store', $membership) }}">
                    @csrf
                    <label class="span-2">Motivo de la solicitud<textarea name="reason" minlength="8" maxlength="500" required>{{ old('reason') }}</textarea></label>
                    <div class="form-actions"><button class="button primary" type="submit">Solicitar desvinculación</button></div>
                </form>
            @endif
        </section>

        <section class="panel stack">
            <h3>Historial de solicitudes</h3>
            @forelse($departures as $departure)
                <article class="record-note">
                    <strong>{{ \App\Models\MembershipDeparture::STATUS_LABELS[$departure->status] }}</strong>
                    <time class="count">{{ $departure->created_at->format('d/m/Y H:i') }}</time>
                    <p><strong>Motivo:</strong> {{ $departure->reason }}</p>
                    @if($departure->resolved_at)
                        <p><strong>Decisión:</strong> {{ $departure->resolution }} · {{ $departure->resolved_at->format('d/m/Y H:i') }}</p>
                    @elseif($canResolve)
                        @if($blockers !== [])
                            <p><strong>La aprobación está bloqueada:</strong></p>
                            <ul class="notice form-errors">
                                @foreach($blockers as $blocker)<li>{{ $blocker }}</li>@endforeach
                            </ul>
                            <p><a class="text-link" href="{{ route('members.show', $membership) }}">Ver cuentas y créditos en la ficha</a></p>
                        @endif
                        <form method="post" class="form-grid" action="{{ route('members.departure.resolve', [$membership, $departure]) }}">
                            @csrf
                            <label class="span-2">Motivo de la decisión<textarea name="resolution" minlength="8" maxlength="500" required>{{ old('resolution') }}</textarea></label>
                            @if($blockers === [])
                                <label class="check span-2"><input type="checkbox" name="confirmed" value="1"><span>Entiendo que aprobar la baja revoca el acceso del socio a esta cooperativa.</span></label>
                            @endif
                            <div class="form-actions">
                                <button class="button secondary" name="status" value="rejected">Rechazar solicitud</button>
                                @if($blockers === [])
                                    <button class="button danger" name="status" value="approved">Aprobar desvinculación</button>
                                @endif
                            </div>
                        </form>
                    @endif
                </article>
            @empty
                <p class="empty">No hay solicitudes para esta membresía.</p>
            @endforelse
            <x-page-links :pages="$departures" label="Historial de desvinculaciones" />
        </section>
    </div>
</x-layouts.app>
