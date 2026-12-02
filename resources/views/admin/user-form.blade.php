@extends('layouts.admin')

@section('title', $formUser ? 'Modificar usuario' : 'Nuevo usuario')

@section('content')
<section>
    <div class="mb-6">
        <a class="ui-text-link" href="{{ route('admin.usuarios.index') }}">Volver al listado de usuarios</a>
        <h1 class="mt-3 font-sans text-3xl font-bold text-gray-900">{{ $formUser ? 'Modificar usuario' : 'Nuevo usuario' }}</h1>
        <p class="mt-3 text-gray-600">Completá los datos del usuario.</p>
    </div>

    <section class="max-w-2xl rounded-xl border border-gray-200 bg-white p-5 sm:p-6">
        <form class="space-y-5" method="post" action="{{ $formUser ? route('admin.usuarios.update', $formUser->id) : route('admin.usuarios.store') }}">
            @csrf
            @if ($formUser)
                @method('PUT')
            @endif
            <label class="form-field">
                Nombre
                <input class="form-control" type="text" name="nombre" value="{{ is_array(old('nombre')) ? '' : old('nombre', $formUser?->name) }}" maxlength="120" required>
            </label>
            <label class="form-field">
                Email
                <input class="form-control" type="email" name="email" value="{{ is_array(old('email')) ? '' : old('email', $formUser?->email) }}" maxlength="255" required>
            </label>
            <label class="form-field">
                Contraseña
                <input class="form-control" type="password" name="password" autocomplete="new-password" minlength="8" maxlength="72" @required(!$formUser)>
            </label>
            <label class="form-field">
                Confirmación de contraseña
                <input class="form-control" type="password" name="password_confirmation" autocomplete="new-password" minlength="8" maxlength="72" @required(!$formUser)>
            </label>
            <label class="form-field">
                Rol
                <select class="form-control" name="rol" required>
                    @foreach ($roles as $rol)
                        <option value="{{ $rol->value }}" @selected(old('rol', $formUser?->rol->value ?? 'usuario') === $rol->value)>{{ $rol->etiqueta() }}</option>
                    @endforeach
                </select>
            </label>
            <div class="flex flex-wrap items-center gap-3">
                <button class="ui-button ui-button--primary" type="submit">{{ $formUser ? 'Guardar cambios' : 'Guardar usuario' }}</button>
                <a class="ui-text-link" href="{{ route('admin.usuarios.index') }}">Cancelar</a>
            </div>
        </form>
    </section>
</section>
@endsection
