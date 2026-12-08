<x-layout title="Ideas">
    <div>
        {{-- Page Header --}}
        <header class="text-center">
            <h1 class="text-3xl font-bold tracking-tight">Ideas</h1>
            <p class="mt-1 text-sm text-muted-foreground">Capture and track your thoughts, projects, and courses.</p>
        </header>

        {{-- "What's the idea?" Prompt Button (Opens the Create Idea Modal) --}}
        <x-card
            x-data
            @click="$dispatch('open-modal', 'create-idea')"
            is="button"
            type="button"
            data-test="open-create-modal"
            class="my-8 w-full h-24 text-left cursor-pointer flex items-center text-muted-foreground hover:text-foreground"
        >
            <p class="text-base">What's the idea?</p>
        </x-card>

        {{-- Status Filter Pills --}}
        <div class="flex flex-wrap items-center gap-2">
            {{-- "All" Filter Pill --}}
            <a
                href="{{ route('idea.index') }}"
                class="btn {{ request()->has('status') ? 'btn-outlined' : '' }}"
            >
                All
                <span class="text-xs pl-1 opacity-80">{{ $statusCounts->get('all') }}</span>
            </a>

            {{-- Loop over each IdeaStatus case (Pending, In Progress, Completed) --}}
            @foreach (\App\IdeaStatus::cases() as $status)
                <a
                    href="{{ route('idea.index', ['status' => $status->value]) }}"
                    class="btn {{ request('status') === $status->value ? '' : 'btn-outlined' }}"
                >
                    {{ $status->label() }}
                    <span class="text-xs pl-1 opacity-80">{{ $statusCounts->get($status->value) }}</span>
                </a>
            @endforeach
        </div>

        {{-- Ideas Grid --}}
        <div class="mt-6 text-muted-foreground">
            <div class="grid md:grid-cols-2 gap-6">
                @forelse ($ideas as $idea)
                    <x-card href="{{ route('idea.show', $idea) }}" class="flex flex-col justify-between">
                        <div>
                            {{-- Featured Image Thumbnail --}}
                            @if ($idea->image_path)
                                <div class="mb-4 -mx-5 -mt-5 rounded-t-xl overflow-hidden">
                                    <img
                                        src="{{ asset('storage/' . $idea->image_path) }}"
                                        alt=""
                                        class="w-full h-44 object-cover"
                                    >
                                </div>
                            @endif

                            <h3 class="text-foreground text-lg font-semibold leading-snug">
                                {{ $idea->title }}
                            </h3>

                            <div class="mt-2">
                                <x-idea.status-label :status="$idea->status->value">
                                    {{ $idea->status->label() }}
                                </x-idea.status-label>
                            </div>

                            @if ($idea->description)
                                <div class="mt-4 line-clamp-3 text-muted-foreground">
                                    {{ $idea->description }}
                                </div>
                            @endif
                        </div>

                        <div class="mt-6 pt-4 border-t border-border/60 flex items-center justify-between text-xs text-muted-foreground">
                            <span>{{ $idea->created_at->diffForHumans() }}</span>

                            @if ($idea->steps->count() > 0)
                                <span>
                                    {{ $idea->steps->where('completed', true)->count() }}/{{ $idea->steps->count() }} steps completed
                                </span>
                            @endif
                        </div>
                    </x-card>
                @empty
                    <x-card is="div" class="md:col-span-2 text-center py-10 text-muted-foreground">
                        <p>No ideas at this time. Click "What's the idea?" above to add your first one!</p>
                    </x-card>
                @endforelse
            </div>
        </div>

        {{-- Create Idea Modal --}}
        <x-modal
            name="create-idea"
            title="New Idea"
            :openOnLoad="$errors->any()"
        >
            <form
                x-data="{
                    status: @js(old('status', 'pending')),
                    newLink: '',
                    links: @js(old('links', [])),
                    newStep: '',
                    steps: @js(old('steps', []))
                }"
                method="POST"
                action="{{ route('idea.store') }}"
                enctype="multipart/form-data"
                class="space-y-6"
            >
                @csrf

                {{-- Title --}}
                <x-form.field
                    label="Title"
                    name="title"
                    placeholder="Enter an idea for your title"
                    required
                    autofocus
                />

                {{-- Status Selector Buttons --}}
                <div class="space-y-2">
                    <label for="status" class="label">Status</label>

                    <div class="flex gap-x-3">
                        @foreach (\App\IdeaStatus::cases() as $status)
                            <button
                                type="button"
                                @click="status = @js($status->value)"
                                data-test="button-status-{{ $status->value }}"
                                class="btn flex-1 h-10"
                                :class="{ 'btn-outlined': status !== @js($status->value) }"
                            >
                                {{ $status->label() }}
                            </button>
                        @endforeach

                        <input type="hidden" name="status" :value="status" class="input">
                    </div>

                    <x-form.error name="status" />
                </div>

                {{-- Description --}}
                <x-form.field
                    label="Description"
                    name="description"
                    type="textarea"
                    placeholder="Describe your idea..."
                />

                {{-- Featured Image Upload --}}
                <div class="space-y-2">
                    <label for="image" class="label">Featured Image</label>

                    <input
                        type="file"
                        name="image"
                        id="image"
                        accept="image/*"
                    >

                    <x-form.error name="image" />
                </div>

                {{-- Actionable Steps Fieldset --}}
                <div>
                    <fieldset class="space-y-3">
                        <legend class="label">Actionable Steps</legend>

                        <template x-for="(step, index) in steps" :key="step">
                            <div class="flex gap-x-2">
                                <input name="steps[]" x-model="steps[index]" class="input" readonly>

                                <button
                                    type="button"
                                    aria-label="Remove step"
                                    @click="steps.splice(index, 1)"
                                    class="form-muted-icon"
                                >
                                    <x-icons.close />
                                </button>
                            </div>
                        </template>

                        <div class="flex gap-x-2">
                            <input
                                x-model="newStep"
                                id="new-step"
                                data-test="new-step"
                                placeholder="What needs to be done?"
                                class="input flex-1"
                                spellcheck="false"
                                @keydown.enter.prevent="if (newStep.trim().length > 0) { steps.push(newStep.trim()); newStep = ''; }"
                            >

                            <button
                                type="button"
                                @click="steps.push(newStep.trim()); newStep = ''"
                                data-test="submit-new-step-button"
                                :disabled="newStep.trim().length === 0"
                                aria-label="Add a new step"
                                class="form-muted-icon"
                            >
                                <x-icons.close class="rotate-45" />
                            </button>
                        </div>
                    </fieldset>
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
                                id="new-link"
                                data-test="new-link"
                                placeholder="http://example.com"
                                autocomplete="url"
                                class="input flex-1"
                                spellcheck="false"
                                @keydown.enter.prevent="if (newLink.trim().length > 0) { links.push(newLink.trim()); newLink = ''; }"
                            >

                            <button
                                type="button"
                                @click="links.push(newLink.trim()); newLink = ''"
                                data-test="submit-new-link-button"
                                :disabled="newLink.trim().length === 0"
                                aria-label="Add a new link"
                                class="form-muted-icon"
                            >
                                <x-icons.close class="rotate-45" />
                            </button>
                        </div>
                    </fieldset>

                    <x-form.error name="links.*" />
                </div>

                {{-- Submit Actions --}}
                <div class="flex justify-end gap-x-5">
                    <button
                        type="button"
                        @click="$dispatch('close-modal', 'create-idea')"
                        class="btn btn-outlined"
                    >
                        Cancel
                    </button>
                    <button type="submit" data-test="save-idea-button" class="btn">
                        Create
                    </button>
                </div>
            </form>
        </x-modal>
    </div>
</x-layout>
