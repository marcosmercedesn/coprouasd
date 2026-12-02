<x-layouts.app title="Ficha del socio">
    @php($person = $membership->person)
    <div class="stack-lg">
        <div class="toolbar">
            <div>
                <span class="eyebrow">{{ $membership->member_number }}</span>
                <h2>{{ $person->full_name }}</h2>
            </div>
            <div class="button-group">
                <a class="button ghost" href="{{ route('members') }}"><i data-lucide="arrow-left"></i> Volver a socios</a>
                @if(auth()->user()->hasAnyRole('cooperative_admin', 'auditor', 'member'))
                    <a class="button secondary" href="{{ route('members.departure.show', $membership) }}">Desvinculación del socio</a>
                @endif
            </div>
        </div>

        <section class="panel">
            <div class="panel-heading">
                <h3>Datos personales y membresía</h3>
                <span class="badge {{ $membership->status === 'active' ? 'success' : 'warning' }}">{{ \App\Models\Membership::STATUS_LABELS[$membership->status] ?? $membership->status }}</span>
            </div>
            <dl class="form-grid record-details">
                <div><dt>Documento</dt><dd>{{ $person->document_number }}</dd></div>
                <div><dt>Fecha de ingreso</dt><dd>{{ $membership->joined_at?->format('d/m/Y') ?? 'No registrada' }}</dd></div>
                <div><dt>Correo</dt><dd>{{ $person->email ?? 'No registrado' }}</dd></div>
                <div><dt>Teléfono</dt><dd>{{ $person->phone ?? 'No registrado' }}</dd></div>
                <div><dt>Fecha de nacimiento</dt><dd>{{ $person->birth_date?->format('d/m/Y') ?? 'No registrada' }}</dd></div>
                <div><dt>Ingreso mensual</dt><dd>RD$ {{ number_format($person->monthly_income, 2) }}</dd></div>
                <div class="span-2"><dt>Dirección</dt><dd>{{ $person->address ?? 'No registrada' }}</dd></div>
                @if($membership->decision_reason)<div class="span-2"><dt>Motivo del estado</dt><dd>{{ $membership->decision_reason }}</dd></div>@endif
            </dl>
        </section>
        @if(auth()->user()->role === 'cooperative_admin' && isset(\App\Models\Membership::STATUS_TRANSITIONS[$membership->status]))
            <details class="panel disclosure" @if($errors->membershipStatus->any()) open @endif>
                <summary>Decidir estado de membresía</summary>
                <form method="post" class="form-grid" action="{{ route('members.status', $membership) }}">
                    @csrf
                    <label>Nuevo estado<select name="status" required>
                        <option value="">Selecciona</option>
                        @foreach(\App\Models\Membership::STATUS_TRANSITIONS[$membership->status] as $status)
                            <option value="{{ $status }}" @selected(old('status') === $status)>{{ \App\Models\Membership::STATUS_LABELS[$status] }}</option>
                        @endforeach
                    </select></label>
                    <label>Motivo<textarea name="reason" minlength="8" maxlength="500" required>{{ old('reason') }}</textarea></label>
                    @if($errors->membershipStatus->any())
                        <ul class="notice form-errors span-2" role="alert">
                            @foreach($errors->membershipStatus->all() as $error)<li>{{ $error }}</li>@endforeach
                        </ul>
                    @endif
                    <div class="form-actions"><button class="button primary" type="submit">Registrar decisión</button></div>
                </form>
            </details>
        @endif

        @if($canEdit)
            <details class="panel disclosure" @if($errors->profile->any()) open @endif>
                <summary>Editar datos del socio</summary>
                <form method="post" action="{{ route('members.update', $membership) }}" class="form-grid">
                    @csrf
                    @method('PUT')
                    @if($errors->profile->any())
                        <ul class="notice form-errors span-2" role="alert">
                            @foreach($errors->profile->all() as $error)<li>{{ $error }}</li>@endforeach
                        </ul>
                    @endif
                    <label>Documento<input name="document_number" value="{{ old('document_number', $person->document_number) }}" maxlength="30" required></label>
                    <label>Nombres<input name="first_name" value="{{ old('first_name', $person->first_name) }}" maxlength="80" required></label>
                    <label>Apellidos<input name="last_name" value="{{ old('last_name', $person->last_name) }}" maxlength="80" required></label>
                    <label>Correo<input name="email" type="email" value="{{ old('email', $person->email) }}" maxlength="255"></label>
                    <label>Teléfono<input name="phone" type="tel" value="{{ old('phone', $person->phone) }}" maxlength="30"></label>
                    <label>Fecha de nacimiento<input name="birth_date" type="date" value="{{ old('birth_date', $person->birth_date?->toDateString()) }}" max="{{ today()->toDateString() }}"></label>
                    <label>Ingreso mensual (RD$)<input name="monthly_income" type="number" value="{{ old('monthly_income', $person->monthly_income) }}" min="0" max="999999999999.99" step="0.01" required></label>
                    <label class="span-2">Dirección<input name="address" value="{{ old('address', $person->address) }}" maxlength="255"></label>
                    <div class="form-actions"><button class="button primary" type="submit">Guardar cambios</button></div>
                </form>
            </details>
        @elseif($canManage)
            <p class="panel count">Esta ficha es compartida por varias cooperativas. Solo la administración de la plataforma puede editar los datos personales.</p>
        @endif

        @if($accounts)
            <section class="panel table-panel">
                <div class="panel-heading"><h3>Cuentas de ahorro</h3><span class="count">{{ trans_choice('{1} :count cuenta|[0,*] :count cuentas', $accounts->total()) }}</span></div>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Cuenta</th><th>Producto</th><th>Saldo</th><th>Estado</th><th>Documento</th></tr></thead>
                        <tbody>
                            @forelse($accounts as $account)
                                <tr>
                                    <td>
                                        <strong>{{ $account->account_number }}</strong>
                                        <small><a class="text-link" href="{{ route('savings.show', $account) }}" aria-label="Ver detalle de la cuenta {{ $account->account_number }}">Ver detalle</a></small>
                                    </td>
                                    <td>{{ $account->product_name }}</td>
                                    <td>{{ $account->currency }} {{ number_format($account->balance, 2) }}</td>
                                    <td>{{ $account->status === 'active' ? 'Activa' : $account->status }}</td>
                                    <td><a class="text-link" href="{{ route('pdf.statement', $account) }}">Estado de cuenta PDF</a></td>
                                </tr>
                            @empty
                                <tr><td class="empty" colspan="5">Este socio no tiene cuentas de ahorro.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <x-page-links :pages="$accounts" label="Páginas de cuentas de ahorro" />
            </section>
        @endif

        @if($applications)
            <section class="panel table-panel">
                <div class="panel-heading"><h3>Préstamos y solicitudes</h3><span class="count">{{ trans_choice('{1} :count registro|[0,*] :count registros', $applications->total()) }}</span></div>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Préstamo</th><th>Producto</th><th>Monto solicitado</th><th>Fecha de solicitud</th><th>Estado</th><th>Saldo actual</th></tr></thead>
                        <tbody>
                            @forelse($applications as $application)
                                @php($loan = $application->loan)
                                <tr>
                                    <td>
                                        @if($loan)
                                            <strong>{{ $loan->loan_number }}</strong>
                                            <small><a class="text-link" href="{{ route('loans.show', $loan) }}" aria-label="Ver detalle del préstamo {{ $loan->loan_number }}">Ver detalle</a></small>
                                        @else
                                            Sin préstamo desembolsado
                                        @endif
                                        <small><a class="text-link" href="{{ route('loans.applications.show', $application) }}">Ver solicitud</a></small>
                                    </td>
                                    <td>{{ $application->productName() }}</td>
                                    <td>RD$ {{ number_format($application->amount, 2) }}</td>
                                    <td>{{ $application->created_at->format('d/m/Y') }}</td>
                                    <td>{{ $loan ? (\App\Models\Loan::STATUS_LABELS[$loan->status] ?? $loan->status) : $application->statusLabel() }}</td>
                                    <td>{{ $loan ? 'RD$ '.number_format($loan->outstanding_balance, 2) : '—' }}</td>
                                </tr>
                            @empty
                                <tr><td class="empty" colspan="6">Este socio no tiene solicitudes de préstamo.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <x-page-links :pages="$applications" label="Páginas de préstamos y solicitudes" />
            </section>
        @endif

        @if($corrections)
            <section class="panel" id="correcciones">
                <h3>Solicitudes de corrección</h3>
                @if($errors->correction->any())
                    <ul class="notice form-errors" role="alert">
                        @foreach($errors->correction->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                @endif
                @if(auth()->user()->role === 'member')
                    <form method="post" class="form-grid" action="{{ route('members.corrections.store', $membership) }}">
                        @csrf
                        <label>Tipo<select name="kind">@foreach(\App\Models\MemberCorrectionRequest::KINDS as $key => $label)<option value="{{ $key }}">{{ $label }}</option>@endforeach</select></label>
                        <label class="span-2">Qué se debe corregir<textarea name="description" rows="2" minlength="10" maxlength="1000" required>{{ old('description') }}</textarea></label>
                        <div class="form-actions"><button class="button primary" type="submit">Solicitar corrección</button></div>
                    </form>
                @endif
                @forelse($corrections as $correction)
                    <article class="record-note">
                        <strong>{{ \App\Models\MemberCorrectionRequest::KINDS[$correction->kind] }} · {{ \App\Models\MemberCorrectionRequest::STATUSES[$correction->status] }}</strong>
                        <time class="count">{{ $correction->created_at->format('d/m/Y H:i') }}</time>
                        <p>{{ $correction->description }}</p>
                        @if($correction->resolution)<p><strong>Resolución:</strong> {{ $correction->resolution }}</p>@endif
                        @if(auth()->user()->role === 'cooperative_admin' && $correction->status === 'pending')
                            <details class="disclosure">
                                <summary>Resolver solicitud</summary>
                                <form method="post" class="form-grid" action="{{ route('members.corrections.resolve', ['membership' => $membership, 'correction' => $correction]) }}">
                                    @csrf
                                    <label class="span-2">Resolución<textarea name="resolution" minlength="8" maxlength="1000" required></textarea></label>
                                    <p class="count span-2">Corrige primero el dato en su módulo. La resolución no modifica datos automáticamente.</p>
                                    <div class="form-actions"><button name="status" value="rejected" class="button ghost">Rechazar</button><button name="status" value="approved" class="button primary">Aprobar corrección</button></div>
                                </form>
                            </details>
                        @endif
                    </article>
                @empty
                    <p class="empty">Todavía no hay solicitudes de corrección.</p>
                @endforelse
                <x-page-links :pages="$corrections" label="Páginas de solicitudes de corrección" />
            </section>
        @endif

        @if($notes)
            <section class="panel" id="notas">
                <div class="panel-heading">
                    <div><h3>Notas internas</h3><p class="count">No se muestran en el portal del socio.</p></div>
                    <span class="count">{{ trans_choice('{1} :count nota|[0,*] :count notas', $notes->total()) }}</span>
                </div>
                @if($canAddNote)
                    <form method="post" action="{{ route('members.notes.store', $membership) }}" class="form-grid">
                        @csrf
                        <label class="span-2">Nueva nota<textarea name="body" rows="3" maxlength="2000" required>{{ old('body') }}</textarea></label>
                        @error('body')<p class="notice form-errors span-2" role="alert">{{ $message }}</p>@enderror
                        <div class="form-actions"><button class="button primary" type="submit">Agregar nota</button></div>
                    </form>
                @endif
                @forelse($notes as $note)
                    <article class="record-note">
                        <strong>{{ $note->author?->name ?? 'Usuario eliminado' }}</strong>
                        <time class="count" datetime="{{ $note->created_at->toAtomString() }}">{{ $note->created_at->format('d/m/Y H:i') }}</time>
                        <p>{{ $note->body }}</p>
                    </article>
                @empty
                    <p class="empty">Todavía no hay notas para este socio.</p>
                @endforelse
                <x-page-links :pages="$notes" label="Páginas de notas internas" />
            </section>
        @endif
    </div>
</x-layouts.app>
