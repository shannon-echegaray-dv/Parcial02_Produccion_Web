@extends('layouts.admin')

@section('title', $profile ? 'Modificar perfil' : 'Nuevo perfil')

@section('content')
<section>
    <div class="mb-6">
        <a class="text-sm font-semibold text-green-800 hover:underline" href="{{ route('admin.perfiles.index') }}">Volver al listado de perfiles</a>
        <h1 class="mt-3 font-sans text-3xl font-bold text-gray-900">{{ $profile ? 'Modificar perfil' : 'Nuevo perfil' }}</h1>
        <p class="mt-3 text-gray-600">Indicá el nombre y las secciones del panel a las que tiene acceso.</p>
    </div>

    <section class="max-w-2xl rounded-xl border border-gray-200 bg-white p-5 sm:p-6">
        <form class="space-y-5" method="post" action="{{ $profile ? route('admin.perfiles.update', $profile->id) : route('admin.perfiles.store') }}">
            @csrf
            @if ($profile)
                @method('PUT')
            @endif
            <label class="block text-sm font-semibold text-gray-700">
                Nombre del perfil
                <input class="mt-2 block w-full rounded-lg border border-gray-300 p-2 font-normal text-gray-800" type="text" name="nombre" value="{{ is_array(old('nombre')) ? '' : old('nombre', $profile?->nombre) }}" maxlength="120" required>
            </label>
            @php($marcadas = (array) old('secciones', $profile?->secciones ?? []))
            <fieldset>
                <legend class="text-sm font-semibold text-gray-700">Secciones con acceso</legend>
                <div class="mt-3 grid gap-3 sm:grid-cols-2">
                    @foreach ($sections as $clave => $nombre)
                        <label class="flex items-center gap-3 rounded-lg border border-gray-200 p-3 text-sm font-medium text-gray-800">
                            <input class="h-4 w-4 accent-green-700" type="checkbox" name="secciones[]" value="{{ $clave }}" @checked(in_array($clave, $marcadas, true))>
                            {{ $nombre }}
                        </label>
                    @endforeach
                </div>
            </fieldset>
            <div class="flex flex-wrap items-center gap-3">
                <button class="rounded-lg bg-green-700 p-2 text-sm font-bold text-white hover:bg-green-800" type="submit">{{ $profile ? 'Guardar cambios' : 'Guardar perfil' }}</button>
                <a class="text-sm font-semibold text-green-800 hover:underline" href="{{ route('admin.perfiles.index') }}">Cancelar</a>
            </div>
        </form>
    </section>
</section>
@endsection
