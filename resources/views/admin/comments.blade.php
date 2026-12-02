@extends('layouts.admin')

@section('title', 'Comentarios')

@section('content')
<section>
    <div class="mb-6">
        <h1 class="font-sans text-3xl font-bold text-gray-900">Comentarios</h1>
        <p class="mt-3 text-gray-600">Administrá los comentarios de los productos.</p>
    </div>

    <section class="rounded-xl border border-gray-200 bg-white">
        <form class="admin-filters" method="get" action="{{ route('admin.comentarios.index') }}" data-live-filter="admin-comment-results">
            <label class="filter-field">
                Producto
                <select class="filter-control" name="producto">
                    <option value="" @selected($selectedProductId === null)>Todos los productos</option>
                    @foreach ($allProducts as $product)
                        <option value="{{ $product->id }}" @selected($selectedProductId === $product->id)>{{ $product->nombre }}</option>
                    @endforeach
                </select>
            </label>
            <label class="filter-field">
                Estado
                <select class="filter-control" name="estado">
                    <option value="" @selected($selectedStatus === '')>Todos los estados</option>
                    <option value="activos" @selected($selectedStatus === 'activos')>Aprobados</option>
                    <option value="inactivos" @selected($selectedStatus === 'inactivos')>Pendientes</option>
                </select>
            </label>
            <x-admin.filter-actions :url="route('admin.comentarios.index')" />
            <p class="sr-only" role="status" data-filter-announcement></p>
        </form>
        @php($summary = $commentRows->total().' '.($commentRows->total() === 1 ? 'comentario' : 'comentarios'))
        <div id="admin-comment-results" data-filter-results data-summary="{{ $summary }}">
            <div class="flex items-center justify-between gap-3 border-b border-gray-200 px-5 py-4 sm:px-6">
                <h2 class="font-sans text-lg font-bold text-gray-900" tabindex="-1" data-filter-heading>Listado de comentarios</h2>
                <p class="text-sm text-gray-500">{{ $summary }}</p>
            </div>
            <div class="table-scroll">
                <table class="w-full min-w-[53rem] text-left text-sm">
                    <thead class="bg-gray-50 text-xs font-bold uppercase text-gray-500">
                        <tr>
                            <th class="px-4 py-3">Comentario</th>
                            <th class="px-4 py-3">Ranking</th>
                            <th class="px-4 py-3">Fecha</th>
                            <th class="px-4 py-3">Producto</th>
                            <th class="px-4 py-3">Estado</th>
                            <th class="px-4 py-3">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($commentRows as $comment)
                            <tr>
                                <td class="max-w-md px-4 py-4">
                                    <p class="font-semibold text-gray-900">{{ $comment->email }}</p>
                                    <p class="mt-1 whitespace-normal text-gray-600">{{ $comment->comentario }}</p>
                                </td>
                                <td class="px-4 py-4 font-semibold text-gray-700">{{ $comment->ranking }} / 5</td>
                                <td class="px-4 py-4 whitespace-nowrap text-gray-700">{{ $comment->created_at->format('d/m/Y') }}</td>
                                <td class="max-w-xs px-4 py-4 whitespace-normal text-gray-700">{{ $comment->producto->nombre }}</td>
                                <td class="px-4 py-4"><x-admin.status :active="$comment->aprobado" active-label="Aprobado" inactive-label="Pendiente" /></td>
                                <td class="px-4 py-4">
                                    <x-admin.action :action="route('admin.comentarios.estado', $comment->id)" :estado="!$comment->aprobado" :label="$comment->aprobado ? 'Pasar a pendiente' : 'Aprobar comentario'" :icon="$comment->aprobado ? 'pending' : 'approve'" :confirm="$comment->aprobado ? '¿Pasar el comentario a pendiente? Dejará de mostrarse en el producto.' : null" />
                                </td>
                            </tr>
                        @endforeach
                        @if ($commentRows->isEmpty())
                            <tr><td class="px-4 py-10 text-center text-gray-600" colspan="6">No hay comentarios para mostrar.</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
            {{ $commentRows->onEachSide(1)->links('components.admin.pagination') }}
        </div>
    </section>
</section>
@endsection
