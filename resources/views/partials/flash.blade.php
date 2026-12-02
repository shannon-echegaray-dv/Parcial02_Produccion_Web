@if (session('success') || session('error') || $errors->any())
    <div class="toast-stack" role="region" aria-label="Notificaciones">
        @if (session('success'))
            <x-toast type="success" :message="session('success')" />
        @endif

        @if (session('error'))
            <x-toast type="error" :message="session('error')" />
        @endif

        @if ($errors->any())
            <x-toast type="error" message="Revisá los datos del formulario.">
                <ul class="toast__details">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </x-toast>
        @endif
    </div>
@endif
