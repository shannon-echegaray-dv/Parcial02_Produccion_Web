@props(['action', 'label', 'estado' => null, 'icon' => null, 'confirm' => null, 'danger' => false])

{{-- Botón de acción con ícono y etiqueta accesible. Con $confirm pide confirmación antes de enviar. --}}
<form method="post" action="{{ $action }}" @if ($confirm) data-confirm="{{ $confirm }}" @endif>
    @csrf
    @method('PUT')
    @if ($estado !== null)
        <input type="hidden" name="estado" value="{{ (int) $estado }}">
    @endif
    <button @class(['icon-button', 'icon-button--danger' => $danger]) type="submit" title="{{ $label }}" aria-label="{{ $label }}">
        @if ($icon)
            <x-admin.icon :name="$icon" />
        @else
            {{ $label }}
        @endif
    </button>
</form>
