@extends('layouts.admin')

@section('title', 'Comentarios')

@section('content')
<section>
    <div class="mb-6">
        <h1 class="font-sans text-3xl font-bold text-gray-900">Comentarios</h1>
        <p class="mt-3 text-gray-600">Administrá los comentarios de los productos.</p>
    </div>

    <section class="rounded-xl border border-gray-200 bg-white">
        <form class="flex flex-wrap items-end gap-3 border-b border-gray-200 px-5 py-4 sm:px-6" method="get" action="{{ route('admin.comentarios.index') }}">
            <label class="block text-sm font-semibold text-gray-700">
                Filtrar por producto
                <select class="mt-2 block w-full rounded-lg border border-gray-300 bg-white p-2 font-normal text-gray-800" name="producto">
                    <option value="" @selected($selectedProductId === null)>Todos los productos</option>
                    @foreach ($allProducts as $product)
                        <option value="{{ $product->id }}" @selected($selectedProductId === $product->id)>{{ $product->nombre }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block text-sm font-semibold text-gray-700">
                Filtrar por estado
                <select class="mt-2 block w-full rounded-lg border border-gray-300 bg-white p-2 font-normal text-gray-800" name="estado">
                    <option value="" @selected($selectedStatus === '')>Todos los estados</option>
                    <option value="activos" @selected($selectedStatus === 'activos')>Activos</option>
                    <option value="inactivos" @selected($selectedStatus === 'inactivos')>Inactivos</option>
                </select>
            </label>
            <button class="rounded-lg border border-green-200 px-3 py-2 text-sm font-semibold text-green-800 hover:bg-green-50" type="submit">Filtrar</button>
        </form>

        <div class="flex items-center justify-between gap-3 border-b border-gray-200 px-5 py-4 sm:px-6">
            <h2 class="font-sans text-lg font-bold text-gray-900">Listado de comentarios</h2>
            <p class="text-sm text-gray-500">{{ count($commentRows) }} comentarios</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[60rem] text-left text-sm">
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
                                <p class="font-semibold text-gray-900">{{ $comment->autor ?? 'Cliente' }}</p>
                                <p class="mt-1 whitespace-normal text-gray-600">{{ $comment->comentario }}</p>
                            </td>
                            <td class="px-4 py-4 font-semibold text-gray-700">{{ $comment->ranking }} / 5</td>
                            <td class="px-4 py-4 whitespace-nowrap text-gray-700">{{ $comment->created_at->format('d/m/Y') }}</td>
                            <td class="max-w-xs px-4 py-4 whitespace-normal text-gray-700">{{ $comment->producto->nombre }}</td>
                            <td class="px-4 py-4"><x-admin.status :active="$comment->aprobado" active-label="Aprobado" inactive-label="Pendiente" /></td>
                            <td class="px-4 py-4">
                                <x-admin.action :action="route('admin.comentarios.estado', $comment->id)" :estado="!$comment->aprobado" :label="$comment->aprobado ? 'Desaprobar' : 'Aprobar'" />
                            </td>
                        </tr>
                    @endforeach
                    @if ($commentRows->isEmpty())
                        <tr><td class="px-4 py-10 text-center text-gray-600" colspan="6">No hay comentarios para mostrar.</td></tr>
                    @endif
                </tbody>
            </table>
        </div>
    </section>
</section>
@endsection
