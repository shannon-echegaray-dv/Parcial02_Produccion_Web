<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * ABM de perfiles con datos de ejemplo (config/panel.php): no persiste nada
 * y responde con un aviso simulado, como pide la Entrega 2.
 */
class PerfilController extends Controller
{
    public function index(): View
    {
        return view('admin.profiles', [
            'profiles' => $this->perfiles(),
            'sections' => $this->secciones(),
        ]);
    }

    public function create(): View
    {
        return $this->form(null);
    }

    public function edit(string $id): View
    {
        return $this->form($this->buscar($id));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->validar($request);

        return to_route('admin.perfiles.index')->with('success', 'Perfil creado (simulado).');
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $this->buscar($id);
        $this->validar($request);

        return to_route('admin.perfiles.index')->with('success', 'Perfil actualizado (simulado).');
    }

    public function estado(Request $request, string $id): RedirectResponse
    {
        $this->buscar($id);
        $datos = $request->validate(['estado' => ['required', 'boolean']]);

        return back()->with('success', ($datos['estado'] ? 'Perfil activado' : 'Perfil inactivado').' (simulado).');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'secciones' => ['nullable', 'array'],
            'secciones.*' => ['string', Rule::in($this->secciones()->keys()->all())],
        ]);
    }

    private function form(?object $profile): View
    {
        return view('admin.profile-form', ['profile' => $profile, 'sections' => $this->secciones()]);
    }

    /** Secciones del panel que se pueden asignar (el inicio es de acceso libre). */
    private function secciones(): Collection
    {
        return collect(config('panel.secciones'))->except('home');
    }

    private function perfiles(): Collection
    {
        return collect(config('panel.perfiles'))->map(fn (array $perfil, int $id) => (object) ($perfil + ['id' => $id]));
    }

    private function buscar(string $id): object
    {
        return $this->perfiles()->get((int) $id) ?? abort(404);
    }
}
