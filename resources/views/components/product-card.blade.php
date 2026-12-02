@props(['product'])

<article class="overflow-hidden rounded-xl border border-gray-200 bg-white transition hover:-translate-y-1 hover:shadow-lg">
    <a class="relative block overflow-hidden bg-gray-50" href="{{ route('productos.show', $product->id) }}">
        <img class="h-44 w-full bg-white object-contain p-4 transition duration-300 max-sm:h-36 max-sm:p-3" src="{{ $product->urlImagen() }}" alt="{{ $product->nombre }}" loading="lazy">
        <span class="absolute left-3 top-3 rounded-full border border-white bg-white/90 px-2.5 py-1 text-xs font-bold text-green-800">{{ $product->categoria->padre?->nombre ?? $product->categoria->nombre }}</span>
    </a>
    <div class="p-4 max-sm:p-3">
        <p class="mb-1 text-xs font-bold uppercase text-gray-500">{{ $product->marca->nombre }}</p>
        <h3 class="mb-2 min-h-10 font-sans text-base font-semibold leading-relaxed"><a href="{{ route('productos.show', $product->id) }}">{{ $product->nombre }}</a></h3>
        <x-rating :value="$product->ranking" class="mb-3" />
        <div class="flex items-center justify-between border-t border-gray-100 pt-3">
            <p class="m-0 font-sans text-lg font-bold"> <span class="mb-0.5 block font-sans text-xs font-medium text-gray-500">Precio</span>${{ number_format((float) $product->precio, 2, ',', '.') }}</p>
        </div>
    </div>
</article>
