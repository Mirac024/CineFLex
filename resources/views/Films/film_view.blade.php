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

{{--     Debug info --}}
    @php
        $currentUser = null;
        if(session('user_id')) {
            $currentUser = \App\Models\User::find(session('user_id'));
        }
    @endphp


    @if($currentUser && $currentUser->role == 'superadmin')
        <a href="/Films/create" class="cfx-btn">
            + Film toevoegen
        </a>
    @endif


    <div class="cfx-films-grid">
        @foreach ($films as $film)
            <div class="cfx-film-card">

                <div class="cfx-film-image">
                    @if ($film->front_cover)
                        <img src="{{ asset('storage/'.$film->front_cover) }}" alt="{{ $film->title }}">
                    @endif
                </div>

                <div class="cfx-film-content">
                    <h2 class="cfx-film-title">{{ $film->title }}</h2>

                    <div class="cfx-film-meta">
                        {{ $film->genre->name }} •
                        {{ $film->duration }} min •
                        {{ $film->age_rating }}+
                    </div>

                    <a href="/Films/{{ $film->id }}" class="cfx-btn">
                        Zie meer
                    </a>

                    @if($currentUser && $currentUser->role == 'admin')
                        <form method="POST" action="/Films/aanvraag/{{ $film->id }}" class="cfx-inline">
                            @csrf
                            <button class="cfx-btn cfx-btn--danger">
                                Aanvragen
                            </button>
                        </form>
                    @endif
                </div>

            </div>
        @endforeach
    </div>

</div>

</body>
</html>
