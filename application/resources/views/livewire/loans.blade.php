<div class="stack-lg">
    @if(auth()->user()->hasAnyRole('member','loan_officer','cooperative_admin'))<form wire:submit="submit" class="panel"><div class="panel-heading"><div><span class="eyebrow">Crédito</span><h3>Nueva solicitud</h3></div><span class="status-pill">Decisión humana obligatoria</span></div><div class="form-grid"><label>Socio<select wire:model="membershipId"><option value="">Selecciona</option>@foreach($memberships as $item)<option value="{{ $item->id }}">{{ $item->person->full_name }}</option>@endforeach</select></label><label>Producto<select wire:model="productId"><option value="">Selecciona</option>@foreach($products as $product)<option value="{{ $product->id }}">{{ $product->name }} · {{ $product->annual_rate }}%</option>@endforeach</select></label><label>Monto<input wire:model="amount" type="number" min="1000"></label><label>Plazo (meses)<input wire:model="termMonths" type="number" min="3" max="60"></label><label class="span-2">Finalidad<textarea wire:model="purpose" rows="2"></textarea></label><div class="form-actions"><button class="button primary" type="submit">Enviar solicitud</button></div></div></form>@endif
    @if(auth()->user()->hasAnyRole('loan_officer','cooperative_admin'))<section class="panel"><div class="panel-heading"><div><span class="eyebrow">Bandeja</span><h3>Decisiones pendientes</h3></div></div><label>Justificación de decisión<textarea wire:model="decisionReason" rows="2" placeholder="Explica la decisión humana"></textarea></label>@foreach($applications->where('status','submitted') as $application)<div class="decision-row"><div><strong>{{ $application->membership->person->full_name }}</strong><small>RD$ {{ number_format($application->amount,2) }} · {{ $application->term_months }} meses · Score {{ $application->score_snapshot }}</small><p>{{ $application->recommendation }}</p></div><div class="button-group"><button class="button danger" wire:click="reject({{ $application->id }})">Rechazar</button><button class="button primary" wire:click="approve({{ $application->id }})">Aprobar y desembolsar</button></div></div>@endforeach</section>@endif
    @if(auth()->user()->hasAnyRole('cashier', 'cooperative_admin'))
        <div class="toolbar">
            <p class="count">Registra pagos y revisa cuotas vencidas en Cobros.</p>
            <a class="button secondary" href="{{ route('collections.index') }}"><i data-lucide="wallet"></i> Ir a cobros</a>
        </div>
    @endif
    <section class="panel table-panel">
        <div class="panel-heading"><div><span class="eyebrow">Cartera</span><h3>Préstamos desembolsados</h3></div></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Número</th><th>Socio</th><th>Principal</th><th>Saldo</th><th>Estado</th><th>Acciones</th></tr></thead>
                <tbody>
                    @forelse($loans as $loan)
                        <tr>
                            <td><strong>{{ $loan->loan_number }}</strong></td>
                            <td>{{ $loan->application->membership->person->full_name }}</td>
                            <td>RD$ {{ number_format($loan->principal, 2) }}</td>
                            <td>RD$ {{ number_format($loan->outstanding_balance, 2) }}</td>
                            <td><span class="badge {{ $loan->status === 'active' ? 'success' : 'neutral' }}">{{ \App\Models\Loan::STATUS_LABELS[$loan->status] ?? $loan->status }}</span></td>
                            <td>
                                <div class="button-group">
                                    <a class="text-link" href="{{ route('loans.show', $loan) }}" aria-label="Ver detalle de {{ $loan->loan_number }}">Ver detalle</a>
                                    <a class="text-link" href="{{ route('pdf.schedule', $loan) }}">Calendario PDF</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="empty" colspan="6">No hay préstamos desembolsados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>