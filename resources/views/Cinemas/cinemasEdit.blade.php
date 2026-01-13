<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Cinema</title>
    @vite('resources/css/app.css')
</head>
@include('navbar')

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="w-full max-w-md bg-white shadow-xl rounded-2xl p-8">
    <h1 class="text-3xl font-bold text-center text-black mb-6">
        Edit Cinema
    </h1>

    <form method="post" action="{{ route('cinema.update', $theater->id) }}" class="space-y-5">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Name
            </label>
            <input type="text" name="name" value="{{ $theater->name }}"
                   class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                City
            </label>

            <select
                name="city_id"
                class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500"
                required
            >
                <option value="" disabled selected>
                    Select a city
                </option>

                @foreach ($cities as $city)
                    <option value="{{ $city->id }}">
                        {{ $city->name }}
                    </option>
                @endforeach
            </select>
        </div>


        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Street name
            </label>
            <input type="text" name="street_name" value="{{ $theater->street_name }}"
                   class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                House number
            </label>
            <input type="number" name="house_numbeer" value="{{ $theater->house_numbeer }}"
                   class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Zip code
            </label>
            <input type="text" name="zip_code" value="{{ $theater->zip_code }}"
                   class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500">
        </div>

        <button type="submit"
                class="w-full bg-orange-600 text-white font-semibold py-2 rounded-lg hover:bg-orange-700 transition">
            Update Cinema
        </button>
    </form>
</div>

</body>
</html>
