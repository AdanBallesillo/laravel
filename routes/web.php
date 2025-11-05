<?php

use Illuminate\Support\Facades\Route;

 //Ruta Principal
Route::get('/', function () {
    return view('Index.index');
} )->name('inicio');
// Ruta para contacto
Route::get('/contacto', function () {
    return view('Contacto.contacto');
} )->name('contacto');
//Ruta para personajes
Route::get('/personaejs', function () {
    return view('Personajes.personajes');
} )->name('personajes');
