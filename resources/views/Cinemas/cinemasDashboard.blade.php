<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cinemas Dashboard</title>
    @vite('resources/css/app.css')
</head>
@include('navbar')

<body class="bg-gray-100 min-h-screen p-10">

<header class="w-full lg:max-w-4xl max-w-[335px] text-sm mb-6 not-has-[nav]:hidden">
    <section class="bg-black text-white py-20">
        <div class="max-w-6xl mx-auto text-center px-4">

            <div class="flex justify-center gap-4">
                <a href="Auth"
                   class="bg-orange-600 hover:bg-orange-700 px-6 py-3 rounded-lg font-semibold transition">
                    log in
                </a>
                <a href="Cinemas"
                   class="bg-gray-700 hover:bg-gray-800 px-6 py-3 rounded-lg font-semibold transition">
                    View Cinemas
                </a>
            </div>
        </div>
    </section>
</header>
@vite(['resources/css/app.css', 'resources/js/app.js'])

<div class="container">
    <div class="header">
        <h1>Cinemas</h1>

        <a href="{{ route('createcinema') }}" class="btn btn-primary">
            + Create Cinema
        </a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
            <tr>
                <th>Name</th>
                <th>City</th>
                <th>Street</th>
                <th>House number</th>
                <th>Zipcode</th>
                <th>Halls</th>
                <th class="center">Edit</th>
                <th class="center">Delete</th>
            </tr>
            </thead>

            <tbody>
            @foreach($theaters as $theater)
                <tr>
                    <td class="strong">{{ $theater->name }}</td>
                    <td class="strong">
                        {{ $theater->city->name ?? 'Unknown city' }}
                    </td>
                    <td>{{ $theater->street_name }}</td>
                    <td>{{ $theater->house_number }}</td>
                    <td>{{ $theater->zip_code }}</td>
                    <td>
                        <a href="{{ route('halls.index', ['theater_id' => $theater->id]) }}">
                            View halls
                        </a>
                    </td>

                    <td class="center">
                        <a href="{{ route('cinema.edit', $theater->id) }}"
                           class="btn btn-edit">
                            Edit
                        </a>
                    </td>

                    <td class="center">
                        <form method="POST" action="{{ route('cinema.delete', $theater->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-delete">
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
