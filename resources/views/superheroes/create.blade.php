<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Superhéroe</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="card shadow p-4">
        <h2 class="text-center mb-4">➕ Agregar Superhéroe</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('superheroes.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nombre real</label>
                <input type="text" name="nombre_real" class="form-control" value="{{ old('nombre_real') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Nombre del superhéroe</label>
                <input type="text" name="nombre_heroe" class="form-control" value="{{ old('nombre_heroe') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">URL de la imagen</label>
                <input type="text" name="foto" class="form-control" value="{{ old('foto') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Información</label>
                <textarea name="informacion" class="form-control" rows="4">{{ old('informacion') }}</textarea>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('superheroes.index') }}" class="btn btn-secondary">⬅ Volver</a>
                <button type="submit" class="btn btn-success">Guardar</button>
            </div>
        </form>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>