<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Salary;
use App\Enums\Salary\SalaryFieldsEnum;
use Illuminate\Database\Seeder;

class SalarySeeder extends Seeder
{
    public function run(): void
    {
        $employees = Employee::all();
        if ($employees->isEmpty()) {
            return;
        }

        // Salaries for April and May 2026
        $months = ['2026-04-25', '2026-05-25'];

        foreach ($employees as $employee) {
            foreach ($months as $monthDate) {
                Salary::create([
                    SalaryFieldsEnum::EMPLOYEE_ID->value => $employee->id,
                    SalaryFieldsEnum::AMOUNT->value => $employee->salary,
                    SalaryFieldsEnum::SALARY_DATE->value => $monthDate,
                ]);
            }
        }
    }
}
