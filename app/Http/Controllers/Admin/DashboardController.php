<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Comentario;
use App\Models\Marca;
use App\Models\Perfil;
use App\Models\Producto;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $pendientes = Comentario::where('aprobado', false)->count();
        $cuenta = fn (int $total, string $singular, string $plural) => $total.' '.($total === 1 ? $singular : $plural);

        return view('admin.home', [
            'pendientes' => $pendientes,
            'resumen' => [
                'products' => $cuenta(Producto::where('activo', true)->count(), 'producto activo', 'productos activos'),
                'categories' => $cuenta(Categoria::principales()->count(), 'categoría principal', 'categorías principales'),
                'brands' => $cuenta(Marca::where('activo', true)->count(), 'marca activa', 'marcas activas'),
                'comments' => $cuenta($pendientes, 'pendiente', 'pendientes'),
                'users' => $cuenta(User::where('activo', true)->count(), 'usuario activo', 'usuarios activos'),
                'profiles' => $cuenta(Perfil::where('activo', true)->count(), 'perfil activo', 'perfiles activos'),
            ],
        ]);
    }
}
