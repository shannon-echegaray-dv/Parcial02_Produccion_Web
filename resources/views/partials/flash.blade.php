@if (session('success'))
    <x-alert type="success" :message="session('success')" />
@endif

@if ($errors->any())
    <x-alert type="error" message="Revisá los datos del formulario.">
        <ul class="mt-2 list-disc space-y-1 pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </x-alert>
@endif
