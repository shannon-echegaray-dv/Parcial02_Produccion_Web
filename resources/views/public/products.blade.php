@extends('layouts.public')

@section('title', 'Productos')

@section('content')
<section class="site-width">
    <header class="catalog-title">
        <h1>Catálogo de productos</h1>
        <p>Farmacia, perfumería y cuidado personal. Filtrá por categoría o marca y ordená como prefieras.</p>
    </header>

    <form class="catalog-layout" action="{{ route('productos.index') }}" method="get" data-live-filter="catalog-results">
        <div class="catalog-tools">
            <label class="filter-field">
                Buscar por nombre o modelo
                <input class="filter-control" type="search" name="buscar" value="{{ $selectedSearch }}" placeholder="Ej. protector solar" maxlength="100" data-filter-search>
            </label>
            <label class="filter-field">
                Ordenar por
                <select class="filter-control" name="orden" data-filter-default="destacados">
                    @foreach ($sortOptions as $value => $label)
                        <option value="{{ $value }}" @selected($selectedSort === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <button type="submit" class="ui-button ui-button--primary w-fit" data-filter-submit>Buscar</button>
        </div>

        <aside aria-label="Filtros del catálogo">
            <details class="filter-panel" open data-mobile-filters>
                <summary>Filtros</summary>
                <div class="filter-panel__fields">
                    <label class="filter-field">
                        Categoría
                        <select class="filter-control" id="category-select" name="categoria">
                            <option value="">Todas las categorías</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->nombre }}" @selected($selectedCategory === $category->nombre)>{{ $category->nombre }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="filter-field">
                        Subcategoría
                        <select class="filter-control" id="subcategory-select" name="subcategoria" data-dependent>
                            <option value="">Todas las subcategorías</option>
                            @foreach ($categories as $category)
                                @foreach ($category->hijas as $subcategory)
                                    <option value="{{ $subcategory->nombre }}" data-parent-category="{{ $category->nombre }}" @selected($selectedCategory === $category->nombre && $selectedSubcategory === $subcategory->nombre)>{{ $subcategory->nombre }}</option>
                                @endforeach
                            @endforeach
                        </select>
                    </label>

                    <label class="filter-field">
                        Marca
                        <select class="filter-control" name="marca">
                            <option value="">Todas las marcas</option>
                            @foreach ($brands as $brand)
                                <option value="{{ $brand->nombre }}" @selected($selectedBrand === $brand->nombre)>{{ $brand->nombre }}</option>
                            @endforeach
                        </select>
                    </label>

                    <div class="filter-panel__actions">
                        <button type="submit" class="ui-button ui-button--primary" data-filter-submit>Aplicar filtros</button>
                        <a class="ui-text-link" href="{{ route('productos.index') }}" data-filter-link>Limpiar filtros</a>
                    </div>
                </div>
            </details>
        </aside>

        <div class="catalog-main">
            <p class="sr-only" role="status" data-filter-announcement></p>
            <div class="catalog-results" id="catalog-results" data-filter-results data-summary="{{ $filteredProducts->count() }} {{ $filteredProducts->count() === 1 ? 'producto' : 'productos' }}">
                <header class="catalog-results__header">
                    <h2 tabindex="-1" data-filter-heading>{{ $selectedSubcategory ?: ($selectedCategory ?: 'Todos los productos') }}</h2>
                    <p>{{ $filteredProducts->count() }} {{ $filteredProducts->count() === 1 ? 'producto' : 'productos' }}</p>
                </header>

                @if ($activeFilters !== [])
                    <ul class="filter-chips" aria-label="Filtros aplicados">
                        @foreach ($activeFilters as $field => $value)
                            <li>
                                <a class="filter-chip"
                                    href="{{ route('productos.index', \Illuminate\Support\Arr::except($filterQuery, $field === 'categoria' ? ['categoria', 'subcategoria'] : [$field])) }}"
                                    aria-label="Quitar filtro {{ $value }}"
                                    data-filter-link>
                                    {{ $value }} <span aria-hidden="true">×</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <div class="product-grid">
                    @forelse ($filteredProducts as $product)
                        <x-product-card :product="$product" />
                    @empty
                        <div class="catalog-empty">
                            <p>No hay productos para mostrar</p>
                            <a class="ui-text-link" href="{{ route('productos.index') }}" data-filter-link>Limpiar filtros</a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </form>
</section>
@endsection
