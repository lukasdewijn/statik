<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Create Reservation</title>
</head>
<body>
<h1>Maak een reservatie!</h1>

@if ($errors->any())
    <div style="color: red;">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('reservation.store') }}">
    @csrf <! --  cross-site request forgeries -- >
    <div>
        <label for="date">Datum*</label>
        <input type="date" id="date" name="date" value="{{ old('start_date') }}">
    </div>
    <div>
        <label for="time_slot">Tijdslot*</label>
        <select name="time_slot" id="time_slot">
            <option value="8:00-10:00">8:00 – 10:00</option>
            <option value="10:00-12:00">10:00 – 12:00</option>
            <option value="12:00-14:00">12:00 – 14:00</option>
            <option value="14:00-16:00">14:00 – 16:00</option>
            <option value="16:00-18:00">16:00 – 18:00</option>
        </select>
    </div>
    <h2>Bezoekers</h2>
    <div>
        <h3>Bezoeker 1</h3>
        <div>
            <label for="firstname1">Voornaam*</label>
            <input type="text" id="firstname1" name="firstname1">
        </div>
        <div>
            <label for="lastname1">Achternaam*</label>
            <input type="text" id="lastname1" name="lastname1">
        </div>
        <div>
            <label for="subscription1">Abonnementsnummer</label>
            <input type="text" id="subscription1" name="subscription1">
        </div>
    </div>
    <div>
        <h3>Bezoeker 2</h3>
        <div>
            <label for="firstname2">Voornaam*</label>
            <input type="text" id="firstname2" name="firstname2">
        </div>
        <div>
            <label for="lastname2">Achternaam*</label>
            <input type="text" id="lastname2" name="lastname2">
        </div>
        <div>
            <label for="subscription2">Abonnementsnummer</label>
            <input type="text" id="subscription2" name="subscription2">
        </div>
    </div>
    <div>
        <h3>Bezoeker 3</h3>
        <div>
            <label for="firstname3">Voornaam*</label>
            <input type="text" id="firstname3" name="firstname3">
        </div>
        <div>
            <label for="lastname3">Achternaam*</label>
            <input type="text" id="lastname3" name="lastname3">
        </div>
        <div>
            <label for="subscription3">Abonnementsnummer</label>
            <input type="text" id="subscription3" name="subscription3">
        </div>
    </div>

    <button type="submit">Reserveer!</button>
</form>



</body>
</html>
