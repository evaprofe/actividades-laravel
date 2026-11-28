<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // Campos que se pueden rellenar de golpe con create() y update()
    protected $fillable = ['name', 'description', 'price', 'stock'];
}
