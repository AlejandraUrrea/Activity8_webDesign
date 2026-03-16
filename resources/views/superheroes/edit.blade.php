<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Héroe</title>
    <style>
        body { font-family: sans-serif; margin: 40px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; }
        input, textarea { width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; }
        .btn-update { background: #e67e22; color: white; border: none; padding: 10px 20px; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Editar Superhéroe: {{ $superhero->hero_name }}</h2>
    <form action="{{ route('superheroes.update', $superhero->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Nombre Real:</label>
            <input type="text" name="real_name" value="{{ $superhero->real_name }}" required>
        </div>
        <div class="form-group">
            <label>Nombre de Héroe:</label>
            <input type="text" name="hero_name" value="{{ $superhero->hero_name }}" required>
        </div>
        <div class="form-group">
            <label>URL de la Foto:</label>
            <input type="url" name="photo_url" value="{{ $superhero->photo_url }}" required>
        </div>
        <div class="form-group">
            <label>Información Adicional:</label>
            <textarea name="additional_info" rows="4" required>{{ $superhero->additional_info }}</textarea>
        </div>
        <button type="submit" class="btn-update">Actualizar Datos</button>
        <a href="{{ route('superheroes.index') }}">Volver</a>
    </form>
</body>
</html>