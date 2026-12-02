@extends('layouts.public')

@section('title', 'Crear una cuenta')

@section('content')
<section class="py-12 sm:py-16">
    <div class="mx-auto w-full max-w-md px-6">
        <div class="mb-8 text-center">
            <h1 class="page-title">Crear una cuenta</h1>
            <p class="mt-3 text-gray-600">Completá tus datos para registrarte.</p>
        </div>

        <form class="space-y-5 rounded-xl border border-gray-200 bg-white p-5 sm:p-6" method="post" action="{{ route('registro.store') }}">
            @csrf
            <x-form.input label="Nombre" name="nombre" autocomplete="name" maxlength="120" required />
            <x-form.input label="Email" name="email" type="email" autocomplete="email" maxlength="255" required />
            <x-form.input label="Contraseña" name="password" type="password" autocomplete="new-password" minlength="8" maxlength="72" required />
            <x-form.input label="Confirmación de contraseña" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" maxlength="72" required />
            <button class="ui-button ui-button--primary ui-button--full" type="submit">Registrarme</button>
            <p class="text-center text-sm text-gray-600">¿Ya tenés una cuenta? <a class="ui-text-link" href="{{ route('login') }}">Iniciá sesión</a></p>
        </form>
    </div>
</section>
@endsection
