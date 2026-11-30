<?php

namespace App\Livewire;

use App\Models\Document;
use App\Models\LoanProduct;
use App\Services\AuditService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

class LoanProducts extends Component
{
    use WithPagination;

    #[Locked]
    public ?int $productId = null;

    public bool $showForm = false;

    public array $product = [];

    public function createProduct(): void
    {
        $this->authorizeManager();
        $this->resetForm();
        $this->product = [
            'name' => '', 'annual_rate' => '', 'minimum_amount' => '', 'maximum_amount' => '',
            'minimum_term_months' => 3, 'maximum_term_months' => 60, 'active' => true, 'required_documents' => [],
        ];
        $this->showForm = true;
    }

    public function editProduct(int $id): void
    {
        $this->authorizeManager();
        $product = LoanProduct::findOrFail($id);
        $this->resetForm();
        $this->productId = $id;
        $this->product = $product->terms() + ['active' => $product->active];
        $this->showForm = true;
    }

    public function resetForm(): void
    {
        $this->reset(['productId', 'product', 'showForm']);
        $this->resetValidation();
    }

    public function save(AuditService $audit): void
    {
        $this->authorizeManager();
        $data = $this->validate([
            'product.name' => ['required', 'string', 'max:120', Rule::unique('loan_products', 'name')->where('cooperative_id', auth()->user()->cooperative_id)->ignore($this->productId)],
            'product.annual_rate' => ['required', 'numeric', 'min:0', 'max:999.9999', 'decimal:0,4'],
            'product.minimum_amount' => ['required', 'numeric', 'min:1', 'max:999999999999.99', 'decimal:0,2'],
            'product.maximum_amount' => ['required', 'numeric', 'gte:product.minimum_amount', 'max:999999999999.99', 'decimal:0,2'],
            'product.minimum_term_months' => ['required', 'integer', 'min:1', 'max:360'],
            'product.maximum_term_months' => ['required', 'integer', 'gte:product.minimum_term_months', 'max:360'],
            'product.active' => ['required', 'boolean'],
            'product.required_documents' => ['present', 'array'],
            'product.required_documents.*' => ['distinct', Rule::in(array_keys(Document::TYPE_LABELS))],
        ], [
            'product.name.unique' => 'Ya existe un producto con ese nombre en esta cooperativa.',
            'product.maximum_amount.gte' => 'El monto máximo no puede ser menor que el mínimo.',
            'product.maximum_term_months.gte' => 'El plazo máximo no puede ser menor que el mínimo.',
        ], [
            'product.name' => 'nombre', 'product.annual_rate' => 'tasa anual', 'product.minimum_amount' => 'monto mínimo',
            'product.maximum_amount' => 'monto máximo', 'product.minimum_term_months' => 'plazo mínimo',
            'product.maximum_term_months' => 'plazo máximo',
        ])['product'];

        DB::transaction(function () use ($audit, $data): void {
            if ($this->productId === null) {
                $product = LoanProduct::create($data)->refresh();
                $audit->record('loan_product.created', $product, ['terms' => $product->terms(), 'active' => $product->active]);

                return;
            }

            $product = LoanProduct::lockForUpdate()->findOrFail($this->productId);
            $before = $product->terms() + ['active' => $product->active];
            $product->fill($data);
            if ($product->isDirty()) {
                $product->version++;
                $product->save();
                $audit->record('loan_product.updated', $product, [
                    'before' => $before, 'after' => $product->terms() + ['active' => $product->active],
                ]);
            }
        });
        $this->resetForm();
        session()->flash('success', 'Configuración guardada. Los cambios solo se aplican a nuevas solicitudes.');
    }

    private function authorizeManager(): void
    {
        abort_unless(auth()->user()->hasAnyRole('cooperative_admin') && auth()->user()->cooperative_id !== null, 403);
    }

    public function render()
    {
        $this->authorizeManager();

        return view('livewire.loan-products', [
            'products' => LoanProduct::orderByDesc('active')->orderBy('name')->paginate(15),
            'documentTypes' => Document::TYPE_LABELS,
        ])->layout('components.layouts.app', ['title' => 'Productos de préstamo']);
    }
}
