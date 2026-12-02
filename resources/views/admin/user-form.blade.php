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
            <x-form.input label="Nombre" name="nombre" :value="$formUser?->name" maxlength="120" required />
            <x-form.input label="Email" name="email" type="email" :value="$formUser?->email" maxlength="255" required />
            <x-form.input label="Contraseña" name="password" type="password" autocomplete="new-password" minlength="8" maxlength="72" :required="! $formUser" />
            <x-form.input label="Confirmación de contraseña" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" maxlength="72" :required="! $formUser" />
            <x-form.select label="Perfil" name="perfil_id" :options="$profiles->prepend('Sin acceso al panel', '')" :value="$formUser?->perfil_id" hint="El perfil define a qué secciones del panel puede entrar." />
            <div class="flex flex-wrap items-center gap-3">
                <button class="ui-button ui-button--primary" type="submit">{{ $formUser ? 'Guardar cambios' : 'Guardar usuario' }}</button>
                <a class="ui-text-link" href="{{ route('admin.usuarios.index') }}">Cancelar</a>
            </div>
        </form>
    </section>
</section>
@endsection
