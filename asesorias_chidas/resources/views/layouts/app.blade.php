
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="estilos.css">

    <style>
        :root {
            --utgz-green: #0f4c45;
            --utgz-green-dark: #0b3b36;
            --utgz-gold: #f3b51b;
            --utgz-amber: #f59b2f;
            --utgz-cream: #f6e7c8;
            --utgz-sand: #d9c59b;
            --utgz-burgundy: #7a1d2c;
            --utgz-text: #2b2622;
            --utgz-muted: #6e5b4b;
            --utgz-card: #fffaf0;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            margin: 0;
            background: radial-gradient(circle at top, #ffe3a6 0%, var(--utgz-cream) 42%, #f1d6a2 100%);
            color: var(--utgz-text);
        }

        nav {
            background-color: var(--utgz-green);
            padding: 10px 16px;
            border-bottom: 4px solid var(--utgz-gold);
        }

        nav a {
            color: #fdf4df;
            margin-right: 12px;
            text-decoration: none;
            font-weight: 600;
            letter-spacing: 0.2px;
        }

        nav a:hover {
            color: var(--utgz-gold);
        }

        .reddit-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 16px;
        }

        .reddit-card {
            background: var(--utgz-card);
            border: 1px solid var(--utgz-sand);
            border-radius: 6px;
        }

        .reddit-feed {
            display: grid;
            grid-template-columns: minmax(0, 2.2fr) minmax(0, 1fr);
            gap: 16px;
        }

        .reddit-post {
            display: grid;
            grid-template-columns: 56px 1fr;
            gap: 12px;
            padding: 12px;
        }

        .vote-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            font-size: 14px;
            color: var(--utgz-muted);
        }

        .vote-btn {
            border: none;
            background: transparent;
            font-weight: 700;
            color: var(--utgz-muted);
        }

        .post-meta {
            font-size: 12px;
            color: var(--utgz-muted);
        }

        .post-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .tag {
            display: inline-flex;
            align-items: center;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 12px;
            background: #f8edd3;
            color: var(--utgz-muted);
            border: 1px solid #f1d09a;
        }

        .sidebar-card {
            padding: 12px;
        }

        .sidebar-title {
            font-weight: 700;
            margin-bottom: 8px;
        }

        .btn-reddit {
            background: var(--utgz-burgundy);
            color: #fff;
            border: none;
        }

        .btn-reddit:hover {
            background: #5f1621;
            color: #fff;
        }

        @media (max-width: 992px) {
            .reddit-feed {
                grid-template-columns: 1fr;
            }
        }
    </style>
<meta charset="UTF-8">
    <title>@yield('titulo')</title>
    
</head>
<body>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<nav>
    <a href="{{ route('asesorias.app') }}">Asesorias</a>
    <a href="https://utgz.edu.mx/">Nosotros</a>
    <a href="{{ url('/#geocalizacion-section') }}">Geocalización</a>
    <span style="float:right;">
        @auth
            <span style="margin-right:10px;">{{ auth()->user()->name }}</span>
            @if (auth()->user()->role === \App\Models\User::ROLE_ADMIN)
                <a href="{{ route('admin.users') }}" style="margin-right:10px;">Admin</a>
                <a href="{{ route('admin.careers') }}" style="margin-right:10px;">Materias</a>
                <a href="{{ route('admin.files') }}" style="margin-right:10px;">Archivos</a>
            @endif
            @if (auth()->user()->role === \App\Models\User::ROLE_DOCENTE)
                <a href="{{ route('docentes.panel') }}" style="margin-right:10px;">Panel Docente</a>
            @endif
            <form action="{{ route('auth.logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-sm btn-light">Salir</button>
            </form>
        @else
            <a href="{{ route('auth.login') }}">Iniciar sesion</a>
        @endauth
    </span>
</nav>
<hr>
@yield('contenido')

</body>
</html>
