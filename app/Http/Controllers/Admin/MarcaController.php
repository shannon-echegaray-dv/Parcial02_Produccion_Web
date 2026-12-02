<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Catalogo;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MarcaController extends Controller
{
    public function index(Catalogo $catalogo): View
    {
        return view('admin.brands', [
            'brands' => $catalogo->registros('marcas'),
        ]);
    }

    public function create(): View
    {
        return $this->form(null);
    }

    public function edit(Catalogo $catalogo, string $id): View
    {
        return $this->form($catalogo->buscar('marcas', $id));
    }

    public function store(): RedirectResponse
    {
        return back()->with('success', 'Alta de marca simulada.');
    }

    public function update(Catalogo $catalogo, string $id): RedirectResponse
    {
        $catalogo->buscar('marcas', $id);

        return back()->with('success', 'Edición de marca simulada.');
    }

    public function estado(Catalogo $catalogo, string $id): RedirectResponse
    {
        $marca = $catalogo->buscar('marcas', $id);
        $accion = $marca['active'] ? 'Inactivación' : 'Activación';

        return back()->with('success', $accion.' de marca simulada.');
    }

    private function form(?array $brand): View
    {
        return view('admin.brand-form', compact('brand'));
    }
}
