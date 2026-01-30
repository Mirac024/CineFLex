@vite('resources/css/styling.css')
<div class="reset-page">
    <form method="POST" action="/requestReset">
        @csrf

        @if (session('status'))
            <div class="status">
                {{ session('status') }}
            </div>
        @endif

        <label for="email">Email address</label>

        <input
            id="email"
            name="email"
            type="email"
            value="{{ old('email') }}"
            autocomplete="email"
            required
        >

        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <button type="submit">Submit</button>
    </form>
</div>
