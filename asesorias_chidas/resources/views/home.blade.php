

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $titulo }}</title>

    <!-- VITE -->
</head>
<body>

    <div class="container">

        <header>
            <h1>{{ $titulo }}</h1>
        </header>

        <!-- ESTADO -->
        @if($activo)
            <p class="estado-activo">Estado: Activo</p>
        @else
            <p class="estado-inactivo">Estado: Inactivo</p>
        @endif

        <h2>Lista de usuarios</h2>

        <ul>
            @foreach($usuarios as $usuario)
                <li>{{ $usuario }}</li>
            @endforeach
        </ul>

        <footer>
            <p>Ejemplo académico con Laravel - Frontend básico</p>
        </footer>

    </div>

</body>
</html>





