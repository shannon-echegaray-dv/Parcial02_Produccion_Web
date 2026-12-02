@extends('layouts.public')

@section('title', $product->nombre)

@section('content')
<section class="py-10 sm:py-14">
    <div class="site-width grid gap-8 lg:grid-cols-2 lg:gap-12">
        <div class="detail-photo flex items-center justify-center rounded-3xl border p-6 sm:p-10">
            <img class="h-80 w-full object-contain" src="{{ $product->urlImagen() }}" alt="{{ $product->nombre }}">
        </div>
        <div class="flex flex-col items-start">
            <p class="mb-2 text-sm font-bold uppercase text-green-700">{{ $product->marca->nombre }}</p>
            <h1 class="page-title">{{ $product->nombre }}</h1>
            <div class="mt-4 flex items-center gap-3">
                <x-rating :value="$product->ranking" />
                <span class="text-sm text-gray-600">{{ $comments->count() }} {{ $comments->count() === 1 ? 'comentario' : 'comentarios' }}</span>
            </div>
            <p class="mt-6 text-3xl font-bold text-green-900">${{ number_format((float) $product->precio, 2, ',', '.') }}</p>
            <p class="mt-5 text-base leading-7 text-gray-600">{{ $product->descripcion }}</p>

            <dl class="mt-7 grid w-full gap-4 border-t border-gray-200 pt-5 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-bold uppercase text-gray-500">Marca</dt>
                    <dd class="mt-1 font-semibold text-gray-800">{{ $product->marca->nombre }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-bold uppercase text-gray-500">Modelo</dt>
                    <dd class="mt-1 font-semibold text-gray-800">{{ $product->modelo }}</dd>
                </div>
            </dl>
        </div>
    </div>
</section>

<section class="bg-gray-50 py-12 sm:py-16">
    <div class="site-width grid gap-10 lg:grid-cols-2">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Comentarios</h2>
            @if ($comments->isEmpty())
                <p class="mt-6 rounded-xl border border-gray-200 bg-white p-5 text-sm text-gray-600">Todavía no hay comentarios aprobados para este producto.</p>
            @else
                <div class="mt-6 space-y-4">
                    @foreach ($comments as $comment)
                        <article class="rounded-xl border border-gray-200 bg-white p-5">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <h3 class="font-semibold text-gray-900">{{ $comment->emailPublico() }}</h3>
                                <time class="text-sm text-gray-500" datetime="{{ $comment->created_at->toDateString() }}">{{ $comment->created_at->format('d/m/Y') }}</time>
                            </div>
                            <p class="mt-3 text-sm leading-6 text-gray-700">{{ $comment->comentario }}</p>
                            <p class="mt-3 text-sm font-semibold text-amber-600">Calificación: {{ $comment->ranking }} de 5</p>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>

        <div>
            <h2 class="text-2xl font-bold text-gray-900">Dejá tu comentario</h2>
            <form class="mt-6 space-y-4 rounded-xl border border-gray-200 bg-white p-5 sm:p-6" action="{{ route('productos.comentarios.store', $product->id) }}" method="post">
                @csrf
                <x-form.input label="Email" name="email" type="email" autocomplete="email" maxlength="255" required />
                <x-form.textarea label="Comentario" name="comentario" rows="4" maxlength="2000" required />
                <x-form.select label="Calificación" name="calificacion" :options="[1 => '1 - Muy mala', 2 => '2 - Mala', 3 => '3 - Regular', 4 => '4 - Buena', 5 => '5 - Excelente']" placeholder="Seleccioná una calificación" required />
                <button class="ui-button ui-button--primary" type="submit">Enviar comentario</button>
            </form>
        </div>
    </div>
</section>
@endsection
