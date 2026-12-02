@props(['product'])

<article class="product-card">
    <a class="product-card__link" href="{{ route('productos.show', $product->id) }}">
        <div class="product-card__picture">
            <img src="{{ $product->urlImagen() }}" alt="" loading="lazy" decoding="async">
            <span class="product-card__category">{{ $product->categoria->padre?->nombre ?? $product->categoria->nombre }}</span>
            @if ($product->destacado)
                <span class="product-card__badge">Destacado</span>
            @endif
        </div>
        <div class="product-card__body">
            <p class="product-card__brand">{{ $product->marca->nombre }}</p>
            <h3>{{ $product->nombre }}</h3>
            <x-rating :value="$product->ranking" />
            <div class="product-card__foot">
                <strong>${{ number_format((float) $product->precio, 2, ',', '.') }}</strong>
                <span class="product-card__go" aria-hidden="true">→</span>
            </div>
        </div>
    </a>
</article>
