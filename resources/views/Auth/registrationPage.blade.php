<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>

    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="w-full max-w-md bg-white shadow-lg rounded-xl p-8">
    <h2 class="text-3xl font-bold text-center mb-6 text-gray-800">Register</h2>

    <form action="{{ route('registratie') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block font-semibold mb-1">Email</label>
            <input type="email" name="email"
                   class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none"
                   placeholder="Your email" required>
        </div>

        <div>
            <label class="block font-semibold mb-1">Password</label>
            <input type="password" name="password"
                   class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none"
                   placeholder="Your password" required>
        </div>

        <div>
            <label class="block font-semibold mb-1">Confirm Password</label>
            <input type="password" name="password_confirmation"
                   class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none"
                   placeholder=" repeat Your password" required>
        </div>

        <div>
            <label class="block font-semibold mb-1">First name</label>
            <input type="text" name="first_name"
                   class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none"
                   placeholder="Your name" required>
        </div>

        <div>
            <label class="block font-semibold mb-1">Middle name</label>
            <input type="text" name="middle_name"
                   class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none"
                   placeholder="Your middle name">
        </div>

        <div>
            <label class="block font-semibold mb-1">Last name</label>
            <input type="text" name="last_name"
                   class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none"
                   placeholder="Your last name" required>
        </div>

        <div>
            <label class="block font-semibold mb-1">Phone number</label>
            <input type="number" name="phone_number"
                   class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none"
                   placeholder="Your phone number" required>
        </div>

        <button type="submit"
                class="w-full bg-blue-600 text-white font-semibold py-2 rounded-lg hover:bg-blue-700 transition">
            Register
        </button>

    </form>
</div>

</body>
</html>
