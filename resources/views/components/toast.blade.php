@props(['type', 'message'])

<div class="toast toast--{{ $type }}" data-toast>
    <span class="toast__icon" aria-hidden="true">{{ $type === 'error' ? '!' : '✓' }}</span>
    <div class="toast__body" role="{{ $type === 'error' ? 'alert' : 'status' }}" aria-atomic="true">
        <p class="toast__title">{{ $message }}</p>
        {{ $slot }}
    </div>
    <button type="button" class="toast__dismiss" aria-label="Cerrar notificación" data-toast-dismiss hidden>
        <span aria-hidden="true">×</span>
    </button>
</div>
