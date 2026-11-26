<?php

use Illuminate\Support\Facades\Route;

// Actividad 2: tres vistas Blade asociadas a sus rutas con Route::view()
Route::view('/', 'home')->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');
