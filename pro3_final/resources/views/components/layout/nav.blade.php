<nav class="border-b border-border">
    <div class="max-w-4xl mx-auto px-6 h-16 flex items-center justify-between">
        {{-- Left Side: Logo --}}
        <a href="{{ route('idea.index') }}" aria-label="Idea Homepage" class="flex items-center gap-2">
            <img src="/images/logo.svg" alt="Idea Logo" width="100" class="h-8 w-auto">
        </a>

        {{-- Right Side: Auth Links --}}
        <div class="flex items-center gap-5 text-sm">
            @auth
                <span class="text-muted-foreground hidden sm:inline">
                    Hi, <strong class="text-foreground font-medium">{{ auth()->user()->name }}</strong>
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" data-test="logout-button" class="btn btn-outlined">
                        Log Out
                    </button>
                </form>
            @endauth

            @guest
                <a href="{{ route('login') }}" class="text-muted-foreground hover:text-foreground transition">
                    Sign In
                </a>
                <a href="{{ route('register') }}" class="btn">
                    Register
                </a>
            @endguest
        </div>
    </div>
</nav>
