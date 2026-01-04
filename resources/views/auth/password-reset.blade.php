<form method="POST" action="/reset-password">
    @csrf

    <input type="hidden" name="token" value="{{ $token }}">
    <input type="hidden" name="email" value="{{ $email }}">

    <input type="password" name="password" required>
    <input type="password" name="password_confirmation" required>

    <button type="submit">Reset Password</button>
</form>
