<div class="stack-lg">
    <div class="toolbar"><div class="search"><i data-lucide="search"></i><input wire:model.live.debounce.300ms="search" placeholder="Buscar por nombre o documento" aria-label="Buscar socios"></div>@if(auth()->user()->hasAnyRole('cooperative_admin','platform_admin'))<button class="button primary" wire:click="$toggle('showForm')"><i data-lucide="user-plus"></i> Nuevo socio</button>@endif</div>
    @if($showForm)<section class="panel"><div class="panel-heading"><div><span class="eyebrow">Nueva membresía</span><h3>Datos del socio</h3></div></div><form wire:submit="save" class="form-grid"><label>Documento<input wire:model="document_number" required></label><label>Nombres<input wire:model="first_name" required></label><label>Apellidos<input wire:model="last_name" required></label><label>Correo<input wire:model="email" type="email"></label><label>Teléfono<input wire:model="phone"></label><label>Ingreso mensual<input wire:model="monthly_income" type="number" min="0"></label><div class="form-actions"><button class="button ghost" type="button" wire:click="$set('showForm', false)">Cancelar</button><button class="button primary" type="submit">Registrar socio</button></div></form></section>@endif
    <section class="panel table-panel">
        <div class="panel-heading"><div><span class="eyebrow">Directorio</span><h3>Socios de la cooperativa</h3></div><span class="count">{{ $memberships->total() }} registros</span></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Socio</th><th>Documento</th><th>Membresía</th><th>Ingreso</th><th>Estado</th><th>Acciones</th></tr></thead>
                <tbody>
                    @forelse($memberships as $membership)
                        <tr>
                            <td><strong>{{ $membership->person->full_name }}</strong><small>{{ $membership->person->email }}</small></td>
                            <td>{{ $membership->person->document_number }}</td>
                            <td>{{ $membership->member_number }}</td>
                            <td>RD$ {{ number_format($membership->person->monthly_income, 2) }}</td>
                            <td><span class="badge success">{{ ucfirst($membership->status) }}</span></td>
                            <td><a class="text-link" href="{{ route('members.show', $membership) }}" aria-label="Ver ficha de {{ $membership->person->full_name }}">Ver ficha</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty">No se encontraron socios.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $memberships->links() }}
    </section>
</div>