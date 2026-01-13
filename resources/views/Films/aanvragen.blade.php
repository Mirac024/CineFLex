<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Film Aanvragen</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

</head>
<body>
@include('navbar')


<div class="container">
    <h1>Film Aanvragen</h1>

    <div class="aanvragen-grid">
        @foreach($aanvragen as $aanvraag)
            <div class="aanvraag-card">
                <div class="card-header">
                    <div class="film-info">
                        <div class="film-title">
                            {{ $aanvraag->film->title ?? 'Film niet gevonden' }}
                        </div>
                        <div class="theater-info">
                            Bioscoop: <span class="theater-name">{{ $aanvraag->theater->name ?? 'Onbekend' }}</span>
                        </div>
                        <div class="manager-info">
                            Manager: <span class="manager-name">{{ $aanvraag->user->name ?? 'Onbekend' }}</span>
                        </div>
                    </div>

                    @if($aanvraag->approval === null)
                        <div class="status-badge status-pending">
                             In afwachting
                        </div>
                    @elseif($aanvraag->approval === 1)
                        <div class="status-badge status-accepted">
                             Geaccepteerd
                        </div>
                    @else
                        <div class="status-badge status-rejected">
                             Afgewezen
                        </div>
                    @endif
                </div>

                @if($aanvraag->approval === null)
                    <div class="card-actions">
                        <form method="POST" action="/Films/accepteren/{{ $aanvraag->id }}" style="flex: 1;">
                            @csrf
                            <button type="submit" class="btn btn-accept">
                                 Accepteren
                            </button>
                        </form>
                        <form method="POST" action="/Films/weigeren/{{ $aanvraag->id }}" style="flex: 1;">
                            @csrf
                            <button type="submit" class="btn btn-reject">
                                 Weigeren
                            </button>
                        </form>
                    </div>
                @else
                    <div class="no-actions">
                        Deze aanvraag is al verwerkt
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>
</body>
</html>
