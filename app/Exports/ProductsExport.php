<?php

namespace App\Exports;

use App\Models\Product;
use App\Services\AuditLogger;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProductsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function __construct(
        protected string $search = '',
        protected string $categoryFilter = '',
        protected string $statusFilter = '',
    ) {}

    public function query()
    {
        return Product::query()
            ->when($this->search, fn ($q) => $q->where(function ($sq) {
                $sq->where('name', 'like', "%{$this->search}%")
                   ->orWhere('sku', 'like', "%{$this->search}%")
                   ->orWhere('category', 'like', "%{$this->search}%");
            }))
            ->when($this->categoryFilter, fn ($q) => $q->where('category', $this->categoryFilter))
            ->when($this->statusFilter !== '', fn ($q) => $q->where('is_active', $this->statusFilter === 'active'))
            ->orderBy('name');
    }

    public function headings(): array
    {
        return [
            'SKU',
            'Nama Produk',
            'Kategori',
            'Harga',
            'Stok',
            'Status',
            'Dibuat',
        ];
    }

    public function map($product): array
    {
        return [
            $product->sku,
            $product->name,
            $product->category,
            $product->price,
            $product->stock,
            $product->is_active ? 'Aktif' : 'Nonaktif',
            $product->created_at->format('d M Y H:i'),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    /**
     * Log the export action.
     */
    public function logExport(): void
    {
        AuditLogger::log('product_export', null, null, null, [
            'filters' => [
                'search' => $this->search,
                'category' => $this->categoryFilter,
                'status' => $this->statusFilter,
            ],
        ]);
    }
}
