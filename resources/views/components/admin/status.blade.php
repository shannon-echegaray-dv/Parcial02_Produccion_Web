@props(['active', 'activeLabel' => 'Activo', 'inactiveLabel' => 'Inactivo'])

<span @class([
    'inline-block whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold',
    'bg-green-50 text-green-800' => $active,
    'bg-gray-100 text-gray-700' => !$active,
])>{{ $active ? $activeLabel : $inactiveLabel }}</span>
