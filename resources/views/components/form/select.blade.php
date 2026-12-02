@props(['label', 'name', 'options' => [], 'value' => null, 'placeholder' => null])

<label class="form-field">
    {{ $label }}
    <select class="form-control" name="{{ $name }}" @error($name) aria-invalid="true" @enderror {{ $attributes }}>
        @if ($placeholder)
            <option value="" @selected(! old($name, $value)) disabled>{{ $placeholder }}</option>
        @endif
        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) old($name, $value) === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
    @error($name)<span class="form-error">{{ $message }}</span>@enderror
</label>
