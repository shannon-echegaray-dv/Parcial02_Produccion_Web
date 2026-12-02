@props(['label', 'name', 'value' => null])

<label class="form-field">
    {{ $label }}
    <textarea class="form-control" name="{{ $name }}" @error($name) aria-invalid="true" @enderror {{ $attributes }}>{{ is_string($v = old($name, $value)) ? $v : '' }}</textarea>
    @error($name)<span class="form-error">{{ $message }}</span>@enderror
</label>
