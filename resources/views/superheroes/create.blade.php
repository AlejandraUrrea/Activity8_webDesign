<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Superhéroe</title>
    <style>
        body { font-family: sans-serif; margin: 40px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; }
        input, textarea { width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; }
        .btn-save { background: #007bff; color: white; border: none; padding: 10px 20px; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Registrar Superhéroe</h2>
    <form action="{{ route('superheroes.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Nombre Real:</label>
            <input type="text" name="real_name" required>
        </div>
        <div class="form-group">
            <label>Nombre de Héroe:</label>
            <input type="text" name="hero_name" required>
        </div>
        <div class="form-group">
            <label>URL de la Foto:</label>
            <input type="url" name="photo_url" placeholder="https://ejemplo.com/foto.jpg" required>
        </div>
        <div class="form-group">
            <label>Información Adicional:</label>
            <textarea name="additional_info" rows="4" required></textarea>
        </div>
        <button type="submit" class="btn-save">Guardar Héroe</button>
        <a href="{{ route('superheroes.index') }}">Cancelar</a>
    </form>
</body>
</html>