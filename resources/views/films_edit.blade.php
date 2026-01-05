<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Film aanpassen</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="cfx-body">

@include('navbar')

<div class="cfx-edit-page">

    <div class="cfx-edit-header">
        <h1 class="cfx-edit-title">🎬 Film aanpassen</h1>
        <a href="/films" class="cfx-btn cfx-btn--ghost">← Terug</a>
    </div>

    @if ($errors->any())
        <div class="cfx-form-error">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="cfx-edit-card">

        <div class="cfx-edit-cover">
            @if($film->front_cover)
                <img src="{{ asset('storage/'.$film->front_cover) }}" alt="{{ $film->title }}">
            @else
                <div class="cfx-edit-placeholder">No image</div>
            @endif
        </div>

        <form class="cfx-edit-form" method="POST" action="/films/{{ $film->id }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="cfx-form-group">
                <label class="cfx-label">Titel</label>
                <input class="cfx-input" type="text" name="title"
                       value="{{ old('title', $film->title) }}" required>
            </div>

            <div class="cfx-form-group">
                <label class="cfx-label">Genre</label>
                <select class="cfx-select" name="genre_id" required>
                    @foreach($genres as $genre)
                        <option value="{{ $genre->id }}"
                            {{ old('genre_id', $film->genre_id) == $genre->id ? 'selected' : '' }}>
                            {{ $genre->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="cfx-edit-row">
                <div class="cfx-form-group cfx-edit-col">
                    <label class="cfx-label">Duur (min)</label>
                    <input class="cfx-input" type="number" name="duration"
                           min="1" max="500"
                           value="{{ old('duration', $film->duration) }}" required>
                </div>

                <div class="cfx-form-group cfx-edit-col">
                    <label class="cfx-label">Leeftijd</label>
                    <input class="cfx-input" type="number" name="age_rating"
                           min="0" max="21"
                           value="{{ old('age_rating', $film->age_rating) }}" required>
                </div>
            </div>

            <div class="cfx-form-group">
                <label class="cfx-label">Beschrijving</label>
                <textarea class="cfx-textarea" name="bio">{{ old('bio', $film->bio) }}</textarea>
            </div>

            <div class="cfx-form-group">
                <label class="cfx-label">Nieuwe cover (optioneel)</label>
                <input class="cfx-file" type="file" name="front_cover" accept="image/*">
            </div>

            <div class="cfx-edit-actions">
                <button class="cfx-btn" type="submit">Opslaan</button>

                <a href="/films/{{ $film->id }}" class="cfx-btn cfx-btn--ghost">Annuleren</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
