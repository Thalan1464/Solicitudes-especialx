<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Solicitudes Especiales')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="/">
                <i class="bi bi-file-earmark-text-fill"></i> Sistema académico 
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <img src="{{ asset('images/lain.png') }}" 
            alt="Lain" 
            style="position: fixed; bottom: 10px; right: 10px; width: 150px; opacity: 1; z-index: 1000;">

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('solicitudes_ex_especiales.*') ? 'active' : '' }}" 
                           href="#" 
                           id="navSolicitudes" 
                           role="button" 
                           data-bs-toggle="dropdown">
                            <i class="bi bi-clipboard-check"></i> Solicitudes Especiales
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navSolicitudes">
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('solicitudes_ex_especiales.index') ? 'active' : '' }}" 
                                   href="{{ route('solicitudes_ex_especiales.index') }}">
                                   <i class="bi bi-list-ul"></i> Mostrar
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('solicitudes_ex_especiales.create') ? 'active' : '' }}" 
                                   href="{{ route('solicitudes_ex_especiales.create') }}">
                                   <i class="bi bi-plus-circle"></i> Agregar
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navUser" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> Usuario
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navUser">
                            <li><a class="dropdown-item" href="#"><i class="bi bi-gear"></i> Configuración</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-box-arrow-right"></i> Cerrar Sesión</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    

    
    <main class="container-fluid py-4">
        @yield('content')
    </main>

    <footer class="bg-dark text-white py-3 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; 2025 Sistema Académico. Todos los derechos reservados.</p>
        </div>
    </footer>

   


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')
</body>
</html>
