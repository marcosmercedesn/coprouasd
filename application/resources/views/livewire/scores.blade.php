<div class="stack-lg">
    <section class="panel">
        <div class="panel-heading"><div><h3>Consultar score financiero</h3><p class="count">El puntaje orienta la evaluación; nunca sustituye la decisión humana.</p></div></div>
        <form wire:submit="consult" class="form-grid">
            <label>Socio<select wire:model="membershipId"><option value="">Selecciona un socio</option>@foreach($memberships as $item)<option value="{{ $item->id }}">{{ $item->person->full_name }} · {{ $item->member_number }}</option>@endforeach</select></label>
            @error('membershipId')<p class="notice form-errors" role="alert">{{ $message }}</p>@enderror
            <div class="form-actions">
                @if($canRecalculate)<button class="button ghost" type="button" wire:click="calculate">Recalcular</button>@endif
                <button class="button primary" type="submit">Consultar</button>
            </div>
        </form>
    </section>
    @if($selected)
        <section class="panel">
            <h3>{{ $selected->person->full_name }}</h3>
            <p>{{ $selected->person->score_sharing_authorized_at ? 'Alcance consolidado autorizado' : 'Alcance local de esta cooperativa' }}</p>
            @if(auth()->user()->role === 'member')
                <p class="count">Autorizar la consolidación combina indicadores de tus membresías activas. El personal no verá movimientos, saldos ni el origen de los datos de otras cooperativas.</p>
                <button class="button ghost" type="button" wire:click="changeConsent({{ $selected->person->score_sharing_authorized_at ? 'false' : 'true' }})" wire:confirm="¿Cambiar el alcance de tu score?">{{ $selected->person->score_sharing_authorized_at ? 'Revocar consentimiento' : 'Autorizar consolidación' }}</button>
                <a class="button ghost" href="{{ route('members.show', $selected) }}#correcciones">Solicitar corrección</a>
            @endif
        </section>
        <section class="score-grid">
            @forelse($calculations as $calculation)
                <article class="score-card">
                    <div class="score-ring" style="--score: {{ $calculation->score ?? 0 }}"><strong>{{ $calculation->score ?? 'N/D' }}</strong><span>/ 1000</span></div>
                    <div>
                        <h3>{{ $calculation->category }}</h3>
                        <p>{{ $loop->first ? 'Último resultado disponible' : 'Resultado histórico' }} · Modelo {{ $calculation->version->version }} · {{ $calculation->calculated_at->format('d/m/Y H:i') }}</p>
                        <p class="count">Confianza: {{ $calculation->confidence }}%. {{ $calculation->score === null ? 'Registra actividad para que exista historial suficiente.' : 'Revisa los factores y mantén tus cuotas al día.' }}</p>
                        <div class="factor-list">@foreach($calculation->factors as $factor => $value)<div><span>{{ ucfirst($factor) }}</span><progress max="100" value="{{ $value }}" aria-label="{{ ucfirst($factor) }}"></progress><strong>{{ round($value) }}</strong></div>@endforeach</div>
                    </div>
                </article>
            @empty
                <p class="empty">No hay cálculos para el alcance actual.</p>
            @endforelse
        </section>
    @endif
</div>
