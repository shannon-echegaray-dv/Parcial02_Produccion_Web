<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use App\Models\Producto;
use App\Models\User;
use App\Support\Busqueda;
use App\Support\Catalogo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProductoController extends Controller
{
    public function index(Request $request, Catalogo $catalogo): View
    {
        $categories = $catalogo->categoriasPrincipales(soloVisibles: true);
        [$categoria, $subcategoria] = $catalogo->filtrosDeCategoria(
            $categories, $request->query('categoria'), $request->query('subcategoria'),
        );
        $selectedCategory = $categoria?->nombre ?? '';
        $selectedSubcategory = $subcategoria?->nombre ?? '';

        $brands = Marca::where('activo', true)->orderBy('nombre')->get();
        $brand = $request->query('marca');
        $marca = is_string($brand) ? $brands->firstWhere('nombre', $brand) : null;
        $selectedBrand = $marca?->nombre ?? '';

        $sortOptions = [
            'destacados' => 'Destacados',
            'ranking' => 'Ranqueados de mayor a menor',
            'nombre-asc' => 'A-Z',
            'nombre-desc' => 'Z-A',
        ];
        $sort = $request->query('orden');
        $selectedSort = is_string($sort) && isset($sortOptions[$sort]) ? $sort : 'destacados';

        $selectedSearch = Busqueda::texto($request->query('buscar'));
        $searchPattern = Busqueda::patron($selectedSearch);
        $activeFilters = array_filter([
            'buscar' => $selectedSearch,
            'categoria' => $selectedCategory,
            'subcategoria' => $selectedSubcategory,
            'marca' => $selectedBrand,
        ], fn (string $value) => $value !== '');
        $filterQuery = $selectedSort === 'destacados' ? $activeFilters : $activeFilters + ['orden' => $selectedSort];

        $products = Producto::visibles()->conRanking()
            ->with(['categoria.padre', 'marca'])
            ->enCategoria($categoria, $subcategoria)
            ->when($marca, fn ($query) => $query->whereBelongsTo($marca, 'marca'))
            ->when($selectedSearch !== '', fn ($query) => $query->where(fn ($fields) => $fields
                ->whereRaw("LOWER(nombre) LIKE LOWER(?) ESCAPE '!'", [$searchPattern])
                ->orWhereRaw("LOWER(modelo) LIKE LOWER(?) ESCAPE '!'", [$searchPattern])));
        $nombreNormalizado = fn (Producto $producto) => Str::ascii(Str::lower($producto->nombre));
        $filteredProducts = match ($selectedSort) {
            'ranking' => $products->orderByDesc('ranking')->orderBy('id')->get(),
            'nombre-asc' => $products->orderBy('id')->get()->sortBy($nombreNormalizado)->values(),
            'nombre-desc' => $products->orderBy('id')->get()->sortByDesc($nombreNormalizado)->values(),
            default => $products->orderByDesc('destacado')->orderBy('id')->get(),
        };

        return view('public.products', compact(
            'brands', 'categories', 'filteredProducts', 'selectedBrand', 'selectedCategory',
            'selectedSubcategory', 'selectedSort', 'sortOptions', 'selectedSearch', 'activeFilters', 'filterQuery',
        ));
    }

    public function show(string $id): View
    {
        $product = Producto::visibles()->conRanking()->with(['marca', 'categoria.padre'])->findOrFail($id);
        $comments = $product->comentarios()->aprobados()->latest()->orderByDesc('id')->get();

        $distribution = collect(range(5, 1))->mapWithKeys(fn (int $stars) => [$stars => $comments->where('ranking', $stars)->count()]);

        return view('public.product-detail', compact('product', 'comments', 'distribution'));
    }

    public function imagen(Producto $producto): StreamedResponse
    {
        $disk = Storage::disk('public');
        abort_unless($producto->imagenSubida() && $disk->exists($producto->imagen), 404);

        return $disk->response($producto->imagen, headers: ['X-Content-Type-Options' => 'nosniff']);
    }

    public function comentar(Request $request, string $id): RedirectResponse
    {
        $producto = Producto::visibles()->findOrFail($id);
        $datos = $request->validate([
            'email' => ['required', 'email:rfc', 'max:255'],
            'comentario' => ['required', 'string', 'max:2000'],
            'calificacion' => ['required', 'integer', 'between:1,5'],
        ]);

        $producto->comentarios()->create([
            'email' => User::normalizarCorreo($datos['email']),
            'comentario' => $datos['comentario'],
            'ranking' => $datos['calificacion'],
            'ip' => $request->ip(),
        ]);

        return to_route('productos.show', $producto)->with('success', 'Tu comentario quedó pendiente de moderación.');
    }
}
