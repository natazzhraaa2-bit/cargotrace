<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin account
        User::create([
            'name'      => 'Admin CargoTrace',
            'email'     => 'admin@cargotrace.test',
            'password'  => Hash::make('password123'),
            'role'      => 'admin',
            'phone'     => '+62-21-5551001',
            'company'   => 'CargoTrace Inc.',
            'is_active' => true,
        ]);

        // Operator account
        User::create([
            'name'      => 'Operator Logistics',
            'email'     => 'operator@cargotrace.test',
            'password'  => Hash::make('password123'),
            'role'      => 'operator',
            'phone'     => '+62-21-5551002',
            'company'   => 'CargoTrace Inc.',
            'is_active' => true,
        ]);

        // Customer account
        User::create([
            'name'      => 'PT Maju Jaya Ekspor',
            'email'     => 'customer@cargotrace.test',
            'password'  => Hash::make('password123'),
            'role'      => 'customer',
            'phone'     => '+62-21-5551003',
            'company'   => 'PT Maju Jaya Ekspor',
            'is_active' => true,
        ]);

        // Additional customers
        $customers = [
            ['name' => 'CV Sumber Rezeki', 'email' => 'sumberrezeki@example.com', 'company' => 'CV Sumber Rezeki'],
            ['name' => 'PT Global Trading', 'email' => 'globaltrading@example.com', 'company' => 'PT Global Trading'],
        ];

        foreach ($customers as $c) {
            User::create(array_merge($c, [
                'password'  => Hash::make('password123'),
                'role'      => 'customer',
                'is_active' => true,
            ]));
        }
    }
}
