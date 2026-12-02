@extends('layouts.public')

@section('title', 'Inicio')

@section('content')
<div class="site-width">
    <section class="store-hero" aria-labelledby="hero-title">
        <div class="store-hero__content">
            <h1 id="hero-title">Bienestar y cuidado, <em>más cerca.</em></h1>
            <p>Encontrá productos de farmacia, perfumería y cuidado personal para todos los días.</p>
            <a class="ui-button ui-button--primary" href="{{ route('productos.index') }}">Explorar el catálogo <span aria-hidden="true">→</span></a>
        </div>

        <div class="store-hero__visual">
            <img src="{{ asset('img/banner-cuidado-personal.webp') }}" alt="" width="1672" height="941" fetchpriority="high">
        </div>
    </section>

    <section class="store-section" aria-labelledby="featured-title">
        <div class="store-section__heading">
            <h2 id="featured-title">Productos destacados</h2>
            <a class="ui-text-link" href="{{ route('productos.index') }}">Ver todo el catálogo <span aria-hidden="true">→</span></a>
        </div>
        <div class="product-grid product-grid--home">
            @forelse ($products as $product)
                <x-product-card :product="$product" :badge="$product->destacado ? null : 'Mejor valorado'" />
            @empty
                <p class="catalog-empty">No hay productos disponibles.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
