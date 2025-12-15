<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Cinema</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="w-full max-w-md bg-white shadow-xl rounded-2xl p-8">
    <h1 class="text-3xl font-bold text-center text-gray-800 mb-6">
        Create a Cinema
    </h1>

    <form method="post" action="{{ route('createcinema.post') }}" class="space-y-5">
        @csrf
        @method('post')

        <!-- Cinema name -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Cinema name
            </label>
            <input
                type="text"
                name="name"
                placeholder="Enter cinema name"
                class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
            >
        </div>

        <!-- Street name -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Street name
            </label>
            <input
                type="text"
                name="street_name"
                placeholder="Enter street name"
                class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
            >
        </div>

        <!-- House number -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                House number
            </label>
            <input
                type="number"
                name="house_numbeer"
                placeholder="Enter house number"
                class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
            >
        </div>

        <!-- Zip code -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Zip code
            </label>
            <input
                type="text"
                name="zip_code"
                placeholder="Enter zip code"
                class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
            >
        </div>

        <!-- Submit button -->
        <button
            type="submit"
            class="w-full bg-indigo-600 text-white font-semibold py-2 rounded-lg hover:bg-indigo-700 transition duration-200"
        >
            Create
        </button>
    </form>
</div>

</body>
</html>
