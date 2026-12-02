<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContactoController extends Controller
{
    private const AREAS = ['Atención al cliente', 'Administración', 'Compras', 'Recursos humanos', 'Ventas', 'Otro'];

    public function index(): View
    {
        return view('public.contact', ['contactAreas' => self::AREAS]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'telefono' => ['required', 'string', 'max:30'],
            'area' => ['required', Rule::in(self::AREAS)],
            'comentario' => ['required', 'string', 'max:2000'],
        ]);

        return back()->with('success', 'Envío de consulta simulado.');
    }
}
