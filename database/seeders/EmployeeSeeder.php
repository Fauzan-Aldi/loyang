<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Employee;
use App\Enums\Employee\EmployeeFieldsEnum;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $branches = Branch::all();
        if ($branches->isEmpty()) {
            return;
        }

        $employeeTemplates = [
            [
                'name' => 'Andi Saputra',
                'designation' => 'Kasir',
                'salary' => 3500000,
            ],
            [
                'name' => 'Rudi Hermawan',
                'designation' => 'Staff Toko',
                'salary' => 3200000,
            ]
        ];

        foreach ($branches as $branch) {
            foreach ($employeeTemplates as $index => $template) {
                $branchPrefix = explode(' ', $branch->name);
                $branchCity = end($branchPrefix);
                
                $name = $template['name'] . ' ' . $branchCity;
                $email = strtolower(str_replace(' ', '.', $template['name'])) . '.' . strtolower($branchCity) . '@example.com';
                
                Employee::create([
                    EmployeeFieldsEnum::NAME->value => $name,
                    EmployeeFieldsEnum::EMAIL->value => $email,
                    EmployeeFieldsEnum::PHONE->value => '0812' . rand(10000000, 99999999),
                    EmployeeFieldsEnum::DESIGNATION->value => $template['designation'],
                    EmployeeFieldsEnum::ADDRESS->value => 'Jl. Merdeka No. ' . rand(1, 100) . ', ' . $branchCity,
                    EmployeeFieldsEnum::SALARY->value => $template['salary'],
                    EmployeeFieldsEnum::PHOTO->value => null,
                    EmployeeFieldsEnum::NID->value => '2172' . rand(100000000000, 999999999999),
                    EmployeeFieldsEnum::JOINING_DATE->value => '2025-01-15',
                    EmployeeFieldsEnum::BRANCH_ID->value => $branch->id,
                ]);
            }
        }
    }
}
