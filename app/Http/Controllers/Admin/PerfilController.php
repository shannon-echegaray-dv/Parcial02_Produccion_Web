<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\PanelDemo;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PerfilController extends Controller
{
    public function index(PanelDemo $panel): View
    {
        $sections = config('panel.secciones');
        $profiles = $panel->registros('perfiles')->map(fn (array $profile) => $profile + [
            'sectionNames' => collect($profile['sections'])->map(fn (string $key) => $sections[$key])->implode(', '),
        ]);

        return view('admin.profiles', compact('profiles'));
    }

    public function create(): View
    {
        return $this->form(null);
    }

    public function edit(PanelDemo $panel, string $id): View
    {
        return $this->form($panel->buscar('perfiles', $id));
    }

    public function store(): RedirectResponse
    {
        return back()->with('success', 'Alta de perfil simulada.');
    }

    public function update(PanelDemo $panel, string $id): RedirectResponse
    {
        $panel->buscar('perfiles', $id);

        return back()->with('success', 'Edición de perfil simulada.');
    }

    public function estado(PanelDemo $panel, string $id): RedirectResponse
    {
        $perfil = $panel->buscar('perfiles', $id);
        $accion = $perfil['active'] ? 'Inactivación' : 'Activación';

        return back()->with('success', $accion.' de perfil simulada.');
    }

    private function form(?array $formProfile): View
    {
        return view('admin.profile-form', [
            'formProfile' => $formProfile,
            'profileSections' => config('panel.secciones'),
        ]);
    }
}
