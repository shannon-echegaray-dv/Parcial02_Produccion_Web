@props(['value'])

<span {{ $attributes->class(['inline-flex items-center gap-1.5 text-sm font-semibold text-gray-600']) }}>
    @if ($value === null)
        <span>Sin calificaciones</span>
    @else
        <span class="tracking-wide" aria-hidden="true">
            <span class="text-amber-600">{{ str_repeat('★', (int) round($value)) }}</span><span class="text-gray-400">{{ str_repeat('☆', 5 - (int) round($value)) }}</span>
        </span>
        <span>{{ number_format($value, 1, ',', '.') }} de 5</span>
    @endif
</span>
