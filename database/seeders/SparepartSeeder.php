<?php

namespace Database\Seeders;

use App\Models\Sparepart;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SparepartSeeder extends Seeder
{
    public function run(): void
    {
        $oliSupplier = Supplier::where('email', 'order@sumberoli.example.com')->first();
        $partSupplier = Supplier::where('email', 'sales@mitrasukucadang.example.com')->first();
        $motorSupplier = Supplier::where('email', 'admin@partmotorjaya.example.com')->first();

        $spareparts = [
            [
                'code' => 'SPR-OLI-10W40',
                'name' => 'Oli Mesin Sintetik 10W-40 (1L)',
                'supplier_id' => $oliSupplier?->id,
                'stock' => 24,
                'min_stock' => 10,
                'price' => 85000,
            ],
            [
                'code' => 'SPR-REM-DPN',
                'name' => 'Kampas Rem Depan',
                'supplier_id' => $partSupplier?->id,
                'stock' => 4,
                'min_stock' => 6,
                'price' => 120000,
            ],
            [
                'code' => 'SPR-BUSI-IR',
                'name' => 'Busi Iridium',
                'supplier_id' => $motorSupplier?->id,
                'stock' => 15,
                'min_stock' => 8,
                'price' => 65000,
            ],
            [
                'code' => 'SPR-FLTR-UDR',
                'name' => 'Filter Udara',
                'supplier_id' => $partSupplier?->id,
                'stock' => 2,
                'min_stock' => 5,
                'price' => 55000,
            ],
        ];

        foreach ($spareparts as $sparepart) {
            Sparepart::updateOrCreate(
                ['code' => $sparepart['code']],
                $sparepart
            );
        }
    }
}
