<nav class="cfx-navbar">

    <div class="cfx-navbar-left">
        <a href="/" class="cfx-navbar-logo">CINEFLEX</a>

        <a href="/films" class="cfx-navbar-link">Films</a>
        <a href="/genres" class="cfx-navbar-link">Genres</a>
    </div>

    <div class="cfx-navbar-right">
        @if(session()->has('user_id'))
            <a href="/logout" class="cfx-btn cfx-btn--ghost">Logout</a>
        @else
            <a href="/login" class="cfx-btn">Login</a>
        @endif
    </div>

</nav>
