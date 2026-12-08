@props(['title' => 'Idea'])

<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-foreground min-h-screen antialiased">
    {{-- Top Navigation Bar --}}
    <x-layout.nav />

    {{-- Main Page Content --}}
    <main class="max-w-4xl mx-auto px-6 py-10">
        {{ $slot }}
    </main>

    {{-- Flash Message Notification (Auto-hides after 3 seconds using Alpine.js) --}}
    @session('success')
        <div
            x-data="{ show: true }"
            x-init="setTimeout(() => show = false, 3000)"
            x-show="show"
            x-transition.opacity.duration.300ms
            class="fixed bottom-5 right-5 z-50 bg-primary text-primary-foreground font-medium text-sm px-4 py-3 rounded-lg shadow-lg"
        >
            {{ $value }}
        </div>
    @endsession
</body>
</html>
