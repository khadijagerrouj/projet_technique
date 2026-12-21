<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Calcul Somme</title>
        
    </head>
    <body>
        <h3>{{ $x }} + {{ $y }} = {{ $somme }}</h3>
    </body>
</html>