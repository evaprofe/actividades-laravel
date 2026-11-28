<?php

use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ProductController;
use App\Models\Employee;
use Illuminate\Support\Facades\Route;

// Actividad 3: mini sitio de Tokio con layout, partials y componentes
Route::view('/', 'landing.index')->name('home');
Route::view('/services', 'landing.services')->name('services');
Route::view('/contact', 'landing.contact')->name('contact');

// Actividad 4: ruta temporal para comprobar que el modelo Employee inserta datos.
// firstOrCreate evita el error de clave duplicada si visitas la URL más de una vez.
Route::get('/crear-empleado', function () {
    $employee = Employee::firstOrCreate(
        ['emp_id' => 101],
        [
            'emp_firstname' => 'Yuki',
            'emp_lastname' => 'Tanaka',
            'emp_birth_date' => '1992-04-15',
            'emp_hire_date' => '2024-09-01',
            'salary' => 31500.50,
        ]
    );

    return 'Empleado guardado: ' . $employee->emp_firstname . ' ' . $employee->emp_lastname;
});

// Actividad 5: listados de empleados con un controlador
Route::get('/employees/by-id', [EmployeeController::class, 'byId'])->name('employees.byId');
Route::get('/employees/by-lastname', [EmployeeController::class, 'byLastName'])->name('employees.byLastName');
Route::get('/employees/filter-letter', [EmployeeController::class, 'lastNameStartsWith'])->name('employees.starts');
Route::get('/employees/filter-year', [EmployeeController::class, 'bornIn'])->name('employees.born');

// Actividad 6: CRUD de productos (7 rutas: index, create, store, show, edit, update, destroy)
Route::resource('product', ProductController::class);
