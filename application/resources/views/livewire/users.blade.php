<div class="stack-lg">
    @if(session('setup_link'))
        <section class="panel">
            <h3>Enlace privado de acceso</h3>
            <label>Comparte este enlace solo con el titular. Se usa una vez y vence en 60 minutos.
                <input type="url" readonly value="{{ session('setup_link') }}">
            </label>
        </section>
    @endif
    <form wire:submit="save" class="panel">
        <div class="panel-heading"><div><span class="eyebrow">Acceso local</span><h3>Invitar a un usuario</h3></div></div>
        <div class="form-grid">
            <label>Rol<select wire:model.live="role">
                @foreach(\App\Livewire\Users::STAFF_ROLES as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
                <option value="member">Socio</option>
            </select></label>
            @if($role === 'member')
                <label>Socio<select wire:model="membershipId" required>
                    <option value="">Selecciona un socio registrado</option>
                    @foreach($memberships as $membership)
                        <option value="{{ $membership->id }}">{{ $membership->person->full_name }} · {{ $membership->member_number }}</option>
                    @endforeach
                </select></label>
            @else
                <label>Nombre<input wire:model="name" required></label>
            @endif
            <label>Correo<input wire:model="email" type="email" required></label>
            @if($errors->any())
                <ul class="notice form-errors span-2" role="alert">
                    @foreach($errors->getMessages() as $field => $messages)
                        @unless(str_starts_with($field, 'roleChanges.'))
                            @foreach($messages as $error)<li>{{ $error }}</li>@endforeach
                        @endunless
                    @endforeach
                </ul>
            @endif
            <div class="form-actions"><button class="button primary" type="submit">Generar enlace de acceso</button></div>
        </div>
    </form>
    <section class="panel table-panel">
        <div class="panel-heading"><h3>Usuarios de la cooperativa</h3></div>
        @error('userStatus')<p class="notice form-errors" role="alert">{{ $message }}</p>@enderror
        <div class="table-wrap">
            <table>
                <thead><tr><th>Usuario</th><th>Correo</th><th>Rol</th><th>Estado</th><th>Acciones</th></tr></thead>
                <tbody>
                    @foreach($users as $user)
                        <tr wire:key="user-{{ $user->id }}">
                            <td><strong>{{ $user->name }}</strong></td><td>{{ $user->email }}</td>
                            <td>{{ \App\Livewire\Users::STAFF_ROLES[$user->role] ?? 'Socio' }}</td>
                            <td><span class="badge {{ $user->active ? 'success' : 'warning' }}">{{ $user->active ? 'Activo' : 'Inactivo' }}</span></td>
                            <td>
                                @if($user->id !== auth()->id())
                                    <button class="button ghost" type="button" wire:click="toggle({{ $user->id }})" wire:confirm="{{ $user->active ? '¿Desactivar esta cuenta y cerrar sus sesiones?' : '¿Activar esta cuenta?' }}">{{ $user->active ? 'Desactivar' : 'Activar' }}</button>
                                    @if($user->active)
                                        <button class="button ghost" type="button" wire:click="issueSetupLink({{ $user->id }})">Generar enlace de recuperación</button>
                                    @endif
                                    @if(isset(\App\Livewire\Users::STAFF_ROLES[$user->role]))
                                        <details class="disclosure" @if($errors->has('roleChanges.'.$user->id)) open @endif>
                                            <summary>Cambiar rol</summary>
                                            <form wire:submit="changeStaffRole({{ $user->id }})" class="stack">
                                                <label>Nuevo rol<select wire:model="roleChanges.{{ $user->id }}">
                                                    <option value="">Selecciona un rol</option>
                                                    @foreach(\App\Livewire\Users::STAFF_ROLES as $value => $label)
                                                        <option value="{{ $value }}">{{ $label }}</option>
                                                    @endforeach
                                                </select></label>
                                                @error('roleChanges.'.$user->id)<p class="field-error" role="alert">{{ $message }}</p>@enderror
                                                <button class="button ghost" type="submit">Guardar rol</button>
                                            </form>
                                        </details>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
