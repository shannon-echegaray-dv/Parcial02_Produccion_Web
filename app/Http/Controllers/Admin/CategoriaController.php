<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Support\Catalogo;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CategoriaController extends Controller
{
    public function index(Request $request, Catalogo $catalogo): View
    {
        $categories = $catalogo->categoriasPrincipales();
        [$padre] = $catalogo->filtrosDeCategoria($categories, $request->query('padre'));
        $isViewingSubcategories = $padre !== null;
        $parentCategory = $padre?->nombre ?? '';
        $query = $padre
            ? $padre->hijas()->with('padre')->withCount('productos')
            : Categoria::principales()->withCount(['productos', 'productosDeHijas']);
        $categoryRows = $query->orderBy('nombre')->orderBy('id')->paginate(10)->withQueryString();

        return view('admin.categories', compact('categories', 'categoryRows', 'isViewingSubcategories', 'parentCategory'));
    }

    public function create(Request $request, Catalogo $catalogo): View
    {
        [$padre] = $catalogo->filtrosDeCategoria($catalogo->categoriasPrincipales(), $request->query('categoria_padre'));

        return $this->form(null, $padre);
    }

    public function edit(string $id): View
    {
        $categoria = Categoria::with('padre')->findOrFail($id);

        return $this->form($categoria, $categoria->padre);
    }

    public function store(Request $request): RedirectResponse
    {
        $categoria = $this->guardar($request);

        return to_route('admin.categorias.index', ['padre' => $categoria->padre?->nombre])
            ->with('success', 'Categoría creada.');
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $categoria = $this->guardar($request, $id);

        return to_route('admin.categorias.index', ['padre' => $categoria->padre?->nombre])
            ->with('success', 'Categoría actualizada.');
    }

    public function estado(Request $request, string $id): RedirectResponse
    {
        $categoria = Categoria::findOrFail($id);
        $datos = $request->validate(['estado' => ['required', 'boolean']]);
        $categoria->update(['activo' => $datos['estado']]);

        return back()->with('success', $categoria->activo ? 'Categoría activada.' : 'Categoría inactivada.');
    }

    private function guardar(Request $request, ?string $id = null): Categoria
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'categoria_padre_id' => ['nullable', 'integer', 'min:1'],
        ]);
        $padreId = $datos['categoria_padre_id'] ?? null;

        try {
            return DB::transaction(function () use ($datos, $id, $padreId): Categoria {
                $categoria = $id === null ? new Categoria : Categoria::lockForUpdate()->findOrFail($id);

                if ($padreId !== null) {
                    $padre = Categoria::principales()->lockForUpdate()->find($padreId);
                    if (! $padre || $categoria->is($padre)) {
                        throw ValidationException::withMessages(['categoria_padre_id' => 'Elegí otra categoría principal como padre.']);
                    }
                    if ($categoria->exists && $categoria->hijas()->exists()) {
                        throw ValidationException::withMessages(['categoria_padre_id' => 'Una categoría con subcategorías debe seguir siendo principal.']);
                    }
                }

                $duplicado = Categoria::where('nombre', $datos['nombre'])
                    ->where('categoria_padre_id', $padreId)
                    ->when($categoria->exists, fn ($query) => $query->whereKeyNot($categoria->id))
                    ->exists();
                if ($duplicado) {
                    throw ValidationException::withMessages(['nombre' => 'Ya existe una categoría con ese nombre dentro del mismo padre.']);
                }

                $categoria->fill(['nombre' => $datos['nombre'], 'categoria_padre_id' => $padreId])->save();

                return $categoria;
            }, 3);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['nombre' => 'Ya existe una categoría con ese nombre dentro del mismo padre.']);
        }
    }

    private function form(?Categoria $category, ?Categoria $padre): View
    {
        return view('admin.category-form', [
            'category' => $category,
            'parentCategory' => $padre?->nombre ?? '',
            'parentCategoryId' => $padre?->id,
            'hasChildren' => $category?->hijas()->exists() ?? false,
            'parentOptions' => Categoria::principales()
                ->when($category, fn ($query) => $query->whereKeyNot($category->id))
                ->orderBy('nombre')->get(),
        ]);
    }
}
