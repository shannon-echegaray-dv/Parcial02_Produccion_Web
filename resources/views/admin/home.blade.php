@extends('layouts.admin')

@section('title', 'Panel de administración')

@section('content')
<section>
    <header class="admin-home__intro">
        <div>
            <h1>Panel de administración</h1>
            <p>{{ $pendientes }} {{ $pendientes === 1 ? 'comentario pendiente' : 'comentarios pendientes' }} de moderación.</p>
        </div>
        <a class="ui-button ui-button--primary" href="{{ route('admin.comentarios.index', ['estado' => 'inactivos']) }}">
            Revisar comentarios <span aria-hidden="true">→</span>
        </a>
    </header>

    <div class="admin-home__grid">
        @foreach (config('panel.rutas_panel') as $sectionKey => $sectionRoute)
            @if ($sectionRoute !== 'admin.dashboard')
                <a href="{{ route($sectionRoute) }}">
                    {{ config('panel.secciones.'.$sectionKey) }}
                    <span aria-hidden="true">→</span>
                </a>
            @endif
        @endforeach
    </div>
</section>
@endsection
