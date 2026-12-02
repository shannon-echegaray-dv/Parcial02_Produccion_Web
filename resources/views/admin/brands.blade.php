@extends('layouts.admin')

@section('title', 'Marcas')

@section('content')
<section>
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="font-sans text-3xl font-bold text-gray-900">Marcas</h1>
            <p class="mt-3 text-gray-600">Consultá y administrá las marcas del catálogo.</p>
        </div>
        <a class="ui-button ui-button--primary" href="{{ route('admin.marcas.create') }}">
            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
            </svg>
            Nueva marca
        </a>
    </div>

    <section class="rounded-xl border border-gray-200 bg-white">
        <form class="admin-filters" action="{{ route('admin.marcas.index') }}" method="get" data-live-filter="admin-brand-results">
            <label class="filter-field">
                Buscar
                <input class="filter-control" type="search" name="buscar" value="{{ $search }}" placeholder="Nombre de la marca" maxlength="100" data-filter-search>
            </label>
            <label class="filter-field">
                Estado
                <select class="filter-control" name="estado">
                    <option value="">Todos los estados</option>
                    <option value="activas" @selected($selectedStatus === 'activas')>Activas</option>
                    <option value="inactivas" @selected($selectedStatus === 'inactivas')>Inactivas</option>
                </select>
            </label>
            <x-admin.filter-actions :url="route('admin.marcas.index')" />
            <p class="sr-only" role="status" data-filter-announcement></p>
        </form>
        @php($summary = $brands->total().' '.($brands->total() === 1 ? 'marca' : 'marcas'))
        <div id="admin-brand-results" data-filter-results data-summary="{{ $summary }}">
            <div class="flex items-center justify-between gap-3 border-b border-gray-200 px-5 py-4 sm:px-6">
                <h2 class="font-sans text-lg font-bold text-gray-900" tabindex="-1" data-filter-heading>Listado de marcas</h2>
                <p class="text-sm text-gray-500">{{ $summary }}</p>
            </div>
            <div class="table-scroll">
                <table class="w-full min-w-[32rem] text-left text-sm">
                    <thead class="bg-gray-50 text-xs font-bold uppercase text-gray-500">
                        <tr>
                            <th class="px-4 py-3">Nombre</th>
                            <th class="px-4 py-3">Estado</th>
                            <th class="px-4 py-3">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($brands as $brand)
                            <tr @class(['row-inactive' => ! $brand->activo])>
                                <td class="px-4 py-4 font-semibold text-gray-900">{{ $brand->nombre }}</td>
                                <td class="px-4 py-4"><x-admin.status :active="$brand->activo" active-label="Activa" inactive-label="Inactiva" /></td>
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-2">
                                        <a class="icon-button" href="{{ route('admin.marcas.edit', $brand->id) }}" aria-label="Modificar marca" title="Modificar marca">
                                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487a2.1 2.1 0 0 1 2.97 2.97L8.25 19.036 4.5 19.5l.464-3.75L16.862 4.487Z" />
                                            </svg>
                                        </a>
                                        <x-admin.action :action="route('admin.marcas.estado', $brand->id)" :estado="!$brand->activo" :label="$brand->activo ? 'Inactivar marca' : 'Activar marca'" :icon="$brand->activo ? 'off' : 'on'" :danger="$brand->activo" :confirm="$brand->activo ? '¿Inactivar la marca «'.$brand->nombre.'»? Sus productos dejarán de verse en el sitio.' : null" />
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        @if ($brands->isEmpty())
                            <tr><td class="px-4 py-10 text-center text-gray-600" colspan="3">No hay marcas para mostrar.</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
            {{ $brands->onEachSide(1)->links('components.admin.pagination') }}
        </div>
    </section>
</section>
@endsection
