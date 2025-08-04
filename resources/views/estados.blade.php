<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de estados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Tabla de estados</h1>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('crear_estado') }}" class="btn btn-primary mb-3">Crear Nuevo Consumible</a>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>tipo de estados</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($estados as $estado)
                    <tr>
                        <td>{{ $estado->id_estado}}</td>
                        <td>{{ $estado->tipo_estado }}</td>
                        <td>
                            <a href="{{ route('detalles_estado', $estado->id_estado) }}" class="btn btn-info btn-sm">Ver</a>
                            <a href="{{ route('editar_estado', $estado->id_estado) }}" class="btn btn-warning btn-sm">Editar</a>

                            <form action="{{ route('eliminar_estado', $estado->id_estado) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
