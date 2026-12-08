@props([
    'label' => null,
    'name',
    'type' => 'text',
    'value' => '',
    'errorBag' => 'default',
])

<div class="space-y-2">
    @if ($label)
        <label for="{{ $name }}" class="label">{{ $label }}</label>
    @endif

    @if ($type === 'textarea')
        <textarea
            id="{{ $name }}"
            name="{{ $name }}"
            class="textarea"
            {{ $attributes }}
        >{{ old($name, $value) }}</textarea>
    @else
        <input
            type="{{ $type }}"
            id="{{ $name }}"
            name="{{ $name }}"
            value="{{ old($name, $value) }}"
            class="input"
            {{ $attributes }}
        >
    @endif

    @error($name, $errorBag)
        <p class="error">{{ $message }}</p>
    @enderror
</div>
