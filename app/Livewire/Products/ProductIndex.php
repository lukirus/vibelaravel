<?php

namespace App\Livewire\Products;

use App\Models\Product;
use App\Services\AuditLogger;
use Livewire\Component;
use Livewire\WithPagination;

class ProductIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $categoryFilter = '';
    public string $statusFilter = '';
    public string $sortField = 'name';
    public string $sortDirection = 'asc';

    public function mount(): void
    {
        if (! auth()->user()->can('products.view')) {
            abort(403);
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function delete(Product $product): void
    {
        if (! auth()->user()->can('products.delete')) {
            abort(403);
        }

        AuditLogger::log('product_delete', Product::class, $product->id, [
            'name' => $product->name,
        ]);

        $product->delete();

        session()->flash('status', "Produk '{$product->name}' berhasil dihapus.");
    }

    public function exportExcel(): void
    {
        if (! auth()->user()->can('products.export')) {
            abort(403);
        }

        $params = http_build_query([
            'search' => $this->search,
            'category' => $this->categoryFilter,
            'status' => $this->statusFilter,
        ]);

        $this->redirect(route('products.export') . '?' . $params, navigate: false);
    }

    public function getCategoriesProperty(): array
    {
        return Product::query()
            ->select('category')
            ->distinct()
            ->whereNotNull('category')
            ->orderBy('category')
            ->pluck('category')
            ->toArray();
    }

    public function render()
    {
        $products = Product::query()
            ->when($this->search, fn ($q) => $q->where(function ($sq) {
                $sq->where('name', 'like', "%{$this->search}%")
                   ->orWhere('sku', 'like', "%{$this->search}%")
                   ->orWhere('category', 'like', "%{$this->search}%");
            }))
            ->when($this->categoryFilter, fn ($q) => $q->where('category', $this->categoryFilter))
            ->when($this->statusFilter !== '', fn ($q) => $q->where('is_active', $this->statusFilter === 'active'))
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10);

        return view('livewire.products.index', [
            'products' => $products,
        ])->layout('layouts.app', ['header' => 'Produk']);
    }
}
