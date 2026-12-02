@extends('layouts.public')

@section('title', 'Iniciar sesión')

@section('content')
<section class="py-12 sm:py-16">
    <div class="mx-auto w-full max-w-md px-6">
        <div class="mb-8 text-center">
            <h1 class="font-sans text-3xl font-bold text-gray-900">Iniciar sesión</h1>
        </div>

        <form class="space-y-5 rounded-xl border border-gray-200 bg-white p-5 sm:p-6" method="post" action="{{ route('login.store') }}">
            @csrf
            <label class="block text-sm font-semibold text-gray-700">
                Email
                <input class="mt-2 block w-full rounded-lg border border-gray-300 p-2 font-normal text-gray-800" type="email" name="email" value="{{ is_string(old('email')) ? old('email') : '' }}" autocomplete="email" maxlength="255" required>
            </label>
            <label class="block text-sm font-semibold text-gray-700">
                Contraseña
                <input class="mt-2 block w-full rounded-lg border border-gray-300 p-2 font-normal text-gray-800" type="password" name="password" autocomplete="current-password" maxlength="72" required>
            </label>
            <button class="w-full rounded-lg bg-green-700 p-2 text-sm font-bold text-white hover:bg-green-800" type="submit">Ingresar</button>
            <p class="text-center text-sm text-gray-600">¿Todavía no tenés una cuenta? <a class="font-semibold text-green-800 hover:underline" href="{{ route('registro') }}">Registrate</a></p>
        </form>
    </div>
</section>
@endsection
