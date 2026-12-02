@extends('layouts.base')

@section('body')
<body class="flex min-h-screen flex-col bg-gray-50 font-sans text-gray-900 antialiased">
<a class="absolute left-4 top-0 z-50 -translate-y-full rounded-lg border-2 border-green-700 bg-white px-4 py-2 text-green-800 focus:translate-y-3" href="#contenido">Saltar al contenido</a>
<header class="border-b border-gray-200 bg-white">
    <div class="mx-auto flex w-full max-w-[100rem] items-center justify-between gap-6 px-6 py-4">
        <a class="font-sans text-lg font-semibold text-gray-800" href="{{ route('admin.dashboard') }}">city <strong class="font-extrabold text-green-700">farmac</strong> <span class="text-sm font-medium text-gray-500">Panel</span></a>
        <a class="text-sm font-semibold text-green-800 hover:underline" href="{{ route('home') }}">Ver sitio</a>
    </div>
</header>
<div class="mx-auto grid w-full max-w-[100rem] flex-1 gap-6 px-6 py-6 lg:grid-cols-4">
    <aside>
        <nav aria-label="Administración" class="rounded-xl border border-gray-200 bg-white p-3">
            <p class="px-3 py-2 text-xs font-bold uppercase text-gray-500">Administración</p>
            <div class="grid grid-cols-2 gap-1 sm:grid-cols-3 lg:grid-cols-1">
                @foreach (config('catalogo.rutas_panel') as $sectionKey => $sectionRoute)
                    <a class="block rounded-lg px-3 py-2 text-sm font-semibold {{ request()->routeIs(str_replace('.index', '.*', $sectionRoute)) ? 'bg-green-50 text-green-800' : 'text-gray-700 hover:bg-gray-50' }}" href="{{ route($sectionRoute) }}">{{ config('catalogo.secciones.'.$sectionKey) }}</a>
                @endforeach
            </div>
        </nav>
    </aside>
    <main id="contenido" class="min-w-0 lg:col-span-3">
        @include('partials.flash')
        @yield('content')
    </main>
</div>
<footer class="border-t border-gray-200 bg-white py-5">
    <p class="text-center text-xs text-gray-500">&copy; {{ date('Y') }} City Farmac. Panel de administración.</p>
</footer>
</body>
@endsection
