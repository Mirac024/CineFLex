
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Admin</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 min-h-screen p-10">

<div class="max-w-xl mx-auto bg-white shadow-xl rounded-2xl p-8">
    <h2 class="text-3xl font-bold text-black mb-6">Create Admin</h2>

    <form method="POST" action="{{ route('admins.store') }}" class="space-y-4">
        @csrf

        <div class="grid grid-cols-2 gap-4">
            <input class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500"
                   name="first_name"
                   placeholder="First name"
                   required>
            <input class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500"
                   name="middle_name"
                   placeholder="Middle name">
        </div>

        <input class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500"
               name="last_name"
               placeholder="Last name"
               required>

        <input class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500"
               name="email"
               type="email"
               placeholder="Email"
               required>

        <input class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500"
               name="phone_number"
               placeholder="Phone"
               required>

        <div class="grid grid-cols-2 gap-4">
            <input class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500"
                   name="password"
                   type="password"
                   placeholder="Password"
                   required>
            <input class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500"
                   name="password_confirmation"
                   type="password"
                   placeholder="Confirm password"
                   required>
        </div>

        <button type="submit"
                class="w-full py-3 bg-orange-600 text-white rounded-lg font-semibold hover:bg-orange-700 transition">
            Create Admin
        </button>
    </form>
</div>

</body>
</html>
