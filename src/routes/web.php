<?php

use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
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

// Actividades 6 y 11: CRUD de productos.
// Solo el administrador crea, edita y borra. El grupo va ANTES que show:
// si no, /product/create encajaría con /product/{product} y daría 404.
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('product', ProductController::class)->except(['index', 'show']);
});

// Cualquiera puede ver el listado y el detalle
Route::resource('product', ProductController::class)->only(['index', 'show']);

// Actividad 11: rutas que añade Breeze (panel y perfil del usuario)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
