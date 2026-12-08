@props([
    'name',
    'title',
    'openOnLoad' => false,
])

<div
    x-data="{ show: @js($openOnLoad), name: @js($name) }"
    x-show="show"
    @open-modal.window="if ($event.detail === name) show = true"
    @close-modal.window="if ($event.detail === name) show = false"
    @keydown.escape.window="show = false"
    x-transition:enter="ease-out duration-200"
    x-transition:enter-start="opacity-0 -translate-y-4"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="ease-in duration-150"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 -translate-y-4"
    style="display: none"
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4 backdrop-blur-xs"
    role="dialog"
    aria-modal="true"
    aria-labelledby="modal-{{ $name }}-title"
    :aria-hidden="!show"
    tabindex="-1"
>
    <x-card
        is="div"
        @click.away="show = false"
        class="shadow-2xl max-w-xl w-full max-h-[85dvh] overflow-y-auto hover:border-border"
    >
        <div class="flex items-center justify-between border-b border-border pb-4">
            <h2 id="modal-{{ $name }}-title" class="text-lg font-bold">
                {{ $title }}
            </h2>

            <button
                type="button"
                @click="show = false"
                aria-label="Close modal"
                class="text-muted-foreground hover:text-foreground cursor-pointer p-1 rounded-md transition"
            >
                <x-icons.close />
            </button>
        </div>

        <div class="mt-5">
            {{ $slot }}
        </div>
    </x-card>
</div>
