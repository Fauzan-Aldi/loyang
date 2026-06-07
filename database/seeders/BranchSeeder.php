<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create the Admin Pusat (Owner) account
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin Pusat',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'),
                'role' => 'pusat',
                'branch_id' => null
            ]
        );

        // 2. Create the 3 Branches
        $batamCenter = Branch::updateOrCreate(
            ['name' => 'Cabang Batam Center'],
            [
                'address' => 'Jl. Engku Putri, Batam Center, Batam',
                'phone' => '0812-3456-7891'
            ]
        );

        $nagoya = Branch::updateOrCreate(
            ['name' => 'Cabang Nagoya'],
            [
                'address' => 'Jl. Nagoya Hill, Nagoya, Batam',
                'phone' => '0812-3456-7892'
            ]
        );

        $batuAji = Branch::updateOrCreate(
            ['name' => 'Cabang Batu Aji'],
            [
                'address' => 'Jl. Letjend Suprapto, Batu Aji, Batam',
                'phone' => '0812-3456-7893'
            ]
        );

        // 3. Create Cashiers for each branch (linked to the central Admin)
        $cashiers = [
            [
                'name' => 'Kasir Batam Center',
                'email' => 'kasir.batamcenter@example.com',
                'password' => Hash::make('password'),
                'role' => 'kasir',
                'branch_id' => $batamCenter->id,
            ],
            [
                'name' => 'Kasir Nagoya',
                'email' => 'kasir.nagoya@example.com',
                'password' => Hash::make('password'),
                'role' => 'kasir',
                'branch_id' => $nagoya->id,
            ],
            [
                'name' => 'Kasir Batu Aji',
                'email' => 'kasir.batuaji@example.com',
                'password' => Hash::make('password'),
                'role' => 'kasir',
                'branch_id' => $batuAji->id,
            ],
        ];

        foreach ($cashiers as $c) {
            User::updateOrCreate(['email' => $c['email']], $c);
        }
    }
}
