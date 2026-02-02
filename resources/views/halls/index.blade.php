@vite(['resources/css/app.css', 'resources/js/app.js'])
<div class="container">
    <div class="header">
        <h1>Hallo Zalen amigos</h1>

        <a href="{{ route('halls.create', ['theater_id' => $theater_id]) }}"
           class="btn btn-primary">
            Add Hall
        </a>
        <a href="{{ route('Cinemas') }}"
            class="btn btn-primary">
            Back to all theaters
        </a>
    </div>

    @foreach($halls as $hall)
        <table class="hall-table">
            <thead>
            <tr>
                <th>Hall Name</th>
                <th class="center">Actions</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td>{{ $hall->name }}</td>

                <td class="center">
                    <a href="{{ route('halls.show', $hall, ['theater_id' => $theater_id]) }}"
                       class="btn btn-edit">
                        View
                    </a>

                    <form method="POST"
                          action="{{ route('halls.destroy', $hall) }}"
                          style="display:inline"
                          onsubmit="return confirm('Are you sure you want to delete this hall and the seats?');">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-delete">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            </tbody>
        </table>
    @endforeach
</div>
