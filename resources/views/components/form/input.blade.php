@props(['label', 'name', 'type' => 'text', 'value' => null, 'hint' => null, 'wrapper' => null])

<label {{ (new Illuminate\View\ComponentAttributeBag)->class(['form-field', $wrapper]) }}>
    {{ $label }}
    <input class="form-control" type="{{ $type }}" name="{{ $name }}"
        @unless (in_array($type, ['password', 'file'], true)) value="{{ is_string($v = old($name, $value)) ? $v : '' }}" @endunless
        @error($name) aria-invalid="true" @enderror
        @if ($hint) aria-describedby="hint-{{ $name }}" @endif
        {{ $attributes }}>
    @if ($hint)<span id="hint-{{ $name }}" class="form-hint">{{ $hint }}</span>@endif
    @error($name)<span class="form-error">{{ $message }}</span>@enderror
</label>
