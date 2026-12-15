<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Minibiblioteca</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="d-flex flex-column min-vh-100">
        <header class="sticky-top bg-dark">
            <nav class="navbar navbar-expand-lg navbar-dark container">
                <a class="navbar-brand fw-bold" href="{{ route('index') }}">Minibiblioteca</a>
                <button class="navbar-toggler border-0" type="button"
                        data-bs-toggle="collapse" data-bs-target="#mainNav"
                        aria-controls="mainNav" aria-expanded="false" aria-label="Menú">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="mainNav">
                    <ul class="navbar-nav ms-auto align-items-lg-center">
                        <li class="nav-item"><a class="nav-link" href="{{ route('index') }}">Inicio</a></li>
                        @auth
                            @if(auth()->user()->role == 'admin')
                                <li class="nav-item"><a class="nav-link" href="{{ route('admin.index') }}">Panel</a></li>
                                <li class="nav-item"><a class="nav-link" href="{{ route('autor.index') }}">Autores</a></li>
                                <li class="nav-item"><a class="nav-link" href="{{ route('libro.index') }}">Libros</a></li>
                            @endif
                            <li class="nav-item">
                                <form method="post" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="nav-link border-0 bg-transparent">Cerrar sesión</button>
                                </form>
                            </li>
                        @else
                            <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Iniciar sesión</a></li>
                        @endauth
                    </ul>
                </div>
            </nav>
        </header>

        <main class="container py-5">
            <div class="row">
                <div class="col-lg-10 mx-auto">
                    @include('partials.mensajes')
                    @yield('content')
                </div>
            </div>
        </main>

        <footer class="bg-dark text-white py-4 mt-auto">
            <div class="container">
                <p class="mb-0">&copy; 2026 Minibiblioteca. Todos los derechos reservados.</p>
            </div>
        </footer>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>