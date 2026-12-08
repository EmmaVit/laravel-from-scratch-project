@props([
    'title',
    'description' => null,
])

<div class="flex min-h-[calc(100dvh-10rem)] items-center justify-center">
    <div class="w-full max-w-md">
        <div class="text-center">
            <h1 class="text-2xl font-bold tracking-tight">{{ $title }}</h1>

            @if ($description)
                <p class="mt-1 text-sm text-muted-foreground">{{ $description }}</p>
            @endif
        </div>

        {{ $slot }}
    </div>
</div>
