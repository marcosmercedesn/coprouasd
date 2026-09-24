<div class="stack-lg">
    <section class="welcome-band"><div><span class="eyebrow">{{ auth()->user()->cooperative?->name ?? 'Vista global' }}</span><h2>Hola, {{ str(auth()->user()->name)->before(' ·') }}</h2><p>Este tablero prioriza la información y las tareas disponibles para tu rol.</p></div><span class="status-pill"><i data-lucide="shield-check"></i> Contexto protegido</span></section>
    <section class="metric-grid">
        @foreach($metrics as $label => $value)<article class="metric"><span>{{ $label }}</span><strong>{{ in_array($label, ['Ahorros','Cartera activa']) ? 'RD$ '.number_format($value, 2) : number_format($value) }}</strong><small>Actualizado ahora</small></article>@endforeach
    </section>
    <section class="split-grid">
        <article class="panel"><div class="panel-heading"><div><span class="eyebrow">Atención</span><h3>Solicitudes pendientes</h3></div><a class="text-link" href="{{ auth()->user()->isPlatformAdmin() ? route('cooperatives') : route('loans') }}">Ver todas</a></div>
            @forelse($pending as $item)<div class="list-row"><span class="list-icon"><i data-lucide="file-clock"></i></span><div><strong>{{ $item->membership->person->full_name }}</strong><small>RD$ {{ number_format($item->amount, 2) }} · Score {{ $item->score_snapshot ?? 'N/D' }}</small></div><span class="badge warning">Pendiente</span></div>@empty<p class="empty">No hay solicitudes pendientes para este contexto.</p>@endforelse
        </article>
        <article class="panel"><div class="panel-heading"><div><span class="eyebrow">Trazabilidad</span><h3>Actividad reciente</h3></div></div>
            @forelse($events as $event)<div class="list-row"><span class="list-icon"><i data-lucide="activity"></i></span><div><strong>{{ str_replace('.', ' · ', $event->action) }}</strong><small>{{ $event->created_at->diffForHumans() }}</small></div><span class="badge success">Registrado</span></div>@empty<p class="empty">La actividad aparecerá aquí.</p>@endforelse
        </article>
    </section>
</div>