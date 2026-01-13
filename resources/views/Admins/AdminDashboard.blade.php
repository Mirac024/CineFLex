<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admins Dashboard</title>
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
                <a href="Admins"
                   class="bg-gray-700 hover:bg-gray-800 px-6 py-3 rounded-lg font-semibold transition">
                    View Admins
                </a>
            </div>
        </div>
    </section>
</header>

<div class="max-w-6xl mx-auto bg-white shadow-xl rounded-2xl p-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold text-black">Admins</h1>

        <a href="{{ route('admins.create') }}"
           class="bg-orange-600 text-white px-4 py-2 rounded-lg hover:bg-orange-700 transition">
            + Add Admin
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border-collapse">
            <thead>
            <tr class="bg-gray-200 text-left text-sm font-semibold text-black">
                <th class="p-3">First Name</th>
                <th class="p-3">Last Name</th>
                <th class="p-3">Email</th>
                <th class="p-3 text-center">Edit</th>
                <th class="p-3 text-center">Delete</th>
            </tr>
            </thead>

            <tbody class="divide-y">
            @foreach($admins as $admin)
                <tr class="hover:bg-gray-100">
                    <td class="p-3 font-medium text-black">{{ $admin->first_name }}</td>
                    <td class="p-3 font-medium text-black">{{ $admin->last_name }}</td>
                    <td class="p-3 text-gray-700">{{ $admin->email }}</td>

                    <td class="p-3 text-center">
                        <a href="{{ route('admins.edit', $admin->id) }}"
                           class="inline-block bg-orange-500 text-white px-3 py-1 rounded-md hover:bg-orange-600 transition">
                            Edit
                        </a>
                    </td>

                    <td class="p-3 text-center">
                        <form method="POST" action="{{ route('admins.delete', $admin->id) }}">
                            @csrf
                            <button type="submit"
                                    class="bg-black text-white px-3 py-1 rounded-md hover:bg-gray-900 transition">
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
