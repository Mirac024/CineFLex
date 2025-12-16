<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FilmWeb | Home</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 min-h-screen">

<!-- Hero section -->
<section class="bg-gray-900 text-white py-20">
    <div class="max-w-6xl mx-auto text-center px-4">
        <h1 class="text-5xl font-bold mb-4">
            Welcome to FilmWeb 🎬
        </h1>
        <p class="text-lg text-gray-300 mb-8">
            Discover the latest movies and cinemas near you
        </p>

        <div class="flex justify-center gap-4">
            <a href="Auth"
               class="bg-indigo-600 hover:bg-indigo-700 px-6 py-3 rounded-lg font-semibold transition">
                log in
            </a>
            <a href="Cinemas"
               class="bg-gray-700 hover:bg-gray-600 px-6 py-3 rounded-lg font-semibold transition">
                View Cinemas
            </a>
        </div>
    </div>
</section>

<!-- Movies section -->
<section class="max-w-6xl mx-auto py-16 px-4">
    <h2 class="text-3xl font-bold text-gray-800 mb-8 text-center">
        Now Showing
    </h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">

        <!-- Movie card -->
        <div class="bg-white rounded-xl shadow hover:shadow-lg transition">
            <div class="h-64 bg-gray-300 rounded-t-xl flex items-center justify-center text-gray-600">
                Movie Poster
            </div>
            <div class="p-5">
                <h3 class="text-xl font-semibold mb-2">The Last Hero</h3>
                <p class="text-gray-600 text-sm mb-4">
                    Action • Adventure • 2h 15m
                </p>
                <button class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition">
                    View Details
                </button>
            </div>
        </div>

        <!-- Movie card -->
        <div class="bg-white rounded-xl shadow hover:shadow-lg transition">
            <div class="h-64 bg-gray-300 rounded-t-xl flex items-center justify-center text-gray-600">
                Movie Poster
            </div>
            <div class="p-5">
                <h3 class="text-xl font-semibold mb-2">Night in Paris</h3>
                <p class="text-gray-600 text-sm mb-4">
                    Romance • Drama • 1h 58m
                </p>
                <button class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition">
                    View Details
                </button>
            </div>
        </div>

        <!-- Movie card -->
        <div class="bg-white rounded-xl shadow hover:shadow-lg transition">
            <div class="h-64 bg-gray-300 rounded-t-xl flex items-center justify-center text-gray-600">
                Movie Poster
            </div>
            <div class="p-5">
                <h3 class="text-xl font-semibold mb-2">Galaxy War</h3>
                <p class="text-gray-600 text-sm mb-4">
                    Sci-Fi • Action • 2h 30m
                </p>
                <button class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition">
                    View Details
                </button>
            </div>
        </div>

    </div>
</section>

<!-- Footer -->
<footer class="bg-gray-900 text-gray-400 py-6 text-center">
    © {{ date('Y') }} FilmWeb. All rights reserved.
</footer>

</body>
</html>
