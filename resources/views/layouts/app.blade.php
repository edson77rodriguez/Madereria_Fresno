<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maderería el Fresno - @yield('title')</title>
    
    <!-- Metadatos SEO -->
    <meta name="description" content="Maderería el Fresno - Calidad y tradición en maderas finas para tus proyectos. Más de 25 años de experiencia en el sector.">
    <meta name="keywords" content="maderería, madera, carpintería, muebles, tableros, molduras, Valle de Bravo">
    <meta name="author" content="Maderería el Fresno">
    
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('fresno/favicon.ico') }}" type="image/x-icon">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}"> 
    
    <!-- Estilos personalizados -->
    <link rel="stylesheet" href="{{ asset('css/fresno.css') }}">

    <style>
        :root {
            --color-primary: #2b2118; /* Marrón muy oscuro */
            --color-secondary: #5a4a3a; /* Marrón medio */
            --color-accent: #c19a6b; /* Dorado cálido */
            --color-light: #f8f5f2; /* Beige claro */
            --color-white: #ffffff;
            --color-text: #333333;
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            --shadow-sm: 0 2px 8px rgba(0,0,0,0.08);
            --shadow-md: 0 4px 12px rgba(0,0,0,0.12);
            --shadow-lg: 0 8px 24px rgba(0,0,0,0.16);
            --border-radius: 8px;
        }
        
        /* Estilos base */
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--color-light);
            color: var(--color-text);
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
            color: var(--color-primary);
        }
        
        a {
            text-decoration: none;
            transition: var(--transition);
        }
        
        /* Header */
        .main-header {
            background-color: var(--color-white);
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            position: sticky;
            top: 0;
            z-index: 1030;
        }
        
        .main-header.scrolled {
            box-shadow: var(--shadow-md);
        }
        
        .navbar {
            padding: 1rem 0;
        }
        
        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
        }
        
        .brand-logo {
            height: 50px;
            transition: var(--transition);
        }
        
        .brand-text {
            display: flex;
            flex-direction: column;
            margin-left: 0.8rem;
        }
        
        .brand-name {
            font-size: 1.25rem;
            line-height: 1.2;
            font-weight: 700;
            color: var(--color-primary);
        }
        
        .brand-slogan {
            font-size: 0.7rem;
            opacity: 0.8;
            letter-spacing: 0.5px;
            color: var(--color-secondary);
        }
        
        .nav-link {
            font-weight: 500;
            color: var(--color-secondary);
            position: relative;
            padding: 0.5rem 1rem;
            margin: 0 0.2rem;
        }
        
        .nav-link:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: var(--color-accent);
            transition: var(--transition);
            transform: translateX(-50%);
        }
        
        .nav-link:hover:after,
        .nav-link.active:after {
            width: 80%;
        }
        
        .nav-link:hover {
            color: var(--color-primary);
        }
        
        /* Botones */
        .btn-madereria {
            background-color: var(--color-accent);
            color: var(--color-primary);
            border: none;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
            border-radius: var(--border-radius);
            transition: var(--transition);
            box-shadow: 0 2px 10px rgba(193, 154, 107, 0.3);
        }
        
        .btn-madereria:hover {
            background-color: #b38a5a;
            color: var(--color-primary);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(193, 154, 107, 0.4);
        }
        
        .btn-outline-madereria {
            border: 2px solid var(--color-accent);
            color: var(--color-accent);
            background: transparent;
            font-weight: 600;
            transition: var(--transition);
        }
        
        .btn-outline-madereria:hover {
            background-color: var(--color-accent);
            color: var(--color-primary);
        }
        
        /* Main content */
        main {
            flex: 1;
            padding: 2rem 0;
        }
        
        /* Footer */
        .main-footer {
            background-color: var(--color-primary);
            color: var(--color-light);
            padding: 4rem 0 2rem;
            position: relative;
            overflow: hidden;
        }
        
        .main-footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--color-accent), transparent);
        }
        
        .footer-logo {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            color: var(--color-accent);
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
            display: inline-block;
        }
        
        .footer-link {
            color: rgba(255,255,255,0.8);
            transition: var(--transition);
            display: inline-block;
            margin-bottom: 0.5rem;
        }
        
        .footer-link:hover {
            color: var(--color-accent);
            transform: translateX(5px);
        }
        
        .social-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.1);
            color: var(--color-light);
            border-radius: 50%;
            margin-right: 0.8rem;
            transition: var(--transition);
        }
        
        .social-icon:hover {
            background: var(--color-accent);
            color: var(--color-primary);
            transform: translateY(-3px);
        }
        
        .footer-divider {
            border-top: 1px solid rgba(255,255,255,0.1);
            margin: 2rem 0;
        }
        
        /* Back to top button */
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: var(--color-accent);
            color: var(--color-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            z-index: 99;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
        }
        
        .back-to-top.active {
            opacity: 1;
            visibility: visible;
        }
        
        .back-to-top:hover {
            background: var(--color-primary);
            color: var(--color-accent);
            transform: translateY(-5px);
        }
        
        /* Efectos visuales */
        .texture-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiPjxkZWZzPjxwYXR0ZXJuIGlkPSJwYXR0ZXJuIiB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHBhdHRlcm5Vbml0cz0idXNlclNwYWNlT25Vc2UiIHBhdHRlcm5UcmFuc2Zvcm09InJvdGF0ZSg0NSkiPjxyZWN0IHdpZHRoPSIyMCIgaGVpZ2h0PSIyMCIgZmlsbD0icmdiYSgwLDAsMCwwLjAxKSIvPjwvcGF0dGVybj48L2RlZnM+PHJlY3QgZmlsbD0idXJsKCNwYXR0ZXJuKSIgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIvPjwvc3ZnPg==');
            opacity: 0.3;
            pointer-events: none;
        }
        
        /* Responsive adjustments */
        @media (max-width: 992px) {
            .navbar-collapse {
                padding-top: 1rem;
            }
            
            .nav-item {
                margin-bottom: 0.5rem;
            }
            
            .footer-col {
                margin-bottom: 2rem;
            }
        }
        
        @media (max-width: 768px) {
            .brand-logo {
                height: 40px;
            }
            
            .brand-name {
                font-size: 1.1rem;
            }
            
            .brand-slogan {
                font-size: 0.6rem;
            }
            
            .main-footer {
                padding: 3rem 0 1.5rem;
            }
        }
        
        @media (max-width: 576px) {
            .navbar-brand {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .brand-text {
                margin-left: 0;
                margin-top: 0.5rem;
            }
            
            .btn-group {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .btn-group .btn {
                width: 100%;
            }
        }
    </style>
    @yield('styles')
</head>
<body>
    <!-- Header -->
    <header class="main-header sticky-top">
        <nav class="navbar navbar-expand-lg navbar-light bg-white">
            <div class="container">
                <a class="navbar-brand" href="{{ route('welcome') }}">
                    <img src="{{ asset('fresno/fresno.png') }}" alt="Logo de Maderería el Fresno" class="brand-logo me-2">
                    <div class="brand-text">
                        <span class="brand-name">Maderería el Fresno</span>
                        <span class="brand-slogan">Calidad y tradición en madera</span>
                    </div>
                </a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto align-items-lg-center">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('welcome') }}">Inicio</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('tienda.index') }}">Tienda</a>
                    </ul>
                    
                    <div class="d-flex align-items-center ms-lg-4 mt-3 mt-lg-0">
                        @auth
                            <a href="{{ route('carrito.index') }}" class="btn btn-outline-madereria me-2 position-relative">
                                <i class="fas fa-shopping-cart me-1"></i> Carrito
                                @if(Cart::count() > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    {{ Cart::count() }}
                                </span>
                                @endif
                            </a>
                            
                            <div class="dropdown">
                                <button class="btn btn-madereria dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-user-circle me-1"></i> Mi Cuenta
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                    <li><a class="dropdown-item" href="{{ App\Helpers\RedirectHelper::getDashboardRoute(auth()->user()->rol->nombre) }}"><i class="fas fa-tachometer-alt me-2"></i>Panel</a></li>
                                    <li><a class="dropdown-item" href="{{ route('cliente.perfil') }}"><i class="fas fa-user me-2"></i>Mi Perfil</a></li>
                                    <li><a class="dropdown-item" href=""><i class="fas fa-clipboard-list me-2"></i>Mis Pedidos</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('logout') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="dropdown-item"><i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        @else
                            <div class="btn-group">
                                <a href="{{ route('login') }}" class="btn btn-madereria">Iniciar Sesión</a>
                                <a href="{{ route('register') }}" class="btn btn-outline-madereria">Registrarse</a>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Contenido principal -->
    <main>
       
        
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="texture-overlay"></div>
        <div class="container position-relative">
            <div class="row">
                <div class="col-lg-4 mb-5 mb-lg-0 footer-col">
                    <h5 class="footer-logo">Maderería el Fresno</h5>
                    <p class="text-white-50 mt-3">Más de 25 años proporcionando maderas de la más alta calidad para proyectos residenciales y comerciales.</p>
                    
                    <div class="mt-4">
                        <a href="#" class="social-icon" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                        <a href="#" class="social-icon" aria-label="Pinterest"><i class="fab fa-pinterest"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-4 mb-4 mb-md-0 footer-col">
                    <h5 class="text-white mb-4">Enlaces</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ route('welcome') }}" class="footer-link">Inicio</a></li>
                        <li class="mb-2"><a href="{{ route('tienda.index') }}" class="footer-link">Tienda</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-4 mb-4 mb-md-0 footer-col">
                    <h5 class="text-white mb-4">Productos</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="footer-link">Maderas finas</a></li>
                        <li class="mb-2"><a href="#" class="footer-link">Tableros</a></li>
                        <li class="mb-2"><a href="#" class="footer-link">Molduras</a></li>
                        <li class="mb-2"><a href="#" class="footer-link">Pisos de madera</a></li>
                        <li class="mb-2"><a href="#" class="footer-link">Puertas y ventanas</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-4 footer-col">
                    <h5 class="text-white mb-4">Contacto</h5>
                    <address class="text-white-50">
                        <p class="d-flex align-items-start mb-3">
                            <i class="fas fa-map-marker-alt mt-1 me-2"></i>
                            <span>Av. del Fresno 123, Valle de Bravo<br>Estado de México, México</span>
                        </p>
                        <p class="d-flex align-items-center mb-3">
                            <i class="fas fa-phone-alt me-2"></i>
                            <span>+52 55 1234 5678</span>
                        </p>
                        <p class="d-flex align-items-center mb-3">
                            <i class="fas fa-envelope me-2"></i>
                            <span>contacto@madereriaelfresno.com</span>
                        </p>
                        <p class="d-flex align-items-center">
                            <i class="fas fa-clock me-2"></i>
                            <span>Lun-Vie: 9am - 6pm<br>Sab: 9am - 2pm</span>
                        </p>
                    </address>
                </div>
            </div>
            
            <div class="footer-divider"></div>
            
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <p class="text-white-50 mb-0">&copy; 2025 Maderería el Fresno. Todos los derechos reservados.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <a href="#" class="text-white-50 me-3">Política de privacidad</a>
                    <a href="#" class="text-white-50">Términos de servicio</a>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Botón para volver arriba -->
    <a href="#" class="back-to-top" aria-label="Volver arriba"><i class="fas fa-arrow-up"></i></a>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Scripts personalizados -->
    <script>
        // Back to top button
        const backToTopButton = document.querySelector('.back-to-top');
        
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                backToTopButton.classList.add('active');
                document.querySelector('.main-header').classList.add('scrolled');
            } else {
                backToTopButton.classList.remove('active');
                document.querySelector('.main-header').classList.remove('scrolled');
            }
        });
        
        backToTopButton.addEventListener('click', (e) => {
            e.preventDefault();
            window.scrollTo({top: 0, behavior: 'smooth'});
        });
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
        
        // Navbar link active state
        const navLinks = document.querySelectorAll('.nav-link');
        const sections = document.querySelectorAll('section');
        
        window.addEventListener('scroll', () => {
            let current = '';
            
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                
                if (pageYOffset >= sectionTop - 300) {
                    current = section.getAttribute('id');
                }
            });
            
            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href').includes(`#${current}`)) {
                    link.classList.add('active');
                }
            });
        });
        
        // Tooltips
        document.addEventListener('DOMContentLoaded', function() {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
    
    @yield('scripts')
</body>
</html>