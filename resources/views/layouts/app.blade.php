<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Armonía Spa - Bienestar & Relajación')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; min-height: 100vh; display: flex; flex-direction: column; }
        main { flex: 1; }
        .navbar-spa { background-color: #2c4a3e; }
        .btn-spa { background-color: #2c4a3e; color: #fff; }
        .btn-spa:hover { background-color: #1f362d; color: #fff; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-spa shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('paginas.inicio') }}">🌿 Armonía Spa</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuSpa">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menuSpa">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('paginas.inicio') ? 'active fw-semibold' : '' }}" href="{{ route('paginas.inicio') }}">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('paginas.servicios') ? 'active fw-semibold' : '' }}" href="{{ route('paginas.servicios') }}">Servicios</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('turnos.create') ? 'active fw-semibold' : '' }}" href="{{ route('turnos.create') }}">Reservar Turno</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('turnos.index') ? 'active fw-semibold' : '' }}" href="{{ route('turnos.index') }}">Turnos Agendados</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('paginas.contacto') ? 'active fw-semibold' : '' }}" href="{{ route('paginas.contacto') }}">Contacto</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container my-4">
        @if (session('exito'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('exito') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('contenido')
    </main>

    <footer class="bg-dark text-light text-center py-3 mt-auto">
        <small>&copy; {{ date('Y') }} Armonía Spa - Sistema de Gestión de Turnos</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>