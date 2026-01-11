<!DOCTYPE html>
<html>
<head>

</head>
<body>
<div class="container">
    <h1>🎉 Aanvraag Geaccepteerd!</h1>

    <p>Beste {{ $aanvraag->user->name }},</p>

    <p>Goed nieuws! Je aanvraag voor de film is geaccepteerd.</p>

    <div class="film-info">
        <p><span class="label">Film:</span> <span class="value">{{ $aanvraag->film->title }}</span></p>
        <p><span class="label">Bioscoop:</span> <span class="value">{{ $aanvraag->theater->name }}</span></p>
        <p><span class="label">Verloopt op:</span> <span class="value">{{ now()->addMonths(6)->format('d-m-Y') }}</span></p>
    </div>

    <p>De film is nu beschikbaar in je bioscoop voor de komende 6 maanden.</p>

    <div class="footer">
        <p>Cineflex - Film Distributie Platform</p>
    </div>
</div>
</body>
</html>
