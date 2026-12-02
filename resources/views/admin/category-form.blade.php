@extends('layouts.admin')

@section('title', $category ? 'Modificar categoría' : 'Nueva categoría')

@section('content')
<section>
    <div class="mb-6">
        <a class="ui-text-link" href="{{ route('admin.categorias.index', ['padre' => $parentCategory ?: null]) }}">Volver al listado de categorías</a>
        <h1 class="mt-3 font-sans text-3xl font-bold text-gray-900">{{ $category ? 'Modificar categoría' : 'Nueva categoría' }}</h1>
        <p class="mt-3 text-gray-600">Completá los datos de la categoría.</p>
    </div>

    <section class="max-w-2xl rounded-xl border border-gray-200 bg-white p-5 sm:p-6">
        <form class="space-y-5" method="post" action="{{ $category ? route('admin.categorias.update', $category->id) : route('admin.categorias.store') }}">
            @csrf
            @if ($category)
                @method('PUT')
            @endif
            <x-form.input label="Nombre" name="nombre" :value="$category?->nombre" maxlength="120" required />
            <x-form.select label="Categoría padre" name="categoria_padre_id" :options="$parentOptions->pluck('nombre', 'id')->prepend('Categoría principal', '')" :value="$parentCategoryId" :disabled="$hasChildren" :hint="$hasChildren ? 'Esta categoría tiene subcategorías y debe seguir siendo principal.' : null" />
            <div class="flex flex-wrap items-center gap-3">
                <button class="ui-button ui-button--primary" type="submit">{{ $category ? 'Guardar cambios' : 'Guardar categoría' }}</button>
                <a class="ui-text-link" href="{{ route('admin.categorias.index', ['padre' => $parentCategory ?: null]) }}">Cancelar</a>
            </div>
        </form>
    </section>
</section>
@endsection
