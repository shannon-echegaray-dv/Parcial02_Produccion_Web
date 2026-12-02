<?php

namespace App\Http\Controllers;

use App\Support\Catalogo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductoController extends Controller
{
    public function index(Request $request, Catalogo $catalogo): View
    {
        [$selectedCategory, $selectedSubcategory] = $catalogo->filtrosDeCategoria(
            $request->query('categoria'),
            $request->query('subcategoria'),
        );

        $brands = $catalogo->registros('marcas')->pluck('name');
        $brand = $request->query('marca');
        $selectedBrand = $brands->containsStrict($brand) ? $brand : '';
        $sortOptions = [
            'destacados' => 'Destacados',
            'ranking' => 'Ranqueados de mayor a menor',
            'nombre-asc' => 'A-Z',
            'nombre-desc' => 'Z-A',
        ];
        $sort = $request->query('orden');
        $selectedSort = is_string($sort) && isset($sortOptions[$sort]) ? $sort : 'destacados';

        $products = $catalogo->productosConRanking($selectedCategory, $selectedSubcategory)
            ->when($selectedBrand !== '', fn ($products) => $products->where('brand', $selectedBrand));
        $filteredProducts = match ($selectedSort) {
            'ranking' => $products->sortBy([['rating', 'desc'], ['id', 'asc']]),
            'nombre-asc' => $products->sortBy(fn (array $product) => Str::ascii(Str::lower($product['name']))),
            'nombre-desc' => $products->sortByDesc(fn (array $product) => Str::ascii(Str::lower($product['name']))),
            default => $products->sortBy([['featured', 'desc'], ['id', 'asc']]),
        };
        $categories = $catalogo->categoriasPrincipales()->map(fn (array $category) => $category + [
            'children' => $catalogo->subcategorias($category['name']),
        ]);

        return view('public.products', compact(
            'brands', 'categories', 'filteredProducts', 'selectedBrand', 'selectedCategory',
            'selectedSubcategory', 'selectedSort', 'sortOptions',
        ));
    }

    public function show(Catalogo $catalogo, string $id): View
    {
        $product = $catalogo->productosConRanking()->firstWhere('id', $id) ?? abort(404);
        $comments = $catalogo->comentarios()->where('productId', $id)->where('approved', true);

        return view('public.product-detail', compact('product', 'comments'));
    }

    public function comentar(Request $request, Catalogo $catalogo, string $id): RedirectResponse
    {
        $catalogo->buscar('productos', $id);
        $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'comentario' => ['required', 'string', 'max:2000'],
            'calificacion' => ['required', 'integer', 'between:1,5'],
        ]);

        return back()->with('success', 'Envío de comentario simulado.');
    }
}
