<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Nieuw wachtwoord</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="bg-white p-8 rounded-xl shadow-xl w-full max-w-md">
    <h1 class="text-2xl font-bold mb-4">Nieuw wachtwoord instellen</h1>

    <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <input
            type="email"
            name="email"
            placeholder="E-mailadres"
            required
            class="w-full p-3 border rounded-lg"
        >

        <input
            type="password"
            name="password"
            placeholder="Nieuw wachtwoord"
            required
            class="w-full p-3 border rounded-lg"
        >

        <input
            type="password"
            name="password_confirmation"
            placeholder="Bevestig wachtwoord"
            required
            class="w-full p-3 border rounded-lg"
        >

        @error('email') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
        @error('password') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror

        <button
            type="submit"
            class="w-full bg-orange-600 text-white py-3 rounded-lg font-semibold">
            Wachtwoord opslaan
        </button>
    </form>
</div>

</body>
</html>
