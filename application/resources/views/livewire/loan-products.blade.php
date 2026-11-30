<div class="stack-lg">
    <div class="toolbar">
        <p>Configura las condiciones que tendrán las nuevas solicitudes. Las solicitudes anteriores conservan sus condiciones.</p>
        <button class="button primary" type="button" wire:click="createProduct">Nuevo producto</button>
    </div>
    @if($showForm)
        <form class="panel stack" wire:submit="save">
            <div class="panel-heading"><h3>{{ $productId ? 'Editar producto' : 'Nuevo producto' }}</h3></div>
            <div class="form-grid">
                <label>Nombre<input wire:model="product.name" maxlength="120" required></label>
                <label>Tasa anual (%)<input type="number" step="0.0001" min="0" max="999.9999" wire:model="product.annual_rate" required></label>
                <label>Monto mínimo (RD$)<input type="number" min="1" step="0.01" wire:model="product.minimum_amount" required></label>
                <label>Monto máximo (RD$)<input type="number" min="1" step="0.01" wire:model="product.maximum_amount" required></label>
                <label>Plazo mínimo (meses)<input type="number" min="1" max="360" wire:model="product.minimum_term_months" required></label>
                <label>Plazo máximo (meses)<input type="number" min="1" max="360" wire:model="product.maximum_term_months" required></label>
                <fieldset>
                    <legend>Documentos requeridos para solicitar</legend>
                    @foreach($documentTypes as $type => $label)
                        <label class="check"><input type="checkbox" wire:model="product.required_documents" value="{{ $type }}"><span>{{ $label }}</span></label>
                    @endforeach
                </fieldset>
                <label class="check"><input type="checkbox" wire:model="product.active"><span>Disponible para nuevas solicitudes</span></label>
                <p class="count span-2">Los pagos son mensuales y no se aplican cargos de mora automáticos.</p>
                @if($errors->any())
                    <ul class="notice form-errors span-2" role="alert">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                @endif
                <div class="form-actions"><button type="button" class="button ghost" wire:click="resetForm">Cancelar</button><button type="submit" class="button primary">Guardar producto</button></div>
            </div>
        </form>
    @endif
    <section class="panel table-panel">
        <div class="panel-heading"><h3>Productos de la cooperativa</h3></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Producto</th><th>Tasa anual</th><th>Montos (RD$)</th><th>Plazos</th><th>Estado</th><th>Acciones</th></tr></thead>
                <tbody>
                    @forelse($products as $item)
                        <tr wire:key="product-{{ $item->id }}">
                            <td><strong>{{ $item->name }}</strong><small>Versión {{ $item->version }}</small></td>
                            <td>{{ $item->annual_rate }}%</td>
                            <td>{{ number_format($item->minimum_amount, 2) }} – {{ number_format($item->maximum_amount, 2) }}</td>
                            <td>{{ $item->minimum_term_months }}–{{ $item->maximum_term_months }} meses</td>
                            <td><span class="badge {{ $item->active ? 'success' : 'neutral' }}">{{ $item->active ? 'Disponible' : 'Retirado' }}</span></td>
                            <td><button class="button ghost" type="button" wire:click="editProduct({{ $item->id }})" aria-label="Editar {{ $item->name }}">Editar</button></td>
                        </tr>
                    @empty
                        <tr><td class="empty" colspan="6">Todavía no hay productos. Crea uno para empezar a recibir solicitudes.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-page-links :pages="$products" label="Páginas de productos" live />
    </section>
</div>
