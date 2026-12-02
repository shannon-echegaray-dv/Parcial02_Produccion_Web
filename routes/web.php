<?php

use App\Http\Controllers\AccesoController;
use App\Http\Controllers\Admin\CategoriaController;
use App\Http\Controllers\Admin\ComentarioController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MarcaController;
use App\Http\Controllers\Admin\PerfilController;
use App\Http\Controllers\Admin\ProductoController as AdminProductoController;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');
Route::get('/media/productos/{producto}', [ProductoController::class, 'imagen'])->whereNumber('producto')->name('productos.imagen');
Route::get('/productos/{id}', [ProductoController::class, 'show'])->whereNumber('id')->name('productos.show');
Route::post('/productos/{id}/comentarios', [ProductoController::class, 'comentar'])->whereNumber('id')->middleware('throttle:5,1')->name('productos.comentarios.store');

Route::get('/contacto', [ContactoController::class, 'index'])->name('contacto');
Route::post('/contacto', [ContactoController::class, 'store'])->name('contacto.store');
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AccesoController::class, 'index'])->name('login');
    Route::post('/login', [AccesoController::class, 'ingresar'])->name('login.store');
    Route::get('/registro', [AccesoController::class, 'create'])->name('registro');
    Route::post('/registro', [AccesoController::class, 'store'])->name('registro.store');
});
Route::post('/salir', [AccesoController::class, 'salir'])->middleware('auth')->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'can:administrar'])->group(function (): void {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    $resources = [
        'productos' => AdminProductoController::class,
        'categorias' => CategoriaController::class,
        'marcas' => MarcaController::class,
        'usuarios' => UsuarioController::class,
        'perfiles' => PerfilController::class,
    ];

    Route::pattern('id', '[0-9]+');
    foreach ($resources as $section => $controller) {
        Route::put($section.'/{id}/estado', [$controller, 'estado'])->name($section.'.estado');
        Route::resource($section, $controller)
            ->parameters([$section => 'id'])
            ->only(['index', 'create', 'store', 'edit', 'update']);
    }

    Route::get('/comentarios', [ComentarioController::class, 'index'])->name('comentarios.index');
    Route::put('/comentarios/{id}/estado', [ComentarioController::class, 'estado'])->name('comentarios.estado');
});
