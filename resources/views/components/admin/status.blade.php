@props(['active', 'activeLabel' => 'Activo', 'inactiveLabel' => 'Inactivo'])

<span @class([
    'inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold',
    'bg-green-50 text-green-800' => $active,
    'bg-gray-100 text-gray-700' => !$active,
])>
    <span @class(['h-1.5 w-1.5 rounded-full', 'bg-green-600' => $active, 'bg-gray-400' => !$active]) aria-hidden="true"></span>
    {{ $active ? $activeLabel : $inactiveLabel }}
</span>
