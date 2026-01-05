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

    <a href="/films/create" class="cfx-btn">
        + Film toevoegen
    </a>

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

                    <a href="/films/{{ $film->id }}" class="cfx-btn">
                        Zie meer
                    </a>
                </div>

            </div>
        @endforeach
    </div>

</div>

</body>
</html>
