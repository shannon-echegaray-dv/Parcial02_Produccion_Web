@extends('layouts.public')

@section('title', 'Productos')

@section('content')
<section class="py-12 sm:py-16">
    <div class="mx-auto grid w-full max-w-6xl gap-8 px-6 lg:grid-cols-4">
        <aside>
            <h2 class="mb-4 text-lg font-bold text-gray-900">Filtros</h2>
            <div class="space-y-4">
                <section class="rounded-xl border border-gray-200 bg-white p-4">
                    <h3 class="mb-3 font-bold text-gray-900">Categorías</h3>
                    <nav aria-label="Categorías del catálogo" class="space-y-1">
                        <a @class([
                            'block rounded-lg px-3 py-2 text-sm font-semibold hover:bg-gray-50',
                            'bg-green-50 text-green-800' => $selectedCategory === '',
                        ]) href="{{ route('productos.index', ['marca' => $selectedBrand, 'orden' => $selectedSort]) }}">Todas las categorías</a>
                        @foreach ($categories as $category)
                            <a @class([
                                'block rounded-lg px-3 py-2 text-sm font-semibold hover:bg-gray-50',
                                'bg-green-50 text-green-800' => $selectedCategory === $category->nombre,
                            ]) href="{{ route('productos.index', ['categoria' => $category->nombre, 'marca' => $selectedBrand, 'orden' => $selectedSort]) }}">
                                {{ $category->nombre }}
                            </a>
                            @if ($selectedCategory === $category->nombre)
                                <ul class="ml-3 border-l border-gray-200 pl-2">
                                    @foreach ($category->hijas as $subcategory)
                                        <li>
                                            <a @class([
                                                'block rounded-lg px-3 py-2 text-sm text-gray-600 hover:bg-gray-50',
                                                'bg-green-50 font-semibold text-green-800' => $selectedSubcategory === $subcategory->nombre,
                                            ]) href="{{ route('productos.index', ['categoria' => $category->nombre, 'subcategoria' => $subcategory->nombre, 'marca' => $selectedBrand, 'orden' => $selectedSort]) }}">
                                                {{ $subcategory->nombre }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        @endforeach
                    </nav>
                </section>

                <form class="space-y-4 rounded-xl border border-gray-200 bg-white p-4" action="{{ route('productos.index') }}" method="get">
                    @if ($selectedCategory !== '')
                        <input type="hidden" name="categoria" value="{{ $selectedCategory }}">
                    @endif
                    @if ($selectedSubcategory !== '')
                        <input type="hidden" name="subcategoria" value="{{ $selectedSubcategory }}">
                    @endif
                    <label class="block text-sm font-semibold text-gray-900">
                        Marca
                        <select name="marca" class="mt-2 w-full rounded-lg border border-gray-300 bg-white p-2 font-normal">
                            <option value="">Todas las marcas</option>
                            @foreach ($brands as $brand)
                                <option value="{{ $brand->nombre }}" @selected($selectedBrand === $brand->nombre)>{{ $brand->nombre }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="block text-sm font-semibold text-gray-900">
                        Ordenar
                        <select name="orden" class="mt-2 w-full rounded-lg border border-gray-300 bg-white p-2 font-normal">
                            @foreach ($sortOptions as $value => $label)
                                <option value="{{ $value }}" @selected($selectedSort === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <div class="flex flex-wrap items-center gap-3">
                        <button class="rounded-lg bg-green-700 px-4 py-2 text-sm font-bold text-white hover:bg-green-800" type="submit">Aplicar filtros</button>
                        <a class="text-sm font-semibold text-green-800 hover:underline" href="{{ route('productos.index') }}">Limpiar</a>
                    </div>
                </form>
            </div>
        </aside>

        <div class="min-w-0 lg:col-span-3">
            <div class="mb-5 flex flex-wrap items-center justify-between gap-4">
                <h1 class="text-xl font-bold text-gray-900">{{ $selectedSubcategory ?: ($selectedCategory ?: 'Todos los productos') }}</h1>
                <p class="text-sm text-gray-600">{{ $filteredProducts->count() }} {{ $filteredProducts->count() === 1 ? 'producto' : 'productos' }}</p>
            </div>
            <div class="grid grid-cols-[repeat(auto-fill,minmax(min(100%,17rem),1fr))] gap-5 max-sm:gap-3">
                @forelse ($filteredProducts as $product)
                    <x-product-card :product="$product" />
                @empty
                    <div class="col-span-full rounded-xl border border-gray-200 bg-gray-50 px-6 py-12 text-center">
                        <p class="font-semibold text-gray-700">No hay productos para mostrar</p>
                        <a class="mt-3 inline-block text-sm font-bold text-green-800 hover:underline" href="{{ route('productos.index') }}">Limpiar filtros</a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</section>
@endsection
