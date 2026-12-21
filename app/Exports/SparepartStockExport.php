<?php

namespace App\Exports;

use App\Models\Sparepart;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SparepartStockExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection(): Collection
    {
        return Sparepart::with('supplier')
            ->orderBy('name')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Kode',
            'Nama Sparepart',
            'Supplier',
            'Stok',
            'Batas Kritis',
            'Harga Beli',
            'Harga Jual',
            'Status Stok',
        ];
    }

    /**
     * @param  Sparepart  $sparepart
     */
    public function map($sparepart): array
    {
        $buyPrice = $sparepart->buy_price ?? $sparepart->price ?? 0;
        $sellPrice = $sparepart->sell_price ?? $sparepart->price ?? 0;

        return [
            $sparepart->code,
            $sparepart->name,
            $sparepart->supplier?->name ?? '-',
            (int) $sparepart->stock,
            (int) $sparepart->min_stock,
            (float) $buyPrice,
            (float) $sellPrice,
            $sparepart->is_critical_stock ? 'Kritis' : 'Aman',
        ];
    }
}