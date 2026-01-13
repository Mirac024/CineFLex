<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Cineflex</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body class="cfx-body">

@include('navbar')

{{-- HERO FULL WIDTH --}}
@if($films->count())
    <section class="cfx-home-hero"
             style="background-image:url('{{ asset('storage/'.$films[0]->front_cover) }}')">

        <div class="cfx-home-hero-overlay">
            <h1 class="cfx-home-hero-title">{{ $films[0]->title }}</h1>

            <p class="cfx-home-hero-meta">
                {{ $films[0]->genre->name }} •
                {{ $films[0]->duration }} min •
                {{ $films[0]->age_rating }}+
            </p>

            <a href="/Films/{{ $films[0]->id }}" class="cfx-btn cfx-btn--hero">
                Bekijk film
            </a>
        </div>
    </section>
@endif

{{-- CONTENT (BOXED) --}}
<section class="cfx-home-section">
    <h2 class="cfx-home-section-title">Nu te zien</h2>

    <div class="cfx-home-film-row">
        @foreach($films as $film)
            <a href="/Films/{{ $film->id }}" class="cfx-home-film-card">
                <img src="{{ asset('storage/'.$film->front_cover) }}"
                     alt="{{ $film->title }}">

                <div class="cfx-home-film-info">
                    <span class="cfx-home-film-title">{{ $film->title }}</span>
                    <span class="cfx-home-film-age">{{ $film->age_rating }}+</span>
                </div>
            </a>
        @endforeach
    </div>
</section>

</body>
</html>
