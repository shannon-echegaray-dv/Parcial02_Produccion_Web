<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Catalogo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductoController extends Controller
{
    public function index(Request $request, Catalogo $catalogo): View
    {
        [$selectedCategory, $selectedSubcategory] = $catalogo->filtrosDeCategoria(
            $request->query('categoria'),
            $request->query('subcategoria'),
        );

        return view('admin.products', [
            'categories' => $catalogo->categoriasPrincipales(),
            'subcategories' => $catalogo->registros('categorias')->whereNotNull('parent'),
            'filteredProducts' => $catalogo->productos($selectedCategory, $selectedSubcategory),
            'selectedCategory' => $selectedCategory,
            'selectedSubcategory' => $selectedSubcategory,
        ]);
    }

    public function create(Catalogo $catalogo): View
    {
        return $this->form($catalogo, null);
    }

    public function edit(Catalogo $catalogo, string $id): View
    {
        return $this->form($catalogo, $catalogo->buscar('productos', $id));
    }

    public function store(): RedirectResponse
    {
        return back()->with('success', 'Alta de producto simulada.');
    }

    public function update(Catalogo $catalogo, string $id): RedirectResponse
    {
        $catalogo->buscar('productos', $id);

        return back()->with('success', 'Edición de producto simulada.');
    }

    public function estado(Catalogo $catalogo, string $id): RedirectResponse
    {
        $producto = $catalogo->buscar('productos', $id);
        $accion = $producto['active'] ? 'Inactivación' : 'Activación';

        return back()->with('success', $accion.' de producto simulada.');
    }

    private function form(Catalogo $catalogo, ?array $formProduct): View
    {
        return view('admin.product-form', [
            'formProduct' => $formProduct,
            'categories' => $catalogo->categoriasPrincipales(),
            'subcategories' => $catalogo->registros('categorias')->whereNotNull('parent'),
            'brands' => $catalogo->registros('marcas')->pluck('name'),
        ]);
    }
}
