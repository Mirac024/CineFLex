<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Genres</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="cfx-body">

@include('navbar')

<div class="cfx-genres-page">

    <div class="cfx-genres-header">
        <h1 class="cfx-genres-title">Genres</h1>
        <a href="/genres/create" class="cfx-btn">+ Genre toevoegen</a>
    </div>

    <div class="cfx-genres-list">
        @foreach ($genres as $genre)
            <div class="cfx-genre-card">

                <span class="cfx-genre-name">{{ $genre->name }}</span>

                <div class="cfx-genre-actions">

                    <a href="/genres/{{ $genre->id }}/edit"
                       class="cfx-btn cfx-btn--ghost">
                        Aanpassen
                    </a>

                    <form method="POST"
                          action="/genres/{{ $genre->id }}"
                          class="cfx-inline">
                        @csrf
                        @method('DELETE')

                        <button class="cfx-btn cfx-btn--danger"
                                onclick="return confirm('Weet je zeker dat je dit genre wilt verwijderen?')">
                            Verwijderen
                        </button>
                    </form>

                </div>

            </div>
        @endforeach
    </div>

</div>

</body>
</html>
