<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Superhéroes</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h1 class="text-center mb-4">🦸‍♂️ Lista de Superhéroes</h1>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="text-end mb-3">
        <a href="{{ route('superheroes.create') }}" class="btn btn-primary">
            ➕ Agregar nuevo
        </a>
    </div>

    <div class="row">
        @foreach($superheroes as $hero)
            <div class="col-md-4 mb-4">
                <div class="card shadow h-100">

                    <img src="{{ $hero->foto }}" class="card-img-top" style="height:250px; object-fit:cover;">

                    <div class="card-body">
                        <h5>{{ $hero->nombre_heroe }}</h5>
                        <p><strong>Nombre real:</strong> {{ $hero->nombre_real }}</p>
                    </div>

                    <div class="card-footer text-center">

                        <a href="{{ route('superheroes.show', $hero->id) }}" class="btn btn-info btn-sm">Ver</a>

                        <a href="{{ route('superheroes.edit', $hero->id) }}" class="btn btn-warning btn-sm">Editar</a>

                        <form action="{{ route('superheroes.destroy', $hero->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm"
                                onclick="return confirm('¿Estás seguro de eliminar este superhéroe?')">
                                Eliminar
                            </button>
                        </form>

                    </div>

                </div>
            </div>
        @endforeach
    </div>
    <p>Proyecto desarrollado en Laravel que permite visualizar una lista de superhéroes con un botón para agregar un nuevo superhéroe con los datos nombre real, nombre de superhéroe, URL de la imagen del superhéroe y la información del superhéroe. Cada superhéroe en la lista se puede ver, editar y eliminar.</p>

    <p class="text-center mb-4">Diego Alexis Quiroz Gaona</p>
    <p class="text-center mb-4">Diseño de aplicaciones web AL02994936</p>
        
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>