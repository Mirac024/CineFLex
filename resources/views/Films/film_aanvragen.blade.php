<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Films</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body class="cfx-body">

@include('navbar')

<div class="cfx-films-page">

    <h1 class="cfx-films-title">Films</h1>

    {{-- Debug info --}}
    @php
        $currentUser = null;
        if(session('user_id')) {
            $currentUser = \App\Models\User::find(session('user_id'));
        }
    @endphp





    <div class="cfx-films-grid">
        @foreach($aanvragen as $aanvraag)
            <div>
                <h3>{{ $aanvraag->film->title }} bij {{ $aanvraag->theater->name }}</h3>
                <p>Status:
                    @if($aanvraag->approval === null)
                    @elseif($aanvraag->approval === 1)
                    @else
                    @endif
                </p>
            </div>
        @endforeach

    </div>

</div>

</body>
</html>
