<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Expense;
use App\Enums\Expense\ExpenseFieldsEnum;
use Illuminate\Database\Seeder;

class ExpenseSeeder extends Seeder
{
    public function run(): void
    {
        $branches = Branch::all();
        if ($branches->isEmpty()) {
            return;
        }

        $expenseTemplates = [
            [
                'name' => 'Sewa Ruko Bulanan',
                'description' => 'Pembayaran sewa ruko operasional cabang',
                'amount' => 5000000,
            ],
            [
                'name' => 'Biaya Listrik & Air',
                'description' => 'Pembayaran tagihan listrik PLN dan air PDAM',
                'amount' => 850000,
            ],
            [
                'name' => 'Pembelian Box & Kemasan',
                'description' => 'Pembelian box loyang dan plastik packing toko',
                'amount' => 600000,
            ]
        ];

        // Seed for April and May 2026
        $dates = ['2026-04-10', '2026-05-10'];

        foreach ($branches as $branch) {
            foreach ($dates as $date) {
                foreach ($expenseTemplates as $template) {
                    Expense::create([
                        ExpenseFieldsEnum::NAME->value => $template['name'],
                        ExpenseFieldsEnum::DESCRIPTION->value => $template['description'] . ' - ' . $branch->name,
                        ExpenseFieldsEnum::AMOUNT->value => $template['amount'] + rand(-50000, 50000), // add small variation
                        ExpenseFieldsEnum::EXPENSE_DATE->value => $date,
                        ExpenseFieldsEnum::BRANCH_ID->value => $branch->id,
                    ]);
                }
            }
        }
    }
}
