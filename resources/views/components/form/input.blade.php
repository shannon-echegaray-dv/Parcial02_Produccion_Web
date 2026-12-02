@props(['label', 'name', 'type' => 'text', 'value' => null])

<label class="form-field">
    {{ $label }}
    <input class="form-control" type="{{ $type }}" name="{{ $name }}"
        @unless ($type === 'password') value="{{ is_string($v = old($name, $value)) ? $v : '' }}" @endunless
        @error($name) aria-invalid="true" @enderror
        {{ $attributes }}>
    @error($name)<span class="form-error">{{ $message }}</span>@enderror
</label>
