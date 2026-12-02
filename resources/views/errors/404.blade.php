@extends('layouts.public')

@section('title', 'Página no encontrada')

@section('content')
<section class="site-width py-12 sm:py-16">
    <h1 class="page-title">Página no encontrada</h1>
    <x-alert type="error" message="El recurso solicitado no está disponible." />
    <a class="ui-text-link" href="{{ route('productos.index') }}">Volver al catálogo</a>
</section>
@endsection
