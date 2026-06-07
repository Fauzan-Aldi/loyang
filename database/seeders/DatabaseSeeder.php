<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        $this->call([
            // SupplierSeeder::class,
            CategorySeeder::class,
            UnitTypeSeeder::class,
            BranchSeeder::class,
            ProductSeeder::class,
            CustomerSeeder::class,
            // EmployeeSeeder::class,
            // SalarySeeder::class,
            // ExpenseSeeder::class,
            // PurchaseSeeder::class,
            // OrderSeeder::class,
            // TransferSeeder::class,
        ]);
    }
}
