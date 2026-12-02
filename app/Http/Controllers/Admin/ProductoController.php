<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Producto;
use App\Support\Catalogo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class ProductoController extends Controller
{
    public function index(Request $request, Catalogo $catalogo): View
    {
        $categories = $catalogo->categoriasPrincipales();
        [$categoria, $subcategoria] = $catalogo->filtrosDeCategoria(
            $categories, $request->query('categoria'), $request->query('subcategoria'),
        );

        return view('admin.products', [
            'categories' => $categories,
            'subcategories' => Categoria::whereNotNull('categoria_padre_id')->with('padre')->orderBy('nombre')->get(),
            'filteredProducts' => Producto::with(['categoria.padre', 'marca'])
                ->enCategoria($categoria, $subcategoria)->orderBy('id')->paginate(10)->withQueryString(),
            'selectedCategory' => $categoria?->nombre ?? '',
            'selectedSubcategory' => $subcategoria?->nombre ?? '',
        ]);
    }

    public function create(): View
    {
        return $this->form(null);
    }

    public function edit(string $id): View
    {
        return $this->form(Producto::with('categoria')->findOrFail($id));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->guardar($request);

        return to_route('admin.productos.index')->with('success', 'Producto creado.');
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        Producto::findOrFail($id);
        $this->guardar($request, $id);

        return to_route('admin.productos.index')->with('success', 'Producto actualizado.');
    }

    public function estado(Request $request, string $id): RedirectResponse
    {
        $producto = Producto::findOrFail($id);
        $datos = $request->validate(['estado' => ['required', 'boolean']]);
        $producto->update(['activo' => $datos['estado']]);

        return back()->with('success', $producto->activo ? 'Producto activado.' : 'Producto inactivado.');
    }

    private function guardar(Request $request, ?string $id = null): void
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:180'],
            'descripcion' => ['required', 'string', 'max:5000'],
            'modelo' => ['required', 'string', 'max:180'],
            'precio' => ['required', 'numeric', 'decimal:0,2', 'between:0.01,9999999999.99'],
            'categoria_id' => ['required', 'integer', Rule::exists(Categoria::class, 'id')->whereNull('categoria_padre_id')],
            'subcategoria_id' => ['nullable', 'integer', Rule::exists(Categoria::class, 'id')->where('categoria_padre_id', $request->integer('categoria_id'))],
            'marca_id' => ['required', 'integer', Rule::exists(Marca::class, 'id')],
            'destacado' => ['sometimes', 'boolean'],
            'imagen' => [$id === null ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $datos['categoria_id'] = $datos['subcategoria_id'] ?? $datos['categoria_id'];
        $datos['destacado'] = $request->boolean('destacado');
        unset($datos['subcategoria_id'], $datos['imagen']);
        $disk = Storage::disk('public');
        $nuevaImagen = null;
        if ($archivo = $request->file('imagen')) {
            $nuevaImagen = $archivo->store('productos', 'public');
            if ($nuevaImagen === false) {
                throw ValidationException::withMessages(['imagen' => 'No se pudo guardar la imagen. Volvé a seleccionarla e intentá de nuevo.']);
            }
            $datos['imagen'] = $nuevaImagen;
        }

        try {
            $imagenAnterior = DB::transaction(function () use ($datos, $id, $nuevaImagen): ?string {
                $producto = $id === null ? new Producto : Producto::lockForUpdate()->findOrFail($id);
                $anterior = $nuevaImagen && $producto->exists && $producto->imagenSubida() ? $producto->imagen : null;
                $producto->fill($datos)->save();

                return $anterior;
            }, 3);
        } catch (Throwable $error) {
            if ($nuevaImagen) {
                $disk->delete($nuevaImagen);
            }

            throw $error;
        }

        if ($imagenAnterior) {
            $disk->delete($imagenAnterior);
        }
    }

    private function form(?Producto $formProduct): View
    {
        $categoria = $formProduct?->categoria;

        return view('admin.product-form', [
            'formProduct' => $formProduct,
            'categoryId' => $categoria?->categoria_padre_id ?? $categoria?->id,
            'subcategoryId' => $categoria?->categoria_padre_id !== null ? $categoria->id : null,
            'categories' => Categoria::principales()->orderBy('nombre')->get(),
            'subcategories' => Categoria::whereNotNull('categoria_padre_id')->orderBy('nombre')->get(),
            'brands' => Marca::orderBy('nombre')->get(),
        ]);
    }
}
