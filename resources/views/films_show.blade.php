<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>{{ $film->title }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body class="cfx-body">

@include('navbar')

<div class="cfx-show-page">

    <a href="/films" class="cfx-btn cfx-btn--ghost">← Terug</a>

    <div class="cfx-show-card">

        <div class="cfx-show-media">
            @if($film->front_cover)
                <img src="{{ asset('storage/'.$film->front_cover) }}" alt="{{ $film->title }}">
            @else
                <div class="cfx-show-placeholder">No image</div>
            @endif
        </div>

        <div class="cfx-show-content">

            <h1 class="cfx-show-title">{{ $film->title }}</h1>

            <div class="cfx-show-meta">
                <span>{{ $film->genre->name }}</span>
                <span>{{ $film->duration }} min</span>
                <span>{{ $film->age_rating }}+</span>
            </div>

            <p class="cfx-show-bio">
                {{ $film->bio }}
            </p>

            <div class="cfx-show-actions">
                <a href="/films/{{ $film->id }}/edit" class="cfx-btn">Aanpassen</a>

                <form method="POST" action="/films/{{ $film->id }}" class="cfx-inline">
                    @csrf
                    @method('DELETE')
                    <button class="cfx-btn cfx-btn--danger"
                            onclick="return confirm('Film verwijderen?')">
                        Verwijderen
                    </button>
                </form>
            </div>

        </div>

    </div>

</div>

</body>
</html>
