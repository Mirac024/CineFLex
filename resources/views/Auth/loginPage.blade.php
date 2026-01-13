<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    @vite('resources/css/app.css')
</head>
@include('navbar')

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="w-full max-w-md bg-white shadow-lg rounded-xl p-8">
    <h2 class="text-3xl font-bold text-center mb-6 text-gray-800">Login</h2>

    @if(session('success'))
        <div class="mb-4 text-green-600 font-semibold">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="mb-4 text-red-600 font-semibold">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block font-semibold mb-1">Email</label>
            <input type="email" name="email" class="w-full p-2 border rounded-lg" placeholder="Your email" required>
        </div>
        <div>
            <label class="block font-semibold mb-1">Password</label>
            <input type="password" name="password" class="w-full p-2 border rounded-lg" placeholder="Your password" required>
        </div>
        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
            Login
        </button>
    </form>
</div>
<a href="{{ route('registratie.show') }}">ik heb nog geen account</a>
</body>
</html>
