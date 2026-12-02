@extends('layouts.admin')

@section('title', 'Usuarios')

@section('content')
<section>
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="font-sans text-3xl font-bold text-gray-900">Usuarios</h1>
            <p class="mt-3 text-gray-600">Consultá y administrá las cuentas de City Farmac.</p>
        </div>
        <a class="ui-button ui-button--primary" href="{{ route('admin.usuarios.create') }}">
            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
            </svg>
            Nuevo usuario
        </a>
    </div>

    <section class="rounded-xl border border-gray-200 bg-white">
        <form class="admin-filters" action="{{ route('admin.usuarios.index') }}" method="get" data-live-filter="admin-user-results">
            <label class="filter-field">
                Buscar
                <input class="filter-control" type="search" name="buscar" value="{{ $search }}" placeholder="Nombre o correo" maxlength="100" data-filter-search>
            </label>
            <label class="filter-field">
                Perfil
                <select class="filter-control" name="perfil">
                    <option value="">Todos los perfiles</option>
                    <option value="sin" @selected($selectedProfile === 'sin')>Sin acceso al panel</option>
                    @foreach ($profiles as $profile)
                        <option value="{{ $profile->id }}" @selected($selectedProfile === (string) $profile->id)>{{ $profile->nombre }}</option>
                    @endforeach
                </select>
            </label>
            <label class="filter-field">
                Estado
                <select class="filter-control" name="estado">
                    <option value="">Todos los estados</option>
                    <option value="activos" @selected($selectedStatus === 'activos')>Activos</option>
                    <option value="inactivos" @selected($selectedStatus === 'inactivos')>Inactivos</option>
                </select>
            </label>
            <x-admin.filter-actions :url="route('admin.usuarios.index')" />
            <p class="sr-only" role="status" data-filter-announcement></p>
        </form>
        @php($summary = $users->total().' '.($users->total() === 1 ? 'usuario' : 'usuarios'))
        <div id="admin-user-results" data-filter-results data-summary="{{ $summary }}">
            <div class="flex items-center justify-between gap-3 border-b border-gray-200 px-5 py-4 sm:px-6">
                <h2 class="font-sans text-lg font-bold text-gray-900" tabindex="-1" data-filter-heading>Listado de usuarios</h2>
                <p class="text-sm text-gray-500">{{ $summary }}</p>
            </div>
            <div class="table-scroll">
                <table class="w-full min-w-[48rem] text-left text-sm">
                    <thead class="bg-gray-50 text-xs font-bold uppercase text-gray-500">
                        <tr>
                            <th class="px-4 py-3">Nombre</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Perfil</th>
                            <th class="px-4 py-3">Estado</th>
                            <th class="px-4 py-3">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($users as $user)
                            <tr @class(['row-inactive' => ! $user->activo])>
                                <td class="px-4 py-4 font-semibold text-gray-900">{{ $user->name }}</td>
                                <td class="px-4 py-4 text-gray-700">{{ $user->email }}</td>
                                <td class="px-4 py-4 text-gray-700">{{ $user->perfil?->nombre ?? 'Sin acceso al panel' }}</td>
                                <td class="px-4 py-4"><x-admin.status :active="$user->activo" /></td>
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-2">
                                        <a class="icon-button" href="{{ route('admin.usuarios.edit', $user->id) }}" aria-label="Modificar usuario" title="Modificar usuario">
                                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487a2.1 2.1 0 0 1 2.97 2.97L8.25 19.036 4.5 19.5l.464-3.75L16.862 4.487Z" />
                                            </svg>
                                        </a>
                                        @unless ($user->is(auth()->user()))
                                            <x-admin.action :action="route('admin.usuarios.estado', $user->id)" :estado="!$user->activo" :label="$user->activo ? 'Inactivar usuario' : 'Activar usuario'" :icon="$user->activo ? 'off' : 'on'" :danger="$user->activo" :confirm="$user->activo ? '¿Inactivar a «'.$user->name.'»? No podrá iniciar sesión.' : null" />
                                        @endunless
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        @if ($users->isEmpty())
                            <tr><td class="px-4 py-10 text-center text-gray-600" colspan="5">No hay usuarios para mostrar.</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
            {{ $users->onEachSide(1)->links('components.admin.pagination') }}
        </div>
    </section>
</section>
@endsection
