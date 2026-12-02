@extends('layouts.public')

@section('title', $product->nombre)

@section('content')
<section class="py-10 sm:py-14">
    <div class="mx-auto grid w-full max-w-6xl gap-8 px-6 lg:grid-cols-2 lg:gap-12">
        <div class="detail-photo flex items-center justify-center rounded-3xl border p-6 sm:p-10">
            <img class="h-80 w-full object-contain" src="{{ $product->urlImagen() }}" alt="{{ $product->nombre }}">
        </div>
        <div class="flex flex-col items-start">
            <p class="mb-2 text-sm font-bold uppercase text-green-700">{{ $product->marca->nombre }}</p>
            <h1 class="font-sans text-3xl font-bold leading-tight text-gray-900 sm:text-4xl">{{ $product->nombre }}</h1>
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
    <div class="mx-auto grid w-full max-w-6xl gap-10 px-6 lg:grid-cols-2">
        <div>
            <h2 class="font-sans text-2xl font-bold text-gray-900">Comentarios</h2>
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
            <h2 class="font-sans text-2xl font-bold text-gray-900">Dejá tu comentario</h2>
            <form class="mt-6 space-y-4 rounded-xl border border-gray-200 bg-white p-5 sm:p-6" action="{{ route('productos.comentarios.store', $product->id) }}" method="post">
                @csrf
                <label class="block text-sm font-semibold text-gray-700">
                    Email
                    <input class="mt-2 block w-full rounded-lg border border-gray-300 p-2 font-normal text-gray-800" type="email" name="email" value="{{ is_string(old('email')) ? old('email') : '' }}" maxlength="255" autocomplete="email" required>
                </label>
                <label class="block text-sm font-semibold text-gray-700">
                    Comentario
                    <textarea class="mt-2 block w-full rounded-lg border border-gray-300 p-2 font-normal text-gray-800" name="comentario" rows="4" maxlength="2000" required>{{ is_string(old('comentario')) ? old('comentario') : '' }}</textarea>
                </label>
                <label class="block text-sm font-semibold text-gray-700">
                    Calificación
                    <select class="mt-2 block w-full rounded-lg border border-gray-300 bg-white p-2 font-normal text-gray-800" name="calificacion" required>
                        <option value="" @selected(!old('calificacion')) disabled>Seleccioná una calificación</option>
                        <option value="1" @selected(old('calificacion') == 1)>1 - Muy mala</option>
                        <option value="2" @selected(old('calificacion') == 2)>2 - Mala</option>
                        <option value="3" @selected(old('calificacion') == 3)>3 - Regular</option>
                        <option value="4" @selected(old('calificacion') == 4)>4 - Buena</option>
                        <option value="5" @selected(old('calificacion') == 5)>5 - Excelente</option>
                    </select>
                </label>
                <button class="rounded-lg bg-green-700 p-2 text-sm font-bold text-white hover:bg-green-800" type="submit">Enviar comentario</button>
            </form>
        </div>
    </div>
</section>
@endsection
