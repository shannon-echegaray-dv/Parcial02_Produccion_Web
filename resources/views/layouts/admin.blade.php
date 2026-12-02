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
                @continue($sectionKey !== 'home' && ! auth()->user()->can('seccion', $sectionKey))
                <a href="{{ route($sectionRoute) }}" @if (request()->routeIs(str_replace('.index', '.*', $sectionRoute))) aria-current="page" @endif>
                    <x-admin.icon :name="$sectionKey" class="h-[1.1rem] w-[1.1rem] shrink-0" />
                    <span>{{ config('panel.secciones.'.$sectionKey) }}</span>
                    @if ($sectionKey === 'comments' && $pendientes > 0)
                        <span class="nav-badge" aria-label="{{ $pendientes }} pendientes">{{ $pendientes }}</span>
                    @endif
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
<dialog class="confirm-dialog" id="confirm-dialog" aria-labelledby="confirm-title">
    <form method="dialog">
        <h2 id="confirm-title">Confirmar acción</h2>
        <p data-confirm-message></p>
        <div class="confirm-dialog__actions">
            <button class="ui-button ui-button--outline" value="cancel">Cancelar</button>
            <button class="ui-button ui-button--primary" value="ok">Confirmar</button>
        </div>
    </form>
</dialog>
</body>
@endsection
