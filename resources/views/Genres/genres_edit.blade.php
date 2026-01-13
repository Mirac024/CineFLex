<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Genre aanpassen</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="cfx-body">

@include('navbar')

<div class="cfx-genre-form-page">

    <h1 class="cfx-form-title">Genre aanpassen</h1>

    @if ($errors->any())
        <div class="cfx-form-error">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST"
          action="/genres/{{ $genre->id }}"
          class="cfx-form-card">
        @csrf
        @method('PUT')

        <div class="cfx-form-group">
            <label class="cfx-label">Naam</label>
            <input class="cfx-input" type="text"
                   name="name"
                   value="{{ old('name', $genre->name) }}"
                   required>
        </div>

        <button class="cfx-btn">Opslaan</button>
        <a href="/genres" class="cfx-btn cfx-btn--ghost">Annuleren</a>
    </form>

</div>

</body>
</html>
