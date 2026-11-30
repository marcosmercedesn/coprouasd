<div class="stack-lg">
    @if(auth()->user()->hasAnyRole('member', 'loan_officer', 'cooperative_admin'))
        <form wire:submit="submit" class="panel">
            <div class="panel-heading">
                <h3>Nueva solicitud</h3>
                @if(auth()->user()->role === 'cooperative_admin')
                    <a class="button ghost" href="{{ route('loan-products') }}">Configurar productos</a>
                @endif
            </div>
            @if($products->isEmpty() || $memberships->isEmpty())
                <p class="empty">{{ $products->isEmpty() ? 'No hay productos disponibles para solicitar.' : 'No hay socios activos disponibles para esta solicitud.' }}</p>
            @else
                @php($selectedProduct = $products->firstWhere('id', $productId))
                <div class="form-grid">
                    <label>Socio<select wire:model="membershipId"><option value="">Selecciona</option>@foreach($memberships as $item)<option value="{{ $item->id }}">{{ $item->person->full_name }} · {{ $item->member_number }}</option>@endforeach</select></label>
                    <label>Producto<select wire:model.live="productId"><option value="">Selecciona</option>@foreach($products as $product)<option value="{{ $product->id }}">{{ $product->name }} · {{ $product->annual_rate }}%</option>@endforeach</select></label>
                    @if($selectedProduct)
                        <div class="span-2 count">
                            Montos: RD$ {{ number_format($selectedProduct->minimum_amount, 2) }}–{{ number_format($selectedProduct->maximum_amount, 2) }} ·
                            Plazos: {{ $selectedProduct->minimum_term_months }}–{{ $selectedProduct->maximum_term_months }} meses.
                            @if($selectedProduct->required_documents)
                                Documentos requeridos: {{ implode(', ', array_map(fn ($type) => \App\Models\Document::TYPE_LABELS[$type], $selectedProduct->required_documents)) }}.
                                <a class="text-link" href="{{ route('documents') }}">Ir a documentos</a>
                            @endif
                        </div>
                    @endif
                    <label>Monto (RD$)<input wire:model="amount" type="number" step="0.01" min="1"></label>
                    <label>Plazo (meses)<input wire:model="termMonths" type="number" min="1" max="360"></label>
                    <label class="span-2">Finalidad<textarea wire:model="purpose" rows="2" maxlength="500"></textarea></label>
                    @if($simulation)
                        <p class="notice success span-2" role="status">Cuota mensual estimada: RD$ {{ number_format($simulation['monthly'], 2) }} · Total estimado: RD$ {{ number_format($simulation['total'], 2) }}.</p>
                    @endif
                    @if($errors->any())
                        <ul class="notice form-errors span-2" role="alert">
                            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                        </ul>
                    @endif
                    <div class="form-actions">
                        <button class="button ghost" type="button" wire:click="simulate">Simular cuota</button>
                        <button class="button primary" type="submit">Enviar solicitud</button>
                    </div>
                </div>
            @endif
        </form>
    @endif
    <section class="panel table-panel">
        <div class="panel-heading"><h3>{{ auth()->user()->role === 'member' ? 'Mis solicitudes' : 'Bandeja de solicitudes' }}</h3></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Solicitud</th><th>Socio</th><th>Producto</th><th>Monto</th><th>Fecha</th><th>Estado</th></tr></thead>
                <tbody>
                    @forelse($applications as $application)
                        <tr wire:key="application-{{ $application->id }}">
                            <td><a class="text-link" href="{{ route('loans.applications.show', $application) }}">Ver solicitud #{{ $application->id }}</a></td>
                            <td>{{ $application->membership->person->full_name }}</td><td>{{ $application->productName() }}</td>
                            <td>RD$ {{ number_format($application->amount, 2) }}</td><td>{{ $application->created_at->format('d/m/Y') }}</td>
                            <td>{{ $application->statusLabel() }}</td>
                        </tr>
                    @empty
                        <tr><td class="empty" colspan="6">Todavía no hay solicitudes.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-page-links :pages="$applications" label="Páginas de solicitudes" live />
    </section>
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
        <x-page-links :pages="$loans" label="Páginas de préstamos desembolsados" live />
    </section>
</div>