<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            [
                'name' => 'PT Mitra Suku Cadang Nusantara',
                'phone' => '0812-3456-7890',
                'email' => 'sales@mitrasukucadang.example.com',
                'address' => 'Jl. Gatot Subroto No. 45, Medan',
            ],
            [
                'name' => 'CV Sumber Oli Sejahtera',
                'phone' => '0813-9876-5432',
                'email' => 'order@sumberoli.example.com',
                'address' => 'Jl. Yos Sudarso Km. 7, Medan',
            ],
            [
                'name' => 'Toko Part Motor Jaya',
                'phone' => '0852-1122-3344',
                'email' => 'admin@partmotorjaya.example.com',
                'address' => 'Jl. SM Raja No. 120, Medan',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::updateOrCreate(
                ['email' => $supplier['email']],
                $supplier
            );
        }
    }
}
