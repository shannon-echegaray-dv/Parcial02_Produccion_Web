@extends('layouts.admin')

@section('title', $category ? 'Modificar categoría' : 'Nueva categoría')

@section('content')
<section>
    <div class="mb-6">
        <a class="text-sm font-semibold text-green-800 hover:underline" href="{{ route('admin.categorias.index', ['padre' => $parentCategory ?: null]) }}">Volver al listado de categorías</a>
        <h1 class="mt-3 font-sans text-3xl font-bold text-gray-900">{{ $category ? 'Modificar categoría' : 'Nueva categoría' }}</h1>
        <p class="mt-3 text-gray-600">Completá los datos de la categoría.</p>
    </div>

    <section class="max-w-2xl rounded-xl border border-gray-200 bg-white p-5 sm:p-6">
        <form class="space-y-5" method="post" action="{{ $category ? route('admin.categorias.update', $category->id) : route('admin.categorias.store') }}">
            @csrf
            @if ($category)
                @method('PUT')
            @endif
            <label class="block text-sm font-semibold text-gray-700">
                Nombre
                <input class="mt-2 block w-full rounded-lg border border-gray-300 p-2 font-normal text-gray-800" type="text" name="nombre" value="{{ is_array(old('nombre')) ? '' : old('nombre', $category?->nombre) }}" maxlength="120" required>
            </label>
            <label class="block text-sm font-semibold text-gray-700">
                Categoría padre
                <select class="mt-2 block w-full rounded-lg border border-gray-300 bg-white p-2 font-normal text-gray-800" name="categoria_padre_id" @disabled($hasChildren)>
                    <option value="">Categoría principal</option>
                    @foreach ($parentOptions as $option)
                        <option value="{{ $option->id }}" @selected(old('categoria_padre_id', $parentCategoryId) == $option->id)>{{ $option->nombre }}</option>
                    @endforeach
                </select>
                @if ($hasChildren)
                    <span class="mt-1 block text-xs font-normal text-gray-600">Esta categoría tiene subcategorías y debe seguir siendo principal.</span>
                @endif
            </label>
            <div class="flex flex-wrap items-center gap-3">
                <button class="rounded-lg bg-green-700 p-2 text-sm font-bold text-white hover:bg-green-800" type="submit">{{ $category ? 'Guardar cambios' : 'Guardar categoría' }}</button>
                <a class="text-sm font-semibold text-green-800 hover:underline" href="{{ route('admin.categorias.index', ['padre' => $parentCategory ?: null]) }}">Cancelar</a>
            </div>
        </form>
    </section>
</section>
@endsection
