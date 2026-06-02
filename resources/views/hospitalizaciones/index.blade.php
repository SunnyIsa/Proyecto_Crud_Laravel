<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">

</head>
<body>
    <nav class="navbar navbar-expand-lg bg-light">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('inicio') }}">Inicio</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav">
            <a class="nav-link" href="{{ route('hospitalizaciones.index') }}">Hospitalizaciones</a>
            </li>
            <li class="nav-item">
            <a class="nav-link" href="{{ route('pacientes.index') }}">Pacientes</a>
            </li>
            <li class="nav-item">
            <a class="nav-link" href="{{ route('salas.index') }}">Salas</a>
            </li>
            <li class="nav-item">
            <a class="nav-link" href="{{ route('tiposdiagnostico.index') }}">Tipos de Diagnostico</a>
            </li>
        </ul>
        </div>
    </div>
    </nav>
    <div>
    <h2>Hospitalizaciones</h2>
    <a class="btn btn-outline-success" href="{{ route('hospitalizaciones.create') }}">Nuevo</a>
    <table class="table table-striped">
        <thead>
            <th>ID</th>
            <th>PACIENTE</th>
            <th>FECHA DE INGRESO</th>
            <th>FECHA DE ALTA</th>
            <th>SALA</th>
            <th>ACCIONES</th>
        </thead>
        <tbody>
            @foreach($hospitalizaciones as $hospitalizacion)
            <tr>
                <td>{{ $hospitalizacion->id }}</td>
                <td>
                    {{ $hospitalizacion->paciente->nombre ?? 'Sin paciente' }}
                    {{ $hospitalizacion->paciente->apellido ?? '' }}
                </td>

                <td>
                    {{ $hospitalizacion->sala->nombre ?? 'Sin sala' }}
                </td>
                <td>{{ $hospitalizacion->fecha_ingreso }}</td>
                <td>
                    {{ $hospitalizacion->fecha_alta ?? 'Aún hospitalizado' }}
                </td>

                <td>
                    <a class="btn btn-outline-primary" href="{{ route('hospitalizaciones.edit', $hospitalizacion) }}">Editar</a>
                    <form action="{{ route('hospitalizaciones.destroy', $hospitalizacion) }}" method="POST" style="display">
                    @csrf @method('DELETE')    
                    <button class="btn btn-outline-danger">Eliminar</button>
                    </form>
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>

</body>
</html>