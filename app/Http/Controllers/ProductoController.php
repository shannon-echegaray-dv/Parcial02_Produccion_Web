<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use App\Models\Producto;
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

        $products = Producto::visibles()->conRanking()
            ->with(['categoria.padre', 'marca'])
            ->enCategoria($categoria, $subcategoria)
            ->when($marca, fn ($query) => $query->whereBelongsTo($marca, 'marca'));
        $nombreNormalizado = fn (Producto $producto) => Str::ascii(Str::lower($producto->nombre));
        $filteredProducts = match ($selectedSort) {
            'ranking' => $products->orderByDesc('ranking')->orderBy('id')->get(),
            'nombre-asc' => $products->orderBy('id')->get()->sortBy($nombreNormalizado)->values(),
            'nombre-desc' => $products->orderBy('id')->get()->sortByDesc($nombreNormalizado)->values(),
            default => $products->orderByDesc('destacado')->orderBy('id')->get(),
        };

        return view('public.products', compact(
            'brands', 'categories', 'filteredProducts', 'selectedBrand', 'selectedCategory',
            'selectedSubcategory', 'selectedSort', 'sortOptions',
        ));
    }

    public function show(string $id): View
    {
        $product = Producto::visibles()->conRanking()->with(['marca', 'categoria.padre'])->findOrFail($id);
        $comments = $product->comentarios()->aprobados()->latest()->orderByDesc('id')->get();

        return view('public.product-detail', compact('product', 'comments'));
    }

    public function imagen(Producto $producto): StreamedResponse
    {
        $disk = Storage::disk('public');
        abort_unless($producto->imagenSubida() && $disk->exists($producto->imagen), 404);

        return $disk->response($producto->imagen, headers: ['X-Content-Type-Options' => 'nosniff']);
    }

    public function comentar(Request $request, string $id): RedirectResponse
    {
        Producto::visibles()->findOrFail($id);
        $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'comentario' => ['required', 'string', 'max:2000'],
            'calificacion' => ['required', 'integer', 'between:1,5'],
        ]);

        return back()->with('success', 'Envío de comentario simulado.');
    }
}
