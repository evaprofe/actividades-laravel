<?php

namespace App\Http\Controllers;

use App\Models\Employee;

class EmployeeController extends Controller
{
    /**
     * Todos los empleados ordenados por emp_id ascendente.
     */
    public function byId()
    {
        $employees = Employee::orderBy('emp_id')->get();

        return view('employees.index', [
            'titulo' => 'Empleados ordenados por ID',
            'employees' => $employees,
        ]);
    }

    /**
     * Todos los empleados ordenados por apellidos y, si coinciden, por nombre.
     */
    public function byLastName()
    {
        $employees = Employee::orderBy('emp_lastname')
            ->orderBy('emp_firstname')
            ->get();

        return view('employees.index', [
            'titulo' => 'Empleados ordenados por apellidos y nombre',
            'employees' => $employees,
        ]);
    }

    /**
     * Empleados cuyo apellido empieza por "A" (valor fijo en este tema).
     */
    public function lastNameStartsWith()
    {
        $employees = Employee::where('emp_lastname', 'like', 'A%')
            ->orderBy('emp_lastname')
            ->orderBy('emp_firstname')
            ->get();

        return view('employees.index', [
            'titulo' => 'Empleados cuyo apellido empieza por A',
            'employees' => $employees,
        ]);
    }

    /**
     * Empleados nacidos en 1990 (valor fijo en este tema).
     */
    public function bornIn()
    {
        $employees = Employee::whereYear('emp_birth_date', 1990)
            ->orderBy('emp_lastname')
            ->orderBy('emp_firstname')
            ->get();

        return view('employees.index', [
            'titulo' => 'Empleados nacidos en 1990',
            'employees' => $employees,
        ]);
    }
}
