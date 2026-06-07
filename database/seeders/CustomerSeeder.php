<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Enums\Customer\CustomerFieldsEnum;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            [
                CustomerFieldsEnum::NAME->value => 'Pelanggan Umum',
                CustomerFieldsEnum::EMAIL->value => 'pelanggan.umum@example.com',
                CustomerFieldsEnum::PHONE->value => '081234567890',
                CustomerFieldsEnum::ADDRESS->value => 'Batam',
                CustomerFieldsEnum::PHOTO->value => null,
            ],
        ];

        foreach ($customers as $c) {
            Customer::create($c);
        }
    }
}
