<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Reservatie bevestigd</title>
</head>
<body>
<h1>Bedankt voor je reservatie!</h1>

<p>Je reservatie is goed ontvangen 🎉</p>

<h2>Reservatiegegevens</h2>
<ul>
    <li><strong>Datum:</strong> {{ $reservation->date }}</li>
    <li><strong>Tijdslot:</strong> {{ $reservation->time_slot }}</li>
</ul>

<h2>Bezoekers</h2>

@if($reservation->visitors->count() > 0)
    <ol>
        @foreach($reservation->visitors as $index => $visitor)
            <li>
                <strong>Bezoeker {{ $index + 1 }}</strong><br>
                Voornaam: {{ $visitor->first_name }}<br>
                Achternaam: {{ $visitor->last_name }}<br>
                Abonnementsnummer:
                {{ $visitor->subscription_number ? $visitor->subscription_number : '—' }}
            </li>
        @endforeach
    </ol>
@else
    <p>Er zijn geen bezoekers gekoppeld aan deze reservatie.</p>
@endif

<a href="{{ route('reservation.create') }}">Maak een nieuwe reservatie</a>
</body>
</html>
