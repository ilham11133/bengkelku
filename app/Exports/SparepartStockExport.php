<?php

namespace App\Exports;

use App\Models\Sparepart;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SparepartStockExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    public function collection(): Collection
    {
        return Sparepart::with('supplier')->orderBy('name')->get();
    }

    public function headings(): array
    {
        return ['Kode', 'Nama Sparepart', 'Supplier', 'Stok', 'Stok Minimum', 'Status', 'Harga Beli', 'Harga Jual'];
    }

    public function map($sparepart): array
    {
        $minStock = (int) ($sparepart->min_stock ?? 0);
        $stock = (int) ($sparepart->stock ?? 0);
        $status = $stock <= $minStock ? 'KRITIS' : 'AMAN';
        $buyPrice = $sparepart->buy_price ?? $sparepart->price ?? 0;
        $sellPrice = $sparepart->sell_price ?? $sparepart->price ?? 0;

        return [
            $sparepart->code ?? '-',
            $sparepart->name,
            $sparepart->supplier?->name ?? '-',
            $stock,
            $minStock,
            $status,
            $buyPrice,
            $sellPrice,
        ];
    }
}