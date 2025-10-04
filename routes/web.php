<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/saludos', function () {
    return 'Hello World';})->name('saludos');

    Route::get('/despedida', function () {
    return 'Good bay';
});
Route::get('/bienvenidos', function () {
    return "Buenas tardes";})->name('bienvenidos');
    //deja esto cuando lo usas te quedas calvo