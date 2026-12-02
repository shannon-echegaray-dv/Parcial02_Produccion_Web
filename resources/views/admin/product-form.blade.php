@extends('layouts.admin')

@section('title', $formProduct ? 'Modificar producto' : 'Nuevo producto')

@section('content')
<section>
    <div class="mb-6">
        <h1 class="mt-3 font-sans text-3xl font-bold text-gray-900">{{ $formProduct ? 'Modificar producto' : 'Nuevo producto' }}</h1>
        <p class="mt-3 text-gray-600">Completá los datos del producto.</p>
    </div>

    <section class="rounded-xl border border-gray-200 bg-white p-5 sm:p-6">
        <form class="grid gap-5 sm:grid-cols-2" method="post" action="{{ $formProduct ? route('admin.productos.update', $formProduct['id']) : route('admin.productos.store') }}" enctype="multipart/form-data">
            @csrf
            @if ($formProduct)
                @method('PUT')
            @endif
            <label class="block text-sm font-semibold text-gray-700 sm:col-span-2">
                Nombre
                <input class="mt-2 block w-full rounded-lg border border-gray-300 p-2 font-normal text-gray-800" type="text" name="nombre" value="{{ $formProduct['name'] ?? '' }}" required>
            </label>
            <label class="block text-sm font-semibold text-gray-700 sm:col-span-2">
                Descripción
                <textarea class="mt-2 block w-full rounded-lg border border-gray-300 p-2 font-normal text-gray-800" name="descripcion" rows="4" required>{{ $formProduct['description'] ?? '' }}</textarea>
            </label>
            <label class="block text-sm font-semibold text-gray-700 sm:col-span-2">
                Precio
                <input class="mt-2 block w-full rounded-lg border border-gray-300 p-2 font-normal text-gray-800" type="number" name="precio" min="0.01" step="0.01" value="{{ $formProduct['price'] ?? '' }}" required>
            </label>
            <label class="block text-sm font-semibold text-gray-700">
                Categoría
                <select class="mt-2 block w-full rounded-lg border border-gray-300 bg-white p-2 font-normal text-gray-800" name="categoria" id="category-select" required>
                    <option value="" disabled @selected(($formProduct['category'] ?? '') === '')>Seleccioná una categoría</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category['name'] }}" @selected(($formProduct['category'] ?? '') === $category['name'])>{{ $category['name'] }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block text-sm font-semibold text-gray-700">
                Subcategoría
                <select class="mt-2 block w-full rounded-lg border border-gray-300 bg-white p-2 font-normal text-gray-800" name="subcategoria" id="subcategory-select" data-dependent required>
                    <option value="" disabled @selected(($formProduct['subcategory'] ?? '') === '')>Seleccioná una subcategoría</option>
                    @foreach ($subcategories as $subcategory)
                        <option value="{{ $subcategory['name'] }}" data-parent-category="{{ $subcategory['parent'] }}" @selected(($formProduct['subcategory'] ?? '') === $subcategory['name'] && ($formProduct['category'] ?? '') === $subcategory['parent'])>{{ $subcategory['name'] }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block text-sm font-semibold text-gray-700">
                Marca
                <select class="mt-2 block w-full rounded-lg border border-gray-300 bg-white p-2 font-normal text-gray-800" name="marca" required>
                    <option value="" disabled @selected(($formProduct['brand'] ?? '') === '')>Seleccioná una marca</option>
                    @foreach ($brands as $brand)
                        <option value="{{ $brand }}" @selected(($formProduct['brand'] ?? '') === $brand)>{{ $brand }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block text-sm font-semibold text-gray-700">
                Modelo
                <input class="mt-2 block w-full rounded-lg border border-gray-300 p-2 font-normal text-gray-800" type="text" name="modelo" value="{{ $formProduct['model'] ?? '' }}" required>
            </label>
            <label class="block text-sm font-semibold text-gray-700 sm:col-span-2">
                Imagen
                <input class="mt-2 block w-full rounded-lg border border-gray-300 p-2 font-normal text-gray-800" type="file" name="imagen" accept="image/jpeg,image/png,image/webp" @required(!$formProduct)>
            </label>
            <label class="flex items-center gap-2 text-sm font-semibold text-gray-700 sm:col-span-2">
                <input class="accent-green-700" type="checkbox" name="destacado" @checked($formProduct['featured'] ?? false)>
                Producto destacado
            </label>
            @if ($formProduct)
                <div class="sm:col-span-2">
                    <p class="mb-2 text-sm font-semibold text-gray-700">Imagen actual</p>
                    <img class="h-24 w-24 rounded-lg border border-gray-100 object-contain p-2" src="{{ asset($formProduct['image']) }}" alt="{{ $formProduct['name'] }}">
                </div>
            @endif
            <div class="flex flex-wrap items-center gap-3 sm:col-span-2">
                <button class="rounded-lg bg-green-700 p-2 text-sm font-bold text-white hover:bg-green-800" type="submit">{{ $formProduct ? 'Guardar cambios' : 'Guardar producto' }}</button>
                <a class="text-sm font-semibold text-green-800 hover:underline" href="{{ route('admin.productos.index') }}">Cancelar</a>
            </div>
        </form>
    </section>
</section>
@endsection
