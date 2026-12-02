@extends('layouts.public')

@section('title', 'Iniciar sesión')

@section('content')
<section class="py-12 sm:py-16">
    <div class="mx-auto w-full max-w-md px-6">
        <h1 class="page-title mb-8 text-center">Iniciar sesión</h1>

        <form class="space-y-5 rounded-xl border border-gray-200 bg-white p-5 sm:p-6" method="post" action="{{ route('login.store') }}">
            @csrf
            <x-form.input label="Email" name="email" type="email" autocomplete="email" maxlength="255" required />
            <x-form.input label="Contraseña" name="password" type="password" autocomplete="current-password" maxlength="72" required />
            <button class="ui-button ui-button--primary ui-button--full" type="submit">Ingresar</button>
            <p class="text-center text-sm text-gray-600">¿Todavía no tenés una cuenta? <a class="ui-text-link" href="{{ route('registro') }}">Registrate</a></p>
        </form>
    </div>
</section>
@endsection
