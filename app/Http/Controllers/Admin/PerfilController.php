<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Catalogo;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PerfilController extends Controller
{
    public function index(Catalogo $catalogo): View
    {
        $sections = config('catalogo.secciones');
        $profiles = $catalogo->registros('perfiles')->map(fn (array $profile) => $profile + [
            'sectionNames' => collect($profile['sections'])->map(fn (string $key) => $sections[$key])->implode(', '),
        ]);

        return view('admin.profiles', compact('profiles'));
    }

    public function create(): View
    {
        return $this->form(null);
    }

    public function edit(Catalogo $catalogo, string $id): View
    {
        return $this->form($catalogo->buscar('perfiles', $id));
    }

    public function store(): RedirectResponse
    {
        return back()->with('success', 'Alta de perfil simulada.');
    }

    public function update(Catalogo $catalogo, string $id): RedirectResponse
    {
        $catalogo->buscar('perfiles', $id);

        return back()->with('success', 'Edición de perfil simulada.');
    }

    public function estado(Catalogo $catalogo, string $id): RedirectResponse
    {
        $perfil = $catalogo->buscar('perfiles', $id);
        $accion = $perfil['active'] ? 'Inactivación' : 'Activación';

        return back()->with('success', $accion.' de perfil simulada.');
    }

    private function form(?array $formProfile): View
    {
        return view('admin.profile-form', [
            'formProfile' => $formProfile,
            'profileSections' => config('catalogo.secciones'),
        ]);
    }
}
