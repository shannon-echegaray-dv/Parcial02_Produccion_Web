@extends('layouts.admin')

@section('title', 'Perfiles')

@section('content')
<section>
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="font-sans text-3xl font-bold text-gray-900">Perfiles</h1>
            <p class="mt-3 text-gray-600">Definí a qué secciones del panel accede cada perfil.</p>
        </div>
        <a class="ui-button ui-button--primary" href="{{ route('admin.perfiles.create') }}">
            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
            </svg>
            Nuevo perfil
        </a>
    </div>

    <section class="rounded-xl border border-gray-200 bg-white">
        <div class="flex items-center justify-between gap-3 border-b border-gray-200 px-5 py-4 sm:px-6">
            <h2 class="font-sans text-lg font-bold text-gray-900">Listado de perfiles</h2>
            <p class="text-sm text-gray-500">{{ $profiles->total() }} {{ $profiles->total() === 1 ? 'perfil' : 'perfiles' }}</p>
        </div>
        <div class="table-scroll">
            <table class="w-full min-w-[44rem] text-left text-sm">
                <thead class="bg-gray-50 text-xs font-bold uppercase text-gray-500">
                    <tr>
                        <th class="px-4 py-3">Perfil</th>
                        <th class="px-4 py-3">Secciones</th>
                        <th class="px-4 py-3">Usuarios</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($profiles as $profile)
                        <tr @class(['row-inactive' => ! $profile->activo])>
                            <td class="px-4 py-4 font-semibold text-gray-900">{{ $profile->nombre }}</td>
                            <td class="px-4 py-4 whitespace-normal text-gray-700">
                                {{ collect($profile->secciones)->map(fn ($clave) => $sections[$clave] ?? $clave)->implode(', ') ?: 'Sin acceso al panel' }}
                            </td>
                            <td class="px-4 py-4 text-gray-700">{{ $profile->usuarios_count }}</td>
                            <td class="px-4 py-4"><x-admin.status :active="$profile->activo" /></td>
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-2">
                                    <a class="icon-button" href="{{ route('admin.perfiles.edit', $profile->id) }}" aria-label="Modificar perfil" title="Modificar perfil">
                                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487a2.1 2.1 0 0 1 2.97 2.97L8.25 19.036 4.5 19.5l.464-3.75L16.862 4.487Z" />
                                        </svg>
                                    </a>
                                    <x-admin.action :action="route('admin.perfiles.estado', $profile->id)" :estado="!$profile->activo" :label="$profile->activo ? 'Inactivar perfil' : 'Activar perfil'" :icon="$profile->activo ? 'off' : 'on'" :danger="$profile->activo" :confirm="$profile->activo ? '¿Inactivar el perfil «'.$profile->nombre.'»? Los usuarios con este perfil ('.$profile->usuarios_count.') perderán el acceso al panel.' : null" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="px-4 py-10 text-center text-gray-600" colspan="5">No hay perfiles para mostrar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $profiles->onEachSide(1)->links('components.admin.pagination') }}
    </section>
</section>
@endsection
