<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleUserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'email' => 'admin@bengkelku.test',
                'name' => 'Admin BengkelKu',
                'role' => 'admin',
            ],
            [
                'email' => 'mekanik@bengkelku.test',
                'name' => 'Mekanik Utama',
                'role' => 'mekanik',
            ],
            [
                'email' => 'customer@bengkelku.test',
                'name' => 'Customer Uji',
                'role' => 'customer',
            ],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password123'),
                    'role' => $data['role'],
                ]
            );
        }
    }
}