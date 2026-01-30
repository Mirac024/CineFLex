@vite('resources/css/styling.css')
<div class="password-reset-page">
    <form method="POST" action="/reset-password">
        @csrf

        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="email" value="{{ $email }}">

        <label>New password</label>
        <input type="password" name="password" required>

        <label>Confirm password</label>
        <input type="password" name="password_confirmation" required>

        <button type="submit">Reset Password</button>
    </form>
</div>
