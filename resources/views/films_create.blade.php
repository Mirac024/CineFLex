<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Film toevoegen</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="cfx-body">

@include('navbar')

<div class="cfx-create-page">

    <h1 class="cfx-create-title">🎬 Film toevoegen</h1>

    @if ($errors->any())
        <div class="cfx-form-error">
            {{ $errors->first() }}
        </div>
    @endif

    <form class="cfx-create-form" method="POST" action="/films" enctype="multipart/form-data">
        @csrf

        <div class="cfx-form-group">
            <label class="cfx-label">Titel</label>
            <input class="cfx-input" type="text" name="title" required>
        </div>

        <div class="cfx-form-group">
            <label class="cfx-label">Genre</label>
            <select class="cfx-select" name="genre_id" required>
                @foreach ($genres as $genre)
                    <option value="{{ $genre->id }}">{{ $genre->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="cfx-form-group">
            <label class="cfx-label">Duur (min)</label>
            <input class="cfx-input" type="number" name="duration" min="1" required>
        </div>

        <div class="cfx-form-group">
            <label class="cfx-label">Leeftijd</label>
            <input class="cfx-input" type="text" name="age_rating" required>
        </div>

        <div class="cfx-form-group">
            <label class="cfx-label">Beschrijving</label>
            <textarea class="cfx-textarea" name="bio"></textarea>
        </div>

        <div class="cfx-form-group">
            <label class="cfx-label">Cover</label>
            <input class="cfx-file" type="file" name="front_cover" accept="image/*">
        </div>

        <button class="cfx-btn">Opslaan</button>

        <a href="/films" class="cfx-btn cfx-btn-secondary">Annuleren</a>
    </form>

</div>

</body>
</html>
