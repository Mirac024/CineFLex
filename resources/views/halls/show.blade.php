@vite(['resources/css/app.css', 'resources/js/app.js'])

<div class="container">
    <div class="header">
        <h1>{{ $hall->name }}</h1>

        <a href="{{ route('halls.edit', $hall) }}" class="btn btn-edit">
            Edit hall
        </a>

        {{--<a href="{{ route('halls.index', ['$theater_id' => $theater]) }}"
           class="btn btn-primary">
            return to theater
        </a>--}}
    </div>

    @foreach ($seats as $rowNumber => $rowSeats)
        <div class="seat-row">
            <h3>Row {{ $rowNumber }}</h3>

            <div class="seats">
                @foreach ($rowSeats as $seat)
                    <span class="seat">
                        {{ $seat->seat_number }}
                    </span>
                @endforeach
            </div>
        </div>
    @endforeach
</div>
