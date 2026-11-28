<?php

namespace Database\Factories;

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
        return [
            // La clave no es autoincremental: la generamos nosotros, única y
            // a partir de 1000 para no chocar con los empleados que ya existen.
            'emp_id' => fake()->unique()->numberBetween(1000, 9999),
            'emp_firstname' => fake()->firstName(),
            'emp_lastname' => fake()->lastName() . ' ' . fake()->lastName(),
            'emp_birth_date' => fake()->dateTimeBetween('-60 years', '-20 years'),
            'emp_hire_date' => fake()->dateTimeBetween('-15 years', 'now'),
            'salary' => fake()->randomFloat(2, 20000, 60000),
        ];
    }
}
