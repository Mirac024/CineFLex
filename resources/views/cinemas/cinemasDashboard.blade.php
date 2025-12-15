<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cinemas Dashboard</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 min-h-screen p-10">

<div class="max-w-6xl mx-auto bg-white shadow-xl rounded-2xl p-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Cinemas</h1>

        <a href="{{ route('Create.page') }}"
           class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
            + Create Cinema
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border-collapse">
            <thead>
            <tr class="bg-gray-100 text-left text-sm font-semibold text-gray-700">
                <th class="p-3">Name</th>
                <th class="p-3">Street</th>
                <th class="p-3">House number</th>
                <th class="p-3">Zipcode</th>
                <th class="p-3 text-center">Edit</th>
                <th class="p-3 text-center">Delete</th>
            </tr>
            </thead>

            <tbody class="divide-y">
            @foreach($cinemas as $cinema)
                <tr class="hover:bg-gray-50">
{{--                    <td class="p-3">{{ $cinema->id }}</td>--}}
                    <td class="p-3 font-medium">{{ $cinema->name }}</td>
                    <td class="p-3">{{ $cinema->street_name }}</td>
                    <td class="p-3">{{ $cinema->house_numbeer }}</td>
                    <td class="p-3">{{ $cinema->zip_code }}</td>

                    <td class="p-3 text-center">
                        <a href="{{ route('cinema.edit', $cinema->id) }}"
                           class="inline-block bg-yellow-500 text-white px-3 py-1 rounded-md hover:bg-yellow-600 transition">
                            Edit
                        </a>
                    </td>

                    <td class="p-3 text-center">
                        <form method="POST" action="{{ route('cinema.delete', $cinema->id) }}">
                            @csrf
                            <button type="submit"
                                    class="bg-red-600 text-white px-3 py-1 rounded-md hover:bg-red-700 transition">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
