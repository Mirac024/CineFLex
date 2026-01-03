<form method="POST" action="{{ route('/requestresetA') }}">
    @csrf

    <input name="email" type="email" required>

    <button type="submit">Submit</button>
</form>
