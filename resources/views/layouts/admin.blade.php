@extends('layouts.base')

@section('body')
<body class="admin-shell">
<a class="skip-link" href="#contenido">Saltar al contenido</a>
<header class="site-header">
    <div class="site-width site-header__inner site-header__inner--admin">
        <x-brand-mark :panel="true" />
        <div class="site-header__actions">
            <a class="ui-text-link admin-public-link" href="{{ route('home') }}">Ver sitio <span aria-hidden="true">↗</span></a>
            <x-logout />
            <x-menu-toggle controls="admin-menu" />
        </div>
    </div>
</header>
@include('partials.flash')
<div class="site-width admin-layout">
    <aside class="admin-sidebar" id="admin-menu">
        <nav aria-label="Administración">
            <p class="admin-sidebar__label">Administración</p>
            @foreach (config('panel.rutas_panel') as $sectionKey => $sectionRoute)
                <a href="{{ route($sectionRoute) }}" @if (request()->routeIs(str_replace('.index', '.*', $sectionRoute))) aria-current="page" @endif>
                    {{ config('panel.secciones.'.$sectionKey) }}
                </a>
            @endforeach
        </nav>
    </aside>
    <main id="contenido" class="admin-content">
        @yield('content')
    </main>
</div>
<footer class="site-footer">
    <div class="site-width site-footer__inner">
        <small>&copy; {{ date('Y') }} City Farmac</small>
        <a class="ui-text-link" href="{{ route('home') }}">Ver sitio</a>
    </div>
</footer>
</body>
@endsection
