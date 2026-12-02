<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Marca;
use App\Support\Busqueda;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MarcaController extends Controller
{
    public function index(Request $request): View
    {
        $search = Busqueda::texto($request->query('buscar'));
        $status = $request->query('estado');
        $selectedStatus = in_array($status, ['activas', 'inactivas'], true) ? $status : '';

        $brands = Marca::query()
            ->when($search !== '', fn ($query) => $query->whereRaw(
                "LOWER(nombre) LIKE LOWER(?) ESCAPE '!'", [Busqueda::patron($search)],
            ))
            ->when($selectedStatus !== '', fn ($query) => $query->where('activo', $selectedStatus === 'activas'))
            ->orderBy('nombre')->orderBy('id')->paginate(10)->withQueryString();

        return view('admin.brands', compact('brands', 'search', 'selectedStatus'));
    }

    public function create(): View
    {
        return view('admin.brand-form', ['brand' => null]);
    }

    public function edit(string $id): View
    {
        return view('admin.brand-form', ['brand' => Marca::findOrFail($id)]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->guardar($request, new Marca);

        return to_route('admin.marcas.index')->with('success', 'Marca creada.');
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $this->guardar($request, Marca::findOrFail($id));

        return to_route('admin.marcas.index')->with('success', 'Marca actualizada.');
    }

    public function estado(Request $request, string $id): RedirectResponse
    {
        $marca = Marca::findOrFail($id);
        $datos = $request->validate(['estado' => ['required', 'boolean']]);
        $marca->update(['activo' => $datos['estado']]);

        return back()->with('success', $marca->activo ? 'Marca activada.' : 'Marca inactivada.');
    }

    private function guardar(Request $request, Marca $marca): void
    {
        $nombreUnico = Rule::unique(Marca::class, 'nombre');
        if ($marca->exists) {
            $nombreUnico->ignore($marca);
        }
        $datos = $request->validate(['nombre' => ['required', 'string', 'max:120', $nombreUnico]]);

        try {
            $marca->fill($datos)->save();
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['nombre' => 'Ya existe una marca con ese nombre.']);
        }
    }
}
