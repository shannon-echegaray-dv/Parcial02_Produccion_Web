@extends('layouts.admin')

@section('title', 'Productos')

@section('content')
<section>
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="font-sans text-3xl font-bold text-gray-900">Productos</h1>
            <p class="mt-3 text-gray-600">Consultá el catálogo y los datos de cada producto.</p>
        </div>
        <a class="ui-button ui-button--primary" href="{{ route('admin.productos.create') }}">
            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
            </svg>
            Nuevo producto
        </a>
    </div>

    <section class="rounded-xl border border-gray-200 bg-white">
        <form class="admin-filters" action="{{ route('admin.productos.index') }}" method="get" data-live-filter="admin-product-results">
            <label class="filter-field">
                Categoría
                <select class="filter-control" name="categoria" id="category-select">
                    <option value="">Todas las categorías</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->nombre }}" @selected($selectedCategory === $category->nombre)>{{ $category->nombre }}</option>
                    @endforeach
                </select>
            </label>
            <label class="filter-field">
                Subcategoría
                <select class="filter-control" name="subcategoria" id="subcategory-select" data-dependent>
                    <option value="">Todas las subcategorías</option>
                    @foreach ($subcategories as $subcategory)
                        <option value="{{ $subcategory->nombre }}" data-parent-category="{{ $subcategory->padre->nombre }}" @selected($selectedSubcategory === $subcategory->nombre && $selectedCategory === $subcategory->padre->nombre)>{{ $subcategory->nombre }}</option>
                    @endforeach
                </select>
            </label>
            <x-admin.filter-actions :url="route('admin.productos.index')" />
            <p class="sr-only" role="status" data-filter-announcement></p>
        </form>
        @php($summary = $filteredProducts->total().' '.($filteredProducts->total() === 1 ? 'producto' : 'productos'))
        <div id="admin-product-results" data-filter-results data-summary="{{ $summary }}">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 px-5 py-4 sm:px-6">
                <h2 class="font-sans text-lg font-bold text-gray-900" tabindex="-1" data-filter-heading>Listado de productos</h2>
                <p class="text-sm text-gray-500">{{ $summary }}</p>
            </div>
            <div class="table-scroll">
                <table class="w-full min-w-[53rem] text-left text-sm">
                    <thead class="bg-gray-50 text-xs font-bold uppercase text-gray-500">
                        <tr>
                            <th class="px-4 py-3">Producto</th>
                            <th class="px-4 py-3">Categoría</th>
                            <th class="px-4 py-3">Marca</th>
                            <th class="px-4 py-3">Precio</th>
                            <th class="px-4 py-3">Estado</th>
                            <th class="px-4 py-3">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($filteredProducts as $product)
                            <tr @class(['row-inactive' => ! $product->activo])>
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-3">
                                        <img class="h-12 w-12 rounded-lg border border-gray-100 bg-white object-contain p-1" src="{{ $product->urlImagen() }}" alt="{{ $product->nombre }}">
                                        <div class="max-w-sm">
                                            <p class="font-semibold text-gray-900">{{ $product->nombre }}</p>
                                            <p class="mt-1 text-xs text-gray-500">Modelo: {{ $product->modelo }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-gray-700">{{ $product->categoria->nombre }}</td>
                                <td class="px-4 py-4 text-gray-700">{{ $product->marca->nombre }}</td>
                                <td class="px-4 py-4 whitespace-nowrap font-semibold text-gray-900">${{ number_format((float) $product->precio, 2, ',', '.') }}</td>
                                <td class="px-4 py-4"><x-admin.status :active="$product->activo" /></td>
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-2">
                                        <a class="icon-button" href="{{ route('admin.productos.edit', $product->id) }}" aria-label="Editar producto" title="Editar producto">
                                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487a2.1 2.1 0 0 1 2.97 2.97L8.25 19.036 4.5 19.5l.464-3.75L16.862 4.487Z" />
                                            </svg>
                                        </a>
                                        <x-admin.action :action="route('admin.productos.estado', $product->id)" :estado="!$product->activo" :label="$product->activo ? 'Inactivar producto' : 'Activar producto'" :icon="$product->activo ? 'off' : 'on'" :danger="$product->activo" :confirm="$product->activo ? '¿Inactivar el producto «'.$product->nombre.'»? Dejará de verse en el sitio.' : null" />
                                        @can('seccion', 'comments')
                                        <a class="icon-button" href="{{ route('admin.comentarios.index', ['producto' => $product->id]) }}" aria-label="Ver comentarios del producto" title="Ver comentarios del producto">
                                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3.75h6m-9.75 8.25 3.75-3h9a3 3 0 0 0 3-3v-7.5a3 3 0 0 0-3-3h-9a3 3 0 0 0-3 3v7.5c0 1.1.6 2.1 1.5 2.7l-1.25 3.3Z" />
                                            </svg>
                                        </a>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        @if ($filteredProducts->isEmpty())
                            <tr><td class="px-4 py-10 text-center text-gray-600" colspan="6">No hay productos para mostrar</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
            {{ $filteredProducts->onEachSide(1)->links('components.admin.pagination') }}
        </div>
    </section>
</section>
@endsection
