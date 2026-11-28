<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    // Actividad 9: permite usar Employee::factory()
    use HasFactory;

    // Nombre de la tabla (coincide con la convención, pero lo dejamos explícito)
    protected $table = 'employees';

    // La clave primaria no se llama "id"
    protected $primaryKey = 'emp_id';

    // ...y no es autoincremental: el id lo damos nosotros
    public $incrementing = false;

    // Tipo de la clave primaria
    protected $keyType = 'int';

    // Campos que se pueden rellenar de golpe con create() o fill()
    protected $fillable = [
        'emp_id',
        'emp_firstname',
        'emp_lastname',
        'emp_birth_date',
        'emp_hire_date',
        'salary',
    ];

    // Las fechas se convierten en objetos Carbon: así podemos usar ->age y ->format()
    protected $casts = [
        'emp_birth_date' => 'date',
        'emp_hire_date' => 'date',
        'salary' => 'float',
    ];
}
