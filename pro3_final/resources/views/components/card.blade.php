@props([
    'is' => 'a',
])

<{{ $is }} {{ $attributes->merge([
    'class' => 'block rounded-xl border border-border bg-card p-5 text-sm transition hover:border-white/15',
]) }}>
    {{ $slot }}
</{{ $is }}>
