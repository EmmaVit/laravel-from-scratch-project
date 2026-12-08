@props([
    'name',
    'errorBag' => 'default',
])

@error($name, $errorBag)
    <p class="error">{{ $message }}</p>
@enderror
