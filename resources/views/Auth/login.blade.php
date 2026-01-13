<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
@include('navbar')

<body class="cfx-body">

<div class="cfx-login-page">

    <div class="cfx-login-card">

        <h1 class="cfx-login-title">CINEFLEX</h1>
        <p class="cfx-login-subtitle">Log in om verder te gaan</p>

        @if ($errors->any())
            <div class="cfx-form-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="/login" class="cfx-login-form">
            @csrf

            <div class="cfx-form-group">
                <label class="cfx-label">Email</label>
                <input class="cfx-input"
                       type="email"
                       name="email"
                       value="{{ old('email') }}"
                       required>
            </div>

            <div class="cfx-form-group">
                <label class="cfx-label">Wachtwoord</label>
                <input class="cfx-input"
                       type="password"
                       name="password"
                       required>
            </div>

            <button class="cfx-btn cfx-login-btn" type="submit">
                Inloggen
            </button>
        </form>
        <a href="{{ route('registratie.show') }}">ik heb nog geen account</a>


    </div>

</div>

</body>
</html>
