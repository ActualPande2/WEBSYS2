<header class="theatre-header">
    <div class="theatre-header__inner">
        <a href="{{ route('home') }}" class="theatre-brand" aria-label="Project Moon Board home">
            <span class="theatre-brand__seal" aria-hidden="true">PM</span>
            <span>
                <span class="theatre-brand__title">Project Moon Board</span>
                <span class="theatre-brand__subtitle">The discussion theatre</span>
            </span>
        </a>

        <nav class="theatre-navigation" aria-label="Account navigation">
            @auth
                <form action="{{ route('logout') }}" method="POST" class="theatre-logout-form">
                    @csrf
                    <button type="submit" class="theatre-button-link">
                        Log out
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="theatre-nav-link" data-auth-switch="login">Log in</a>
                <a href="{{ route('register') }}" class="theatre-action theatre-action--ghost" data-auth-switch="register">
                    Register
                </a>
            @endauth
        </nav>
    </div>
</header>
