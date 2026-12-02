<?php

use App\Http\Controllers\AccesoController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');
Route::get('/productos/{id}', [ProductoController::class, 'show'])->whereNumber('id')->name('productos.show');
Route::post('/productos/{id}/comentarios', [ProductoController::class, 'comentar'])->whereNumber('id')->name('productos.comentarios.store');

Route::get('/contacto', [ContactoController::class, 'index'])->name('contacto');
Route::post('/contacto', [ContactoController::class, 'store'])->name('contacto.store');
Route::get('/login', [AccesoController::class, 'index'])->name('login');
Route::post('/login', [AccesoController::class, 'ingresar'])->name('login.store');
Route::get('/registro', [AccesoController::class, 'create'])->name('registro');
Route::post('/registro', [AccesoController::class, 'store'])->name('registro.store');
