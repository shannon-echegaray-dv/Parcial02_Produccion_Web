<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Perfil;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PerfilController extends Controller
{
    public function index(): View
    {
        return view('admin.profiles', [
            'profiles' => Perfil::withCount('usuarios')->orderBy('nombre')->orderBy('id')->paginate(10)->withQueryString(),
            'sections' => Perfil::seccionesDisponibles(),
        ]);
    }

    public function create(): View
    {
        return $this->form(null);
    }

    public function edit(string $id): View
    {
        return $this->form(Perfil::findOrFail($id));
    }

    public function store(Request $request): RedirectResponse
    {
        Perfil::create($this->validar($request));

        return to_route('admin.perfiles.index')->with('success', 'Perfil creado.');
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $perfil = Perfil::findOrFail($id);
        $datos = $this->validar($request, $perfil);

        if ($this->esPerfilPropio($request, $perfil) && ! in_array('profiles', $datos['secciones'], true)) {
            throw ValidationException::withMessages(['secciones' => 'Tu perfil debe conservar el acceso a Perfiles.']);
        }

        $perfil->update($datos);

        return to_route('admin.perfiles.index')->with('success', 'Perfil actualizado.');
    }

    public function estado(Request $request, string $id): RedirectResponse
    {
        $perfil = Perfil::findOrFail($id);
        $datos = $request->validate(['estado' => ['required', 'boolean']]);

        if (! $datos['estado'] && $this->esPerfilPropio($request, $perfil)) {
            throw ValidationException::withMessages(['estado' => 'No podés inactivar tu propio perfil.']);
        }

        $perfil->update(['activo' => $datos['estado']]);

        return back()->with('success', $perfil->activo ? 'Perfil activado.' : 'Perfil inactivado.');
    }

    private function validar(Request $request, ?Perfil $perfil = null): array
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:120', Rule::unique(Perfil::class, 'nombre')->ignore($perfil?->id)],
            'secciones' => ['nullable', 'array'],
            'secciones.*' => ['string', Rule::in(array_keys(Perfil::seccionesDisponibles()))],
        ]);
        $datos['secciones'] = array_values(array_unique($datos['secciones'] ?? []));

        return $datos;
    }

    private function esPerfilPropio(Request $request, Perfil $perfil): bool
    {
        return $request->user()->perfil_id === $perfil->id;
    }

    private function form(?Perfil $profile): View
    {
        return view('admin.profile-form', ['profile' => $profile, 'sections' => Perfil::seccionesDisponibles()]);
    }
}
