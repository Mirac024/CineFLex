<nav class="cfx-navbar">

    <div class="cfx-navbar-left">
        <a href="/" class="cfx-navbar-logo">CINEFLEX</a>

        <a href="/Films" class="cfx-navbar-link">Films</a>
        <a href="/Genres" class="cfx-navbar-link">Genres</a>
        <a href="/admins" class="cfx-navbar-link">admins</a>
        <a href="/Cinemas" class="cfx-navbar-link">Cinemas</a>
        <a href="/Films/aanvragen" class="cfx-navbar-link">inbox</a>

    </div>

    <div class="cfx-navbar-right">
        @if(session()->has('user_id'))
            <a href="/logout" class="cfx-btn cfx-btn--ghost">Logout</a>
        @else
            <a href="/login" class="cfx-btn">Login</a>
        @endif
    </div>

</nav>
