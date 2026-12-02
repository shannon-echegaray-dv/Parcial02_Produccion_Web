@extends('layouts.public')

@section('title', 'Contactanos')

@section('content')
<section class="py-12 sm:py-16">
    <div class="site-width">
        <h1 class="page-title mb-8">Contactanos</h1>

        <form class="max-w-2xl space-y-5 rounded-xl border border-gray-200 bg-white p-5 sm:p-6" method="post" action="{{ route('contacto.store') }}">
            @csrf
            <div class="grid gap-5 sm:grid-cols-2">
                <x-form.input label="Nombre y apellido" name="nombre" autocomplete="name" maxlength="255" required />
                <x-form.input label="Email" name="email" type="email" autocomplete="email" maxlength="255" required />
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <x-form.input label="Teléfono" name="telefono" type="tel" autocomplete="tel" maxlength="30" required />
                <x-form.select label="Área de la empresa" name="area" :options="array_combine($contactAreas, $contactAreas)" placeholder="Seleccioná un área" required />
            </div>
            <x-form.textarea label="Comentario" name="comentario" rows="5" maxlength="2000" required />
            <button class="ui-button ui-button--primary" type="submit">Enviar consulta</button>
        </form>
    </div>
</section>
@endsection
