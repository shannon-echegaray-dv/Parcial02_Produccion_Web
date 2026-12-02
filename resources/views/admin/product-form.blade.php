@extends('layouts.admin')

@section('title', $formProduct ? 'Modificar producto' : 'Nuevo producto')

@section('content')
<section>
    <div class="mb-6">
        <h1 class="mt-3 font-sans text-3xl font-bold text-gray-900">{{ $formProduct ? 'Modificar producto' : 'Nuevo producto' }}</h1>
        <p class="mt-3 text-gray-600">Completá los datos del producto.</p>
    </div>

    <section class="rounded-xl border border-gray-200 bg-white p-5 sm:p-6">
        <form class="grid gap-5 sm:grid-cols-2" method="post" action="{{ $formProduct ? route('admin.productos.update', $formProduct->id) : route('admin.productos.store') }}" enctype="multipart/form-data">
            @csrf
            @if ($formProduct)
                @method('PUT')
            @endif
            <label class="block text-sm font-semibold text-gray-700 sm:col-span-2">
                Nombre
                <input class="mt-2 block w-full rounded-lg border border-gray-300 p-2 font-normal text-gray-800" type="text" name="nombre" value="{{ is_array(old('nombre')) ? '' : old('nombre', $formProduct?->nombre) }}" maxlength="180" required>
            </label>
            <label class="block text-sm font-semibold text-gray-700 sm:col-span-2">
                Descripción
                <textarea class="mt-2 block w-full rounded-lg border border-gray-300 p-2 font-normal text-gray-800" name="descripcion" rows="4" maxlength="5000" required>{{ is_array(old('descripcion')) ? '' : old('descripcion', $formProduct?->descripcion) }}</textarea>
            </label>
            <label class="block text-sm font-semibold text-gray-700 sm:col-span-2">
                Precio
                <input class="mt-2 block w-full rounded-lg border border-gray-300 p-2 font-normal text-gray-800" type="number" name="precio" min="0.01" max="9999999999.99" step="0.01" value="{{ is_array(old('precio')) ? '' : old('precio', $formProduct?->precio) }}" required>
            </label>
            <label class="block text-sm font-semibold text-gray-700">
                Categoría
                <select class="mt-2 block w-full rounded-lg border border-gray-300 bg-white p-2 font-normal text-gray-800" name="categoria_id" id="category-select" required>
                    <option value="" disabled @selected(!old('categoria_id', $categoryId))>Seleccioná una categoría</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('categoria_id', $categoryId) == $category->id)>{{ $category->nombre }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block text-sm font-semibold text-gray-700">
                Subcategoría
                <select class="mt-2 block w-full rounded-lg border border-gray-300 bg-white p-2 font-normal text-gray-800" name="subcategoria_id" id="subcategory-select" data-dependent>
                    <option value="">Sin subcategoría</option>
                    @foreach ($subcategories as $subcategory)
                        <option value="{{ $subcategory->id }}" data-parent-category="{{ $subcategory->categoria_padre_id }}" @selected(old('subcategoria_id', $subcategoryId) == $subcategory->id)>{{ $subcategory->nombre }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block text-sm font-semibold text-gray-700">
                Marca
                <select class="mt-2 block w-full rounded-lg border border-gray-300 bg-white p-2 font-normal text-gray-800" name="marca_id" required>
                    <option value="" disabled @selected(!old('marca_id', $formProduct?->marca_id))>Seleccioná una marca</option>
                    @foreach ($brands as $brand)
                        <option value="{{ $brand->id }}" @selected(old('marca_id', $formProduct?->marca_id) == $brand->id)>{{ $brand->nombre }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block text-sm font-semibold text-gray-700">
                Modelo
                <input class="mt-2 block w-full rounded-lg border border-gray-300 p-2 font-normal text-gray-800" type="text" name="modelo" value="{{ is_array(old('modelo')) ? '' : old('modelo', $formProduct?->modelo) }}" maxlength="180" required>
            </label>
            <label class="block text-sm font-semibold text-gray-700 sm:col-span-2">
                Imagen
                <input class="mt-2 block w-full rounded-lg border border-gray-300 p-2 font-normal text-gray-800" type="file" name="imagen" accept="image/jpeg,image/png,image/webp" aria-describedby="formatos-imagen" @required(!$formProduct)>
                <span id="formatos-imagen" class="mt-1 block text-xs font-normal text-gray-600">JPG, PNG o WebP de hasta 2 MB.</span>
            </label>
            <label class="flex items-center gap-2 text-sm font-semibold text-gray-700 sm:col-span-2">
                <input type="hidden" name="destacado" value="0">
                <input class="accent-green-700" type="checkbox" name="destacado" value="1" @checked(old('destacado', $formProduct?->destacado))>
                Producto destacado
            </label>
            @if ($formProduct)
                <div class="sm:col-span-2">
                    <p class="mb-2 text-sm font-semibold text-gray-700">Imagen actual</p>
                    <img class="h-24 w-24 rounded-lg border border-gray-100 object-contain p-2" src="{{ $formProduct->urlImagen() }}" alt="{{ $formProduct->nombre }}">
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
