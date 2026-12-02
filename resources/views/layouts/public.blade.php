@extends('layouts.base')

@section('body')
<body class="public-shell">
<a class="skip-link" href="#contenido">Saltar al contenido</a>
<header class="site-header">
    <div class="site-width site-header__inner">
        <x-brand-mark />
        <nav class="site-nav" id="main-menu" aria-label="Navegación principal">
            <a href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>Inicio</a>
            <a href="{{ route('productos.index') }}" @if (request()->routeIs('productos.*')) aria-current="page" @endif>Productos</a>
            <a href="{{ route('contacto') }}" @if (request()->routeIs('contacto')) aria-current="page" @endif>Contactanos</a>
            @can('administrar')
                <a href="{{ route('admin.dashboard') }}">Panel de admin</a>
            @endcan
        </nav>
        <div class="site-header__actions">
            <form class="site-search" action="{{ route('productos.index') }}" method="get" role="search">
                <label class="sr-only" for="header-search">Buscar productos</label>
                <input id="header-search" class="site-search__input" type="search" name="buscar" placeholder="Buscar productos" maxlength="100">
            </form>
            @auth
                <x-logout />
            @else
                <a class="ui-button ui-button--outline" href="{{ route('login') }}">Ingresar</a>
            @endauth
            <x-menu-toggle controls="main-menu" />
        </div>
    </div>
</header>
@include('partials.flash')
<main id="contenido" class="flex-1">
    @yield('content')
</main>
<footer class="site-footer">
    <div class="site-width site-footer__inner">
        <x-brand-mark />
        <nav aria-label="Enlaces del pie">
            <a href="{{ route('productos.index') }}">Productos</a>
            <a href="{{ route('contacto') }}">Contactanos</a>
            @can('administrar')
                <a href="{{ route('admin.dashboard') }}">Administración</a>
            @endcan
        </nav>
        <small>&copy; {{ date('Y') }} City Farmac</small>
    </div>
</footer>
</body>
@endsection
