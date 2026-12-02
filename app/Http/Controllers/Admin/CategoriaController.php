<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Catalogo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoriaController extends Controller
{
    public function index(Request $request, Catalogo $catalogo): View
    {
        [$parentCategory] = $catalogo->filtrosDeCategoria($request->query('padre'), null);
        $categories = $catalogo->categoriasPrincipales();
        $isViewingSubcategories = $parentCategory !== '';
        $rows = $isViewingSubcategories ? $catalogo->subcategorias($parentCategory) : $categories;

        $categoryRows = $rows->map(function (array $category) use ($catalogo): array {
            $parent = $category['parent'];

            return $category + [
                'productCount' => $catalogo->productos($parent ?? $category['name'], $parent !== null ? $category['name'] : '')->count(),
            ];
        });

        return view('admin.categories', compact('categories', 'categoryRows', 'isViewingSubcategories', 'parentCategory'));
    }

    public function create(Request $request, Catalogo $catalogo): View
    {
        [$parentCategory] = $catalogo->filtrosDeCategoria($request->query('categoria_padre'), null);

        return $this->form($catalogo, null, $parentCategory);
    }

    public function edit(Catalogo $catalogo, string $id): View
    {
        $category = $catalogo->buscar('categorias', $id);

        return $this->form($catalogo, $category, $category['parent'] ?? '');
    }

    public function store(): RedirectResponse
    {
        return back()->with('success', 'Alta de categoría simulada.');
    }

    public function update(Catalogo $catalogo, string $id): RedirectResponse
    {
        $catalogo->buscar('categorias', $id);

        return back()->with('success', 'Edición de categoría simulada.');
    }

    public function estado(Catalogo $catalogo, string $id): RedirectResponse
    {
        $categoria = $catalogo->buscar('categorias', $id);
        $accion = $categoria['active'] ? 'Inactivación' : 'Activación';

        return back()->with('success', $accion.' de categoría simulada.');
    }

    private function form(Catalogo $catalogo, ?array $category, string $parentCategory): View
    {
        return view('admin.category-form', [
            'category' => $category,
            'parentCategory' => $parentCategory,
            'parentOptions' => $catalogo->categoriasPrincipales()->where('id', '!=', $category['id'] ?? null),
        ]);
    }
}
