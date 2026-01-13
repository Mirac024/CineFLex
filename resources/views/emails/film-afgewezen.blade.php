<!DOCTYPE html>
<html>
<head>

</head>
<body>
<div class="container">
    <h1>Aanvraag Afgewezen</h1>

    <p>Beste {{ $aanvraag->user->name }},</p>

    <p>Helaas moeten we je mededelen dat je aanvraag is afgewezen.</p>

    <div class="film-info">
        <p><span class="label">Film:</span> <span class="value">{{ $aanvraag->film->title }}</span></p>
        <p><span class="label">Bioscoop:</span> <span class="value">{{ $aanvraag->theater->name }}</span></p>
    </div>

    <p>Je kunt contact opnemen met ons voor meer informatie.</p>

    <div class="footer">
        <p>Cineflex - Film Distributie Platform</p>
    </div>
</div>
</body>
</html>
