@extends('layouts.admin')

@section('title', $profile ? 'Modificar perfil' : 'Nuevo perfil')

@section('content')
<section>
    <div class="mb-6">
        <a class="ui-text-link" href="{{ route('admin.perfiles.index') }}">Volver al listado de perfiles</a>
        <h1 class="mt-3 font-sans text-3xl font-bold text-gray-900">{{ $profile ? 'Modificar perfil' : 'Nuevo perfil' }}</h1>
        <p class="mt-3 text-gray-600">Indicá el nombre y las secciones del panel a las que tiene acceso. Los usuarios con este perfil solo verán esas secciones.</p>
    </div>

    <section class="max-w-2xl rounded-xl border border-gray-200 bg-white p-5 sm:p-6">
        <form class="space-y-5" method="post" action="{{ $profile ? route('admin.perfiles.update', $profile->id) : route('admin.perfiles.store') }}">
            @csrf
            @if ($profile)
                @method('PUT')
            @endif
            <x-form.input label="Nombre del perfil" name="nombre" :value="$profile?->nombre" maxlength="120" required />
            @php($marcadas = (array) old('secciones', $profile?->secciones->pluck('clave')->all() ?? []))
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
                @error('secciones')<p class="form-error">{{ $message }}</p>@enderror
                @error('secciones.*')<p class="form-error">{{ $message }}</p>@enderror
            </fieldset>
            <div class="flex flex-wrap items-center gap-3">
                <button class="ui-button ui-button--primary" type="submit">{{ $profile ? 'Guardar cambios' : 'Guardar perfil' }}</button>
                <a class="ui-text-link" href="{{ route('admin.perfiles.index') }}">Cancelar</a>
            </div>
        </form>
    </section>
</section>
@endsection
