<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Catalogo;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    public function index(Catalogo $catalogo): View
    {
        return view('admin.users', [
            'users' => $catalogo->registros('usuarios'),
        ]);
    }

    public function create(Catalogo $catalogo): View
    {
        return $this->form($catalogo, null);
    }

    public function edit(Catalogo $catalogo, string $id): View
    {
        return $this->form($catalogo, $catalogo->buscar('usuarios', $id));
    }

    public function store(): RedirectResponse
    {
        return back()->with('success', 'Alta de usuario simulada.');
    }

    public function update(Catalogo $catalogo, string $id): RedirectResponse
    {
        $catalogo->buscar('usuarios', $id);

        return back()->with('success', 'Edición de usuario simulada.');
    }

    public function estado(Catalogo $catalogo, string $id): RedirectResponse
    {
        $usuario = $catalogo->buscar('usuarios', $id);
        $accion = $usuario['active'] ? 'Inactivación' : 'Activación';

        return back()->with('success', $accion.' de usuario simulada.');
    }

    private function form(Catalogo $catalogo, ?array $formUser): View
    {
        return view('admin.user-form', [
            'formUser' => $formUser,
            'profileOptions' => $catalogo->registros('perfiles')->pluck('name'),
        ]);
    }
}
