@extends('layouts.admin')

@section('title', 'Panel de administración')

@section('content')
<section>
    <h1 class="mb-6 text-3xl font-bold text-gray-900">Panel de administración</h1>
    <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
        @foreach (config('catalogo.rutas_panel') as $sectionKey => $sectionRoute)
            @if ($sectionRoute !== 'admin.dashboard')
                <a class="rounded-xl border border-gray-200 bg-white px-5 py-4 font-semibold text-green-800 hover:border-green-300 hover:bg-green-50" href="{{ route($sectionRoute) }}">
                    {{ config('catalogo.secciones.'.$sectionKey) }}
                </a>
            @endif
        @endforeach
    </div>
</section>
@endsection
