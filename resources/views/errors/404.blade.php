@extends('layouts.public')

@section('title', 'Página no encontrada')

@section('content')
<section class="mx-auto max-w-6xl px-6 py-12 sm:py-16">
    <h1 class="text-3xl font-bold text-gray-900">Página no encontrada</h1>
    <x-alert type="error" message="El recurso solicitado no está disponible." />
    <a class="text-sm font-bold text-green-800 hover:underline" href="{{ route('productos.index') }}">Volver al catálogo</a>
</section>
@endsection
