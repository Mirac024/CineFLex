<form method="POST" action="{{ route('/requestReset') }}">
    @csrf

    <input name="email" type="email" required>

    <button type="submit">Submit</button>
</form>
