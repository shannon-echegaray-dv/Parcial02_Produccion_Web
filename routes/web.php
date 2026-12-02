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

    // Cada sección exige que el perfil del usuario la incluya (clave de config/panel.php).
    $secciones = [
        'products' => ['productos', AdminProductoController::class],
        'categories' => ['categorias', CategoriaController::class],
        'brands' => ['marcas', MarcaController::class],
        'users' => ['usuarios', UsuarioController::class],
        'profiles' => ['perfiles', PerfilController::class],
    ];

    Route::pattern('id', '[0-9]+');
    foreach ($secciones as $clave => [$ruta, $controller]) {
        Route::middleware("can:seccion,'{$clave}'")->group(function () use ($ruta, $controller): void {
            Route::put($ruta.'/{id}/estado', [$controller, 'estado'])->name($ruta.'.estado');
            Route::resource($ruta, $controller)
                ->parameters([$ruta => 'id'])
                ->only(['index', 'create', 'store', 'edit', 'update']);
        });
    }

    Route::middleware("can:seccion,'comments'")->group(function (): void {
        Route::get('/comentarios', [ComentarioController::class, 'index'])->name('comentarios.index');
        Route::put('/comentarios/{id}/estado', [ComentarioController::class, 'estado'])->name('comentarios.estado');
    });
});
