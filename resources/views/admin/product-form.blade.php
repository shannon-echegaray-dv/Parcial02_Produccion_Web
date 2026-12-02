@extends('layouts.admin')

@section('title', $formProduct ? 'Modificar producto' : 'Nuevo producto')

@section('content')
<section>
    <div class="mb-6">
        <a class="ui-text-link" href="{{ route('admin.productos.index') }}">Volver al listado de productos</a>
        <h1 class="mt-3 font-sans text-3xl font-bold text-gray-900">{{ $formProduct ? 'Modificar producto' : 'Nuevo producto' }}</h1>
        <p class="mt-3 text-gray-600">Completá los datos del producto.</p>
    </div>

    <section class="rounded-xl border border-gray-200 bg-white p-5 sm:p-6">
        <form method="post" action="{{ $formProduct ? route('admin.productos.update', $formProduct->id) : route('admin.productos.store') }}" enctype="multipart/form-data">
            @csrf
            @if ($formProduct)
                @method('PUT')
            @endif

            <div class="form-section" role="group" aria-labelledby="seccion-datos">
                <h3 class="form-section__title" id="seccion-datos">Datos básicos</h3>
                <div class="form-grid form-grid--cols">
                    <x-form.input label="Nombre" name="nombre" :value="$formProduct?->nombre" wrapper="sm:col-span-2" maxlength="180" required />
                    <x-form.textarea label="Descripción" name="descripcion" :value="$formProduct?->descripcion" wrapper="sm:col-span-2" rows="4" maxlength="5000" required />
                    <x-form.input label="Modelo" name="modelo" :value="$formProduct?->modelo" maxlength="180" required />
                    <x-form.input label="Precio" name="precio" type="number" :value="$formProduct?->precio" min="0.01" max="9999999999.99" step="0.01" required />
                </div>
            </div>

            <div class="form-section" role="group" aria-labelledby="seccion-clasificacion">
                <h3 class="form-section__title" id="seccion-clasificacion">Clasificación</h3>
                <div class="form-grid form-grid--cols">
                    <label class="form-field">
                        Categoría
                        <select class="form-control" name="categoria_id" id="category-select" required>
                            <option value="" disabled @selected(!old('categoria_id', $categoryId))>Seleccioná una categoría</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('categoria_id', $categoryId) == $category->id)>{{ $category->nombre }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="form-field">
                        Subcategoría
                        <select class="form-control" name="subcategoria_id" id="subcategory-select" data-dependent>
                            <option value="">Sin subcategoría</option>
                            @foreach ($subcategories as $subcategory)
                                <option value="{{ $subcategory->id }}" data-parent-category="{{ $subcategory->categoria_padre_id }}" @selected(old('subcategoria_id', $subcategoryId) == $subcategory->id)>{{ $subcategory->nombre }}</option>
                            @endforeach
                        </select>
                    </label>
                    <x-form.select label="Marca" name="marca_id" :options="$brands->pluck('nombre', 'id')" :value="$formProduct?->marca_id" placeholder="Seleccioná una marca" required />
                </div>
            </div>

            <div class="form-section" role="group" aria-labelledby="seccion-imagen">
                <h3 class="form-section__title" id="seccion-imagen">Imagen y visibilidad</h3>
                <div class="form-grid">
                    <x-form.input label="Imagen" name="imagen" type="file" accept="image/jpeg,image/png,image/webp" hint="JPG, PNG o WebP de hasta 2 MB." data-image-preview="#image-preview-img" :required="! $formProduct" />
                    <div class="image-preview" @unless ($formProduct) hidden @endunless>
                        <img id="image-preview-img" src="{{ $formProduct?->urlImagen() }}" alt="Vista previa de la imagen del producto">
                        <p>{{ $formProduct ? 'Imagen actual. Si elegís otra, se reemplaza al guardar.' : 'Así se verá la imagen elegida.' }}</p>
                    </div>
                    <label class="flex items-center gap-2 text-sm font-semibold text-gray-700">
                        <input type="hidden" name="destacado" value="0">
                        <input class="accent-green-700" type="checkbox" name="destacado" value="1" @checked(old('destacado', $formProduct?->destacado))>
                        Producto destacado
                    </label>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3 border-t border-gray-200 pt-5">
                <button class="ui-button ui-button--primary" type="submit">{{ $formProduct ? 'Guardar cambios' : 'Guardar producto' }}</button>
                <a class="ui-text-link" href="{{ route('admin.productos.index') }}">Cancelar</a>
            </div>
        </form>
    </section>
</section>
@endsection
