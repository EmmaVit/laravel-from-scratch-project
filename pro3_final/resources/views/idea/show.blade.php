<x-layout :title="$idea->title . ' - Idea'">
    <div class="py-8 max-w-4xl mx-auto">
        {{-- Top Action Bar: Back Link & Edit/Delete Buttons --}}
        <div class="flex justify-between items-center">
            <a
                href="{{ route('idea.index') }}"
                class="flex items-center gap-x-2 text-sm font-medium text-muted-foreground hover:text-foreground transition"
            >
                <x-icons.arrow-back />
                Back to Ideas
            </a>

            <div class="gap-x-3 flex items-center" x-data>
                <button
                    type="button"
                    @click="$dispatch('open-modal', 'edit-idea')"
                    class="btn btn-outlined"
                >
                    <x-icons.external />
                    Edit Idea
                </button>

                <form method="POST" action="{{ route('idea.destroy', $idea) }}">
                    @csrf
                    @method('DELETE')

                    <button type="submit" data-test="delete-idea-button" class="btn btn-outlined text-red-500">
                        Delete
                    </button>
                </form>
            </div>
        </div>

        {{-- Idea Content --}}
        <div class="mt-8 space-y-6">
            {{-- Featured Image --}}
            @if ($idea->image_path)
                <div class="rounded-lg overflow-hidden">
                    <img
                        src="{{ asset('storage/' . $idea->image_path) }}"
                        alt=""
                        class="w-full h-auto object-cover"
                    >
                </div>
            @endif

            <h1 class="font-bold text-4xl">{{ $idea->title }}</h1>

            {{-- Status Badge & Timestamp --}}
            <div class="mt-2 flex gap-x-3 items-center">
                <x-idea.status-label :status="$idea->status->value">
                    {{ $idea->status->label() }}
                </x-idea.status-label>

                <div class="text-muted-foreground text-sm">
                    {{ $idea->created_at->diffForHumans() }}
                </div>
            </div>

            {{-- Idea Description Card --}}
            @if ($idea->description)
                <x-card is="div" class="mt-6">
                    <div class="text-foreground max-w-none leading-relaxed whitespace-pre-line">{{ $idea->description }}</div>
                </x-card>
            @endif

            {{-- Actionable Steps (To-Dos) Section --}}
            @if ($idea->steps->count())
                <div>
                    <h3 class="font-bold text-xl mt-6">Actionable Steps</h3>

                    <div class="mt-3 space-y-2">
                        @foreach ($idea->steps as $step)
                            <x-card is="div" class="text-primary font-medium flex gap-x-3 items-center justify-between">
                                <form method="POST" action="{{ route('step.update', $step) }}" class="flex-1">
                                    @csrf
                                    @method('PATCH')

                                    <div class="flex items-center gap-x-3">
                                        <button
                                            type="submit"
                                            role="checkbox"
                                            aria-checked="{{ $step->completed ? 'true' : 'false' }}"
                                            class="size-5 flex items-center justify-center rounded-lg text-primary-foreground {{ $step->completed ? 'bg-primary' : 'border border-primary' }} cursor-pointer"
                                        >
                                            &check;
                                        </button>
                                        <span class="{{ $step->completed ? 'line-through text-muted-foreground' : 'text-foreground' }}">
                                            {{ $step->description }}
                                        </span>
                                    </div>
                                </form>

                                <form method="POST" action="{{ route('step.destroy', $step) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        aria-label="Delete step"
                                        class="form-muted-icon"
                                    >
                                        <x-icons.close />
                                    </button>
                                </form>
                            </x-card>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Relevant Links Section --}}
            @if (count($idea->links ?? []))
                <div>
                    <h3 class="font-bold text-xl mt-6">Links</h3>

                    <div class="mt-3 space-y-2">
                        @foreach ($idea->links as $link)
                            <x-card
                                :href="$link"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="text-primary font-medium flex gap-x-3 items-center"
                            >
                                <x-icons.external />
                                {{ $link }}
                            </x-card>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Edit Idea Modal --}}
        <x-modal
            name="edit-idea"
            title="Edit Idea"
            :openOnLoad="$errors->editIdea->any()"
        >
            <form
                x-data="{
                    status: @js(old('status', $idea->status->value)),
                    newLink: '',
                    links: @js(old('links', $idea->links ?? []))
                }"
                method="POST"
                action="{{ route('idea.update', $idea) }}"
                enctype="multipart/form-data"
                class="space-y-6"
            >
                @csrf
                @method('PATCH')

                <x-form.field
                    label="Title"
                    name="title"
                    :value="$idea->title"
                    errorBag="editIdea"
                    required
                />

                {{-- Status Selector --}}
                <div class="space-y-2">
                    <label class="label">Status</label>

                    <div class="flex gap-x-3">
                        @foreach (\App\IdeaStatus::cases() as $status)
                            <button
                                type="button"
                                @click="status = @js($status->value)"
                                class="btn flex-1 h-10"
                                :class="{ 'btn-outlined': status !== @js($status->value) }"
                            >
                                {{ $status->label() }}
                            </button>
                        @endforeach

                        <input type="hidden" name="status" :value="status" class="input">
                    </div>
                </div>

                <x-form.field
                    label="Description"
                    name="description"
                    type="textarea"
                    :value="$idea->description"
                    errorBag="editIdea"
                />

                {{-- Featured Image Upload --}}
                <div class="space-y-2">
                    <label for="edit-image" class="label">Featured Image</label>

                    <input
                        type="file"
                        name="image"
                        id="edit-image"
                        accept="image/*"
                    >

                    <x-form.error name="image" errorBag="editIdea" />
                </div>

                {{-- Links Fieldset --}}
                <div>
                    <fieldset class="space-y-3">
                        <legend class="label">Links</legend>

                        <template x-for="(link, index) in links" :key="link">
                            <div class="flex gap-x-2">
                                <input name="links[]" x-model="links[index]" class="input" readonly>

                                <button
                                    type="button"
                                    aria-label="Remove link"
                                    @click="links.splice(index, 1)"
                                    class="form-muted-icon"
                                >
                                    <x-icons.close />
                                </button>
                            </div>
                        </template>

                        <div class="flex gap-x-2">
                            <input
                                type="url"
                                x-model="newLink"
                                placeholder="http://example.com"
                                autocomplete="url"
                                class="input flex-1"
                                spellcheck="false"
                                @keydown.enter.prevent="if (newLink.trim().length > 0) { links.push(newLink.trim()); newLink = ''; }"
                            >

                            <button
                                type="button"
                                @click="links.push(newLink.trim()); newLink = ''"
                                :disabled="newLink.trim().length === 0"
                                aria-label="Add a new link"
                                class="form-muted-icon"
                            >
                                <x-icons.close class="rotate-45" />
                            </button>
                        </div>
                    </fieldset>

                    <x-form.error name="links.*" errorBag="editIdea" />
                </div>

                <div class="flex justify-end gap-x-5">
                    <button
                        type="button"
                        @click="$dispatch('close-modal', 'edit-idea')"
                        class="btn btn-outlined"
                    >
                        Cancel
                    </button>
                    <button type="submit" class="btn">
                        Save Changes
                    </button>
                </div>
            </form>
        </x-modal>
    </div>
</x-layout>
