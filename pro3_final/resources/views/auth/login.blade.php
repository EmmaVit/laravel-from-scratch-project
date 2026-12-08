<x-layout title="Sign In - Idea">
    <x-form title="Log In" description="Glad to have you back.">
        <form action="/login" method="POST" class="mt-8 space-y-4">
            @csrf

            <x-form.field
                label="Email"
                name="email"
                type="email"
                placeholder="john@example.com"
                required
                autofocus
            />

            <x-form.field
                label="Password"
                name="password"
                type="password"
                placeholder="Your password"
                required
            />

            <button type="submit" data-test="login-button" class="btn h-10 w-full mt-2">
                Sign In
            </button>
        </form>
    </x-form>
</x-layout>
