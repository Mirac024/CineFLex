<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Wachtwoord vergeten</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="bg-white p-8 rounded-xl shadow-xl w-full max-w-md">
    <h1 class="text-2xl font-bold mb-4">Wachtwoord vergeten</h1>

    @if (session('status'))
        <div class="mb-4 text-green-600">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <input
            type="email"
            name="email"
            placeholder="E-mailadres"
            required
            class="w-full p-3 border rounded-lg"
        >

        @error('email')
        <div class="text-red-600 text-sm">{{ $message }}</div>
        @enderror

        <button
            type="submit"
            class="w-full bg-orange-600 text-white py-3 rounded-lg font-semibold">
            Stuur reset-link
        </button>
    </form>
</div>

</body>
</html>
