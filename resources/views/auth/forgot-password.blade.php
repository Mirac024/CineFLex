<form method="POST" action="/requestReset">
    @csrf

    @if ($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <input name="email" type="email" required>

    <button type="submit">Submit</button>
</form>
