<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Superhéroes</title>
    <style>
        body { font-family: sans-serif; margin: 40px; background-color: #f4f4f4; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #333; color: white; }
        img { border-radius: 50%; object-fit: cover; }
        .btn { padding: 5px 10px; text-decoration: none; border-radius: 3px; font-size: 13px; }
        .btn-add { background: #28a745; color: white; padding: 10px; display: inline-block; mb: 20px; }
        .btn-edit { background: #ffc107; color: black; }
        .btn-view { background: #17a2b8; color: white; }
        .btn-delete { background: #dc3545; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Superhéroes</h1>
    <a href="{{ route('superheroes.create') }}" class="btn btn-add">Registrar Nuevo Héroe</a>
    <br><br>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <table>
        <thead>
            <tr>
                <th>Foto</th>
                <th>Nombre Héroe</th>
                <th>Nombre Real</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($superheroes as $hero)
            <tr>
                <td><img src="{{ $hero->photo_url }}" width="50" height="50"></td>
                <td>{{ $hero->hero_name }}</td>
                <td>{{ $hero->real_name }}</td>
                <td>
                    <a href="{{ route('superheroes.show', $hero->id) }}" class="btn btn-view">Ver</a>
                    <a href="{{ route('superheroes.edit', $hero->id) }}" class="btn btn-edit">Editar</a>
                    <form action="{{ route('superheroes.destroy', $hero->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-delete" onclick="return confirm('¿Borrar?')">Borrar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>