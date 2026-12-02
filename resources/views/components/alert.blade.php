@props(['type' => 'success', 'message'])

<div role="{{ $type === 'error' ? 'alert' : 'status' }}"
    @class([
        'my-4 rounded-lg border px-4 py-3 text-sm',
        'border-green-200 bg-green-50 text-green-900' => $type === 'success',
        'border-red-200 bg-red-50 text-red-900' => $type === 'error',
    ])>
    <p class="font-semibold">{{ $message }}</p>
    {{ $slot }}
</div>
