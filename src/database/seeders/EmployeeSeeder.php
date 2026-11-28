<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Crea 100 empleados aleatorios con la factory.
     */
    public function run(): void
    {
        Employee::factory()->count(100)->create();
    }
}
