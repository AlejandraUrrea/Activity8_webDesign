<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Perfil</title>
    <style>
        body { font-family: sans-serif; text-align: center; margin-top: 50px; }
        .card { border: 1px solid #ddd; padding: 20px; display: inline-block; background: #fff; box-shadow: 2px 2px 10px #ccc; }
        img { max-width: 300px; border-radius: 8px; }
        .info { text-align: left; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>{{ $superhero->hero_name }}</h1>
        <img src="{{ $superhero->photo_url }}" alt="Foto">
        <div class="info">
            <p><strong>Nombre Real:</strong> {{ $superhero->real_name }}</p>
            <p><strong>Biografía:</strong> {{ $superhero->additional_info }}</p>
        </div>
        <hr>
        <a href="{{ route('superheroes.index') }}">Volver al listado</a>
    </div>
</body>
</html>