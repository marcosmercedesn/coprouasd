<div class="stack-lg">
    @if(session('setup_link'))
        <section class="panel">
            <h3>Enlace privado para el administrador</h3>
            <label>Comparte este enlace solo con el titular. Se usa una vez y vence en 60 minutos.
                <input type="url" readonly value="{{ session('setup_link') }}">
            </label>
        </section>
    @endif
    <form wire:submit="save" class="panel">
        <div class="panel-heading"><h3>Nueva cooperativa</h3></div>
        <div class="form-grid">
            <label>Nombre<input wire:model="name" required></label>
            <label>Administrador<input wire:model="adminName" required></label>
            <label>Correo<input wire:model="adminEmail" type="email" required></label>
            @if($errors->any())
                <ul class="notice form-errors span-2" role="alert">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            @endif
            <div class="form-actions"><button class="button primary" type="submit">Crear organización</button></div>
        </div>
    </form>
    <section class="card-grid">
        @foreach($cooperatives as $cooperative)
            <article class="org-card"><span class="brand-mark small">{{ mb_substr($cooperative->name, 0, 1) }}</span><div><h3>{{ $cooperative->name }}</h3><p>{{ $cooperative->registration_number ?? 'Registro pendiente' }}</p></div><dl><div><dt>Usuarios</dt><dd>{{ $cooperative->users_count }}</dd></div><div><dt>Socios</dt><dd>{{ $cooperative->memberships_count }}</dd></div><div><dt>Estado</dt><dd>{{ $cooperative->status === 'active' ? 'Activa' : $cooperative->status }}</dd></div></dl></article>
        @endforeach
    </section>
</div>