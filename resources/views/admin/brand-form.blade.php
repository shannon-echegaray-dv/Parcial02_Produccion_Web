@extends('layouts.admin')

@section('title', $brand ? 'Modificar marca' : 'Nueva marca')

@section('content')
<section>
    <div class="mb-6">
        <a class="ui-text-link" href="{{ route('admin.marcas.index') }}">Volver al listado de marcas</a>
        <h1 class="mt-3 font-sans text-3xl font-bold text-gray-900">{{ $brand ? 'Modificar marca' : 'Nueva marca' }}</h1>
        <p class="mt-3 text-gray-600">Completá el nombre de la marca.</p>
    </div>

    <section class="max-w-2xl rounded-xl border border-gray-200 bg-white p-5 sm:p-6">
        <form class="space-y-5" method="post" action="{{ $brand ? route('admin.marcas.update', $brand->id) : route('admin.marcas.store') }}">
            @csrf
            @if ($brand)
                @method('PUT')
            @endif
            <label class="form-field">
                Nombre
                <input class="form-control" type="text" name="nombre" value="{{ is_array(old('nombre')) ? '' : old('nombre', $brand?->nombre) }}" maxlength="120" required>
            </label>
            <div class="flex flex-wrap items-center gap-3">
                <button class="ui-button ui-button--primary" type="submit">{{ $brand ? 'Guardar cambios' : 'Guardar marca' }}</button>
                <a class="ui-text-link" href="{{ route('admin.marcas.index') }}">Cancelar</a>
            </div>
        </form>
    </section>
</section>
@endsection
