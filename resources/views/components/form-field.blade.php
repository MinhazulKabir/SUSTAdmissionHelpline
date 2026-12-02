@props([
    'name',
    'label',
    'type' => 'text',
    'value' => '',
    'required' => false,
    'placeholder' => '',
    'hint' => null,
    'options' => [],
])

<div class="form-group">
    <label for="{{ $name }}" class="form-label">
        {{ $label }}
        @if ($required)
            <span style="color: var(--danger);" aria-hidden="true">*</span>
        @endif
    </label>

    @if ($type === 'textarea')
        <textarea
            id="{{ $name }}"
            name="{{ $name }}"
            placeholder="{{ $placeholder }}"
            @required($required)
            {{ $attributes->merge(['class' => 'form-control']) }}
        >{{ old($name, $value) }}</textarea>
    @elseif ($type === 'select')
        <select
            id="{{ $name }}"
            name="{{ $name }}"
            @required($required)
            {{ $attributes->merge(['class' => 'form-control']) }}
        >
            <option value="">Select {{ strtolower($label) }}...</option>
            @foreach ($options as $optionValue => $optionLabel)
                <option value="{{ $optionValue }}" @selected((string) old($name, $value) === (string) $optionValue)>
                    {{ $optionLabel }}
                </option>
            @endforeach
        </select>
    @else
        <input
            id="{{ $name }}"
            name="{{ $name }}"
            type="{{ $type }}"
            value="{{ $type === 'password' ? '' : old($name, $value) }}"
            placeholder="{{ $placeholder }}"
            @required($required)
            {{ $attributes->merge(['class' => 'form-control']) }}
        >
    @endif

    @if ($hint)
        <span class="form-hint">{{ $hint }}</span>
    @endif

    @error($name)
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>
