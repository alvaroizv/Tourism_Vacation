<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TravelManager - @yield('title', 'Inicio')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root {
            --primary-color: #007bff;
            --secondary-color: #6c757d;
        }
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar {
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .hero-section {
            transition: transform 0.3s ease;
        }
        /* Clase para animar la entrada de tarjetas de paquetes */
        .fade-in-up {
            animation: fadeInUp 0.8s ease-out;
        }
/* Estilos extra para los botones de Auth */
.btn-auth-login {
    color: rgba(255,255,255,0.8) !important;
    font-weight: 500;
}
.btn-auth-login:hover {
    color: #fff !important;
}
.btn-auth-register {
    background-color: var(--primary-color);
    border: none;
    border-radius: 20px;
    padding: 6px 20px;
    font-weight: 600;
    transition: all 0.3s ease;
}
.btn-auth-register:hover {
    background-color: #0056b3;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0,123,255,0.3);
}
/* Efecto de línea inferior en links */
.nav-link {
    position: relative;
    margin: 0 5px;
}
.nav-link::after {
    content: '';
    position: absolute;
    width: 0;
    height: 2px;
    bottom: 0;
    left: 0;
    background-color: var(--primary-color);
    transition: width 0.3s ease;
}
.nav-link:hover::after {
    width: 100%;
}
    </style>
    @yield('custom-css')
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top py-3">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4 d-flex align-items-center" href="{{ route('vacation.main') }}">
            <i class="bi bi-airplane-engines-fill me-2 text-primary"></i>
            <span>Travel<span class="text-primary">Manager</span></span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('vacation.main') }}">Inicio</a>
                </li>
                @if(Auth::user() && Auth::user()->rol === 'admin')
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                        Paquetes
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark shadow-lg border-0 animate__animated animate__fadeInUp" aria-labelledby="navbarDropdown">
                        <li>
                            <a class="dropdown-item py-2" href="{{ route('vacation.list') }}">
                                <i class="bi bi-list-ul me-2"></i>Ver listado
                            </a>
                        </li>
                        <li><hr class="dropdown-divider opacity-10"></li>
                        <li>
                            <a class="dropdown-item py-2" href="{{ route('vacation.create') }}">
                                <i class="bi bi-plus-circle me-2"></i>Crear paquete
                            </a>
                        </li>
                    </ul>
                </li>
                @endif
        @auth
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('booking.index') }}">
                         
                    @if(Auth::user()->rol === 'admin')
                    Gestionar Reservas
                    @else
                    Mis Reservas
                    @endif
                        </a>
                </li>
            </ul>
        @endauth

            <div class="d-flex align-items-center gap-2">
    @auth
        <a href="{{ route('home') }}" class="btn btn-outline-primary px-4 shadow-sm fw-bold">
            <i class="bi bi-person-circle me-1"></i> {{ Auth::user()->name }}
        </a>
        
        {{-- Botón de salir con mejor visibilidad --}}
<form action="{{ route('logout') }}" method="POST" class="d-inline">
    @csrf
    <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3 shadow-sm ms-2" title="Cerrar Sesión">
        <i class="bi bi-box-arrow-right me-1"></i> Salir
    </button>
</form>
    @else
        <a href="{{ route('login') }}" class="btn btn-primary nav-link btn-auth-login border-0 text-white px-4 shadow-sm">
             Iniciar Sesión
        </a>
        <a href="{{ route('register') }}" class="btn btn-primary btn-auth-register text-white px-4 shadow-sm">
            Registrarse
        </a>
    @endauth
</div>
        </div>
    </div>
</nav>

    <main class="container my-5 animate__animated animate__fadeIn">

    @if(session('mensajeTexto') && !$errors->any())
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('mensajeTexto') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->has('mensajeTexto'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            {{ $errors->first('mensajeTexto') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
        @yield('content')
    </main>

    <footer class="bg-white text-center py-4 mt-auto border-top">
        <p class="text-muted mb-0">&copy; {{ date('Y') }} TravelManager - Gestión de Paquetes Vacacionales</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Animación simple al hacer scroll para los paquetes
        document.addEventListener("DOMContentLoaded", function() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate__animated', 'animate__fadeInUp');
                    }
                });
            });

            // Observar elementos con la clase .reveal
            document.querySelectorAll('.reveal').forEach((el) => observer.observe(el));
        });
    </script>
    @yield('custom-js')
</body>
</html>