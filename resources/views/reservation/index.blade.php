<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Welcome</title>
</head>
<body>
<h1>Welkom bij de zoo!</h1>

@if(session('success'))
    <p style="color: green;">
        {{session('success')}}
    </p>
@endif

<p>
    <a href="{{ route('reservation.create') }}">Maak een reservatie</a>
</p>

</body>
</html>
