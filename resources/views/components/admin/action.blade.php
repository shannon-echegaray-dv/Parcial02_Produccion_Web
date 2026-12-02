@props(['action', 'label', 'estado' => null])

<form method="post" action="{{ $action }}">
    @csrf
    @method('PUT')
    @if ($estado !== null)
        <input type="hidden" name="estado" value="{{ (int) $estado }}">
    @endif
    <button class="whitespace-nowrap rounded-lg border border-gray-200 px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50" type="submit">{{ $label }}</button>
</form>
