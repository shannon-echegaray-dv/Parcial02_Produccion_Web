@props(['type' => 'success', 'message'])

{{-- Aviso fijo en la página (no se descarta solo); mismo aspecto que x-toast. --}}
<div class="toast toast--{{ $type }}" role="{{ $type === 'error' ? 'alert' : 'status' }}">
    <span class="toast__icon" aria-hidden="true">{{ $type === 'error' ? '!' : '✓' }}</span>
    <div class="toast__body">
        <p class="toast__title">{{ $message }}</p>
        {{ $slot }}
    </div>
</div>
