<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create City</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="w-full max-w-md bg-white shadow-xl rounded-2xl p-8">
    <h1 class="text-3xl font-bold text-center text-black mb-6">
        Create Your City Here
    </h1>

    <form method="post" action="{{ route('createlocation.post') }}" class="space-y-5">
        @csrf
        @method('post')


        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                City
            </label>
            <input
                name="name"
                type="text"
                placeholder="Type here the new city"
                class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500 px-4 py-2 border"
            >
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
