<?php

namespace App\Livewire\Products;

use App\Models\Product;
use App\Services\AuditLogger;
use Livewire\Component;

class ProductForm extends Component
{
    public ?Product $product = null;
    public string $name = '';
    public string $sku = '';
    public string $category = '';
    public string $price = '0';
    public string $stock = '0';
    public string $description = '';
    public bool $is_active = true;
    public bool $isEditing = false;

    public function mount(?Product $product = null): void
    {
        if (! auth()->user()->can('products.create') && ! auth()->user()->can('products.edit')) {
            abort(403);
        }

        if ($product?->exists) {
            $this->product = $product;
            $this->name = $product->name;
            $this->sku = $product->sku;
            $this->category = $product->category ?? '';
            $this->price = (string) $product->price;
            $this->stock = (string) $product->stock;
            $this->description = $product->description ?? '';
            $this->is_active = $product->is_active;
            $this->isEditing = true;
        }
    }

    protected function rules(): array
    {
        $rules = [
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string|max:2000',
            'is_active' => 'boolean',
        ];

        if ($this->product) {
            $rules['sku'] = 'required|string|max:100|unique:products,sku,' . $this->product->id . ',id,tenant_id,' . auth()->user()->tenant_id;
        } else {
            $rules['sku'] = 'required|string|max:100|unique:products,sku,NULL,id,tenant_id,' . auth()->user()->tenant_id;
        }

        return $rules;
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'sku' => $this->sku,
            'category' => $this->category ?: null,
            'price' => $this->price,
            'stock' => $this->stock,
            'description' => $this->description ?: null,
            'is_active' => $this->is_active,
        ];

        if ($this->product) {
            $oldData = $this->product->only(['name', 'sku', 'price', 'stock', 'is_active']);
            $this->product->update($data);

            AuditLogger::log('product_update', Product::class, $this->product->id, $oldData, $data);

            session()->flash('status', 'Produk berhasil diperbarui.');
        } else {
            $data['created_by'] = auth()->id();
            $product = Product::create($data);

            AuditLogger::log('product_create', Product::class, $product->id, null, $data);

            session()->flash('status', 'Produk baru berhasil dibuat.');
        }

        $this->redirect(route('products.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.products.form')->layout('layouts.app', [
            'header' => $this->isEditing ? 'Edit Produk' : 'Tambah Produk',
        ]);
    }
}
