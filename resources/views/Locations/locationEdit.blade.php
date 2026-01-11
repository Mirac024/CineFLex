<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Cinema</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="w-full max-w-md bg-white shadow-xl rounded-2xl p-8">
    <h1 class="text-3xl font-bold text-center text-gray-800 mb-6">
        Edit Cinema
    </h1>

    <form method="post" action="{{ route('locationEdit', $place->id) }}" class="space-y-5">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Name
            </label>
            <input type="text" name="name" value="{{ $place->name }}"
                   class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
        </div>


        <button
            type="submit"
            class="w-full bg-orange-600 text-white font-semibold py-2 rounded-lg hover:bg-orange-700 transition duration-200"
        >
            Add City
        </button>
    </form>
</div>

</body>
</html>
