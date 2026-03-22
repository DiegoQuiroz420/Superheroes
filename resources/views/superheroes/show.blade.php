<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle del Superhéroe</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="card shadow p-4 text-center">

        <h2 class="mb-3">{{ $superheroe->nombre_heroe }}</h2>

        <img src="{{ $superheroe->foto }}" class="img-fluid mb-3" style="max-height:300px; object-fit:cover;">

        <p><strong>Nombre real:</strong> {{ $superheroe->nombre_real }}</p>

        <p>{{ $superheroe->informacion }}</p>

        <div class="mt-3">
            <a href="{{ route('superheroes.index') }}" class="btn btn-secondary">⬅ Volver</a>
            <a href="{{ route('superheroes.edit', $superheroe->id) }}" class="btn btn-warning">Editar</a>
        </div>

    </div>

</div>

</body>
</html>