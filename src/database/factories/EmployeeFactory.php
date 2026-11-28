<?php

namespace Database\Factories;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * Datos de un empleado inventado.
     */
    public function definition(): array
    {
        // La clave no es autoincremental: la damos nosotros.
        // Empezamos en el mayor emp_id que ya hay en la tabla + 1 (y como mínimo en 1000),
        // así nunca se repite aunque ejecutes el seeder varias veces.
        static $siguienteId = null;
        $siguienteId ??= max(1000, (int) Employee::max('emp_id') + 1);

        return [
            'emp_id' => $siguienteId++,
            'emp_firstname' => fake()->firstName(),
            'emp_lastname' => fake()->lastName() . ' ' . fake()->lastName(),
            'emp_birth_date' => fake()->dateTimeBetween('-60 years', '-20 years'),
            'emp_hire_date' => fake()->dateTimeBetween('-15 years', 'now'),
            'salary' => fake()->randomFloat(2, 20000, 60000),
        ];
    }
}
