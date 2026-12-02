<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\PanelDemo;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    public function index(PanelDemo $panel): View
    {
        return view('admin.users', [
            'users' => $panel->registros('usuarios'),
        ]);
    }

    public function create(PanelDemo $panel): View
    {
        return $this->form($panel, null);
    }

    public function edit(PanelDemo $panel, string $id): View
    {
        return $this->form($panel, $panel->buscar('usuarios', $id));
    }

    public function store(): RedirectResponse
    {
        return back()->with('success', 'Alta de usuario simulada.');
    }

    public function update(PanelDemo $panel, string $id): RedirectResponse
    {
        $panel->buscar('usuarios', $id);

        return back()->with('success', 'Edición de usuario simulada.');
    }

    public function estado(PanelDemo $panel, string $id): RedirectResponse
    {
        $usuario = $panel->buscar('usuarios', $id);
        $accion = $usuario['active'] ? 'Inactivación' : 'Activación';

        return back()->with('success', $accion.' de usuario simulada.');
    }

    private function form(PanelDemo $panel, ?array $formUser): View
    {
        return view('admin.user-form', [
            'formUser' => $formUser,
            'profileOptions' => $panel->registros('perfiles')->pluck('name'),
        ]);
    }
}
