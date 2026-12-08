<x-layout title="Register - Idea">
    <x-form title="Register an account" description="Start tracking your ideas today.">
        <form action="/register" method="POST" class="mt-8 space-y-4">
            @csrf

            <x-form.field
                label="Name"
                name="name"
                placeholder="John Doe"
                required
                autofocus
            />

            <x-form.field
                label="Email"
                name="email"
                type="email"
                placeholder="john@example.com"
                required
            />

            <x-form.field
                label="Password"
                name="password"
                type="password"
                placeholder="At least 8 characters"
                required
            />

            <button type="submit" data-test="register-button" class="btn h-10 w-full mt-2">
                Create Account
            </button>
        </form>
    </x-form>
</x-layout>
