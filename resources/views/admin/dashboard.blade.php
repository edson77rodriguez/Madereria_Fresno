<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('/assets/img/apple-icon.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('/assets/img/favicon.png') }}">

    <title>Dashboard - Maderería el Fresno</title>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="{{ asset('/css/alertify.min.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('/assets/css/soft-ui-dashboard.css?v=1.0.7') }}">
    <style>
        :root {
            --color-primary: #1f2833;
            --color-secondary: #2c3e50;
            --color-accent: #ffc107;
            --color-light: #f8f9fa;
            --color-white: #FFFFFF;
            --color-text: #2c3e50;
            --color-border: #E0E0E0;
            --transition: all 0.3s ease;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--color-light);
            color: var(--color-text);
        }

        /* Sidebar */
        .sidenav {
            background: linear-gradient(180deg, var(--color-primary) 0%, var(--color-secondary) 100%);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .sidenav-header {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .navbar-brand {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 100%;
        }

        .navbar-brand img {
            max-height: 48px;
            margin-bottom: 8px;
            margin-right: 0;
        }

        .navbar-brand span {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            color: var(--color-white);
            font-size: 1.2rem;
            text-align: center;
            white-space: normal;
            line-height: 1.2;
            max-width: 140px;
            display: block;
        }

        .nav-item {
            position: relative;
            margin-bottom: 5px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            border-radius: 8px;
            color: rgba(255, 255, 255, 0.8);
            margin: 0 10px;
            transition: var(--transition);
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: var(--color-white);
            transform: translateX(5px);
        }

        .nav-link.active {
            background-color: var(--color-white);
            color: var(--color-primary) !important;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .nav-link.active .nav-link-text {
            color: var(--color-primary) !important;
        }

        .nav-link .icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background-color: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            transition: var(--transition);
        }

        .nav-link.active .icon {
            background-color: var(--color-primary);
            color: var(--color-white);
        }

        .nav-link-text {
            font-size: 0.95rem;
            font-weight: 500;
            color: #F8F9FA;
            transition: var(--transition);
        }

        .nav-link:hover .nav-link-text,
        .nav-link.active .nav-link-text {
            color: var(--color-white);
        }

        /* Navbar superior */
        .navbar-main {
            background-color: var(--color-white);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border-radius: 12px;
            margin: 15px;
            padding: 10px 20px;
        }

        .breadcrumb {
            background-color: transparent;
            padding: 0;
            margin-bottom: 0;
        }

        .breadcrumb-item a {
            color: var(--color-secondary);
            text-decoration: none;
            font-weight: 500;
        }

        .breadcrumb-item.active {
            color: var(--color-text);
        }

        .main-content {
            background-color: var(--color-light);
            border-radius: 20px;
            margin-left: 270px;
            min-height: 100vh;
            transition: var(--transition);
        }

        @media (max-width: 992px) {
            .main-content {
                margin-left: 0;
            }
        }

        /* Tarjetas */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: var(--transition);
            margin-bottom: 20px;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background-color: var(--color-white);
            border-bottom: 1px solid var(--color-border);
            border-radius: 12px 12px 0 0 !important;
            padding: 15px 20px;
        }

        .card-title {
            font-weight: 600;
            color: var(--color-primary);
            margin-bottom: 0;
        }

        /* Botones */
        .btn-primary {
            background-color: var(--color-primary);
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 600;
            transition: var(--transition);
        }

        .btn-primary:hover {
            background-color: var(--color-secondary);
            transform: translateY(-2px);
        }

        .btn-outline-primary {
            border: 1px solid var(--color-primary);
            color: var(--color-primary);
            background-color: transparent;
            border-radius: 8px;
            transition: var(--transition);
        }

        .btn-outline-primary:hover {
            background-color: var(--color-primary);
            color: var(--color-white);
        }

        /* Gráficos */
        .chart-container {
            position: relative;
            height: 300px;
            padding: 15px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .navbar-brand span {
                font-size: 1rem;
            }

            .nav-link {
                padding: 10px 12px;
            }

            .nav-link-text {
                font-size: 0.85rem;
            }
        }
    </style>
</head>

<body class="g-sidenav-show bg-gray-100">

   <aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl fixed-start" id="sidenav-main">
    <div class="sidenav-header">
        <i class="fas fa-times p-3 cursor-pointer text-white opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
        <a class="navbar-brand m-0" href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('fresno/fresno.png') }}" class="navbar-brand-img" alt="main_logo">
            <span class="ms-2">Maderería el Fresno</span>
        </a>
    </div>
    <hr class="horizontal light mt-0 mb-2">
    <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <div class="icon icon-shape icon-sm text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-home text-sm"></i>
                    </div>
                    <span class="nav-link-text ms-1">Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/usuarios*') ? 'active' : '' }}" href="{{ route('admin.usuarios.index') }}">
                    <div class="icon icon-shape icon-sm text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-users text-sm"></i>
                    </div>
                    <span class="nav-link-text ms-1">Usuarios</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/productos*') ? 'active' : '' }}" href="{{ route('admin.productos.index') }}">
                    <div class="icon icon-shape icon-sm text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-box text-sm"></i>
                    </div>
                    <span class="nav-link-text ms-1">Productos</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/pedidos*') ? 'active' : '' }}" href="{{ route('admin.pedidos.index') }}">
                    <div class="icon icon-shape icon-sm text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-shopping-cart text-sm"></i>
                    </div>
                    <span class="nav-link-text ms-1">Pedidos</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/categorias*') ? 'active' : '' }}" href="{{ route('admin.categorias.index') }}">
                    <div class="icon icon-shape icon-sm text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-tag text-sm"></i>
                    </div>
                    <span class="nav-link-text ms-1">Catálogo</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/localizacion*') ? 'active' : '' }}" href="{{ route('admin.localizacion.index') }}">
                    <div class="icon icon-shape icon-sm text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-map-marker-alt text-sm"></i>
                    </div>
                    <span class="nav-link-text ms-1">Localización</span>
                </a>
            </li>
        </ul>
    </div>
    <div class="sidenav-footer mx-3 mt-3 pt-3">
        <div class="card bg-gradient-primary border-0 text-white">
            <div class="card-body text-center p-3">
                <h6 class="mb-0">¿Necesitas ayuda?</h6>
                <p class="text-sm mb-0">Contacta a nuestro equipo de soporte</p>
                <a href="https://www.instagram.com/x_edsonj?igsh=Ynh0cXBsZXFpZDR6" class="btn btn-white btn-sm w-100 mt-2">Contactar</a>
            </div>
        </div>
    </div>
</aside>

    <main class="main-content position-relative border-radius-lg">
        <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur">
            <div class="container-fluid py-1 px-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0">
                        <li class="breadcrumb-item text-sm"><a class="text-secondary" href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Panel de Control</li>
                    </ol>
                    <h6 class="font-weight-bold mb-0">Panel de Control</h6>
                </nav>
                <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
                    <div class="ms-md-auto pe-md-3 d-flex align-items-center">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input type="text" class="form-control" placeholder="Buscar...">
                        </div>
                    </div>
                    <ul class="navbar-nav justify-content-end">
                        <li class="nav-item d-flex align-items-center me-3">
                            <a class="btn btn-outline-primary btn-sm mb-0" href="{{ route('welcome') }}">Ir al sitio</a>
                        </li>
                        <li class="nav-item d-flex align-items-center">
                            <a href="#" class="nav-link text-body font-weight-bold px-0" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt me-sm-1"></i>
                                <span class="d-sm-inline d-none">Cerrar Sesión</span>
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        <div class="container-fluid py-4">
            @yield('content')
            @hasSection('content')
            @else
                <div class="container-fluid py-4">
                    @if(isset($estadisticas))
                        <div class="row mb-4">
                            <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                                <div class="card">
                                    <div class="card-body p-3">
                                        <div class="row">
                                            <div class="col-8">
                                                <div class="numbers">
                                                    <p class="text-sm mb-0 text-uppercase font-weight-bold">Ventas Hoy</p>
                                                    <h5 class="font-weight-bolder">${{ number_format($estadisticas['ventasHoy'], 2) }}</h5>
                                                    <p class="mb-0">
                                                        <span class="text-success text-sm font-weight-bolder">Ventas completas</span>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-4 text-end">
                                                <div class="icon icon-shape bg-gradient-primary shadow-primary text-center rounded-circle">
                                                    <i class="fas fa-dollar-sign text-white"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                                <div class="card">
                                    <div class="card-body p-3">
                                        <div class="row">
                                            <div class="col-8">
                                                <div class="numbers">
                                                    <p class="text-sm mb-0 text-uppercase font-weight-bold">Pedidos Pendientes</p>
                                                    <h5 class="font-weight-bolder">{{ $estadisticas['pedidosPendientes'] }}</h5>
                                                    <p class="mb-0">
                                                        <span class="text-warning text-sm font-weight-bolder">En espera</span>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-4 text-end">
                                                <div class="icon icon-shape bg-gradient-danger shadow-danger text-center rounded-circle">
                                                    <i class="fas fa-shopping-cart text-white"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                                <div class="card">
                                    <div class="card-body p-3">
                                        <div class="row">
                                            <div class="col-8">
                                                <div class="numbers">
                                                    <p class="text-sm mb-0 text-uppercase font-weight-bold">Total de Productos</p>
                                                    <h5 class="font-weight-bolder">{{ $estadisticas['totalProductos'] }}</h5>
                                                    <p class="mb-0">
                                                        <span class="text-success text-sm font-weight-bolder">En inventario</span>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-4 text-end">
                                                <div class="icon icon-shape bg-gradient-success shadow-success text-center rounded-circle">
                                                    <i class="fas fa-box-open text-white"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-sm-6">
                                <div class="card">
                                    <div class="card-body p-3">
                                        <div class="row">
                                            <div class="col-8">
                                                <div class="numbers">
                                                    <p class="text-sm mb-0 text-uppercase font-weight-bold">Clientes Registrados</p>
                                                    <h5 class="font-weight-bolder">{{ $estadisticas['totalClientes'] }}</h5>
                                                    <p class="mb-0">
                                                        <span class="text-success text-sm font-weight-bolder">Clientes en el sistema</span>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-4 text-end">
                                                <div class="icon icon-shape bg-gradient-warning shadow-warning text-center rounded-circle">
                                                    <i class="fas fa-users text-white"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="card">
                                <div class="card-header pb-0">
                                    <h6>Ventas mensuales</h6>
                                    <p class="text-sm mb-0">
                                        <i class="fas fa-arrow-up text-success"></i>
                                        <span class="font-weight-bold">15% más</span> que el mes pasado
                                    </p>
                                </div>
                                <div class="card-body p-3">
                                    <div class="chart">
                                        <canvas id="chart-line" class="chart-canvas" height="300"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="card-header pb-0">
                                    <h6>Categorías más vendidas</h6>
                                </div>
                                <div class="card-body p-3">
                                    <div class="chart">
                                        <canvas id="chart-pie" class="chart-canvas" height="300"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header pb-0">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h6>Pedidos recientes</h6>
                                        <a href="{{ route('admin.pedidos.index') }}" class="btn btn-sm btn-primary">Ver todos</a>
                                    </div>
                                </div>
                                <div class="card-body px-0 pt-0 pb-2">
                                    <div class="table-responsive p-0">
                                        <table class="table align-items-center mb-0">
                                            <thead>
                                                <tr>
                                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Pedido</th>
                                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Cliente</th>
                                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Estado</th>
                                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Total</th>
                                                    <th class="text-secondary opacity-7"></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        <div class="d-flex px-2 py-1">
                                                            <div class="d-flex flex-column justify-content-center">
                                                                <h6 class="mb-0 text-sm">#ORD-2412</h6>
                                                                <p class="text-xs text-secondary mb-0">12/05/2025</p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <p class="text-xs font-weight-bold mb-0">Juan Pérez</p>
                                                        <p class="text-xs text-secondary mb-0">juan@example.com</p>
                                                    </td>
                                                    <td class="align-middle text-center text-sm">
                                                        <span class="badge badge-sm bg-gradient-success">Completado</span>
                                                    </td>
                                                    <td class="align-middle text-center">
                                                        <span class="text-secondary text-xs font-weight-bold">$1,250.00</span>
                                                    </td>
                                                    <td class="align-middle">
                                                        <a href="{{ route('admin.pedidos.index') }}" class="text-secondary font-weight-bold text-xs" data-bs-toggle="tooltip" data-original-title="Ver detalle">
                                                            Detalle
                                                        </a>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('/assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('/assets/js/plugins/smooth-scrollbar.min.js') }}"></script>
    <script src="{{ asset('/assets/js/plugins/chartjs.min.js') }}"></script>
    <script src="{{ asset('/js/alertify.min.js') }}"></script>
    <script>
        var win = navigator.platform.indexOf('Win') > -1;
        if (win && document.querySelector('#sidenav-scrollbar')) {
            var options = {
                damping: '0.5'
            }
            Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
        }
    </script>
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <script src="{{ asset('/assets/js/soft-ui-dashboard.min.js?v=1.0.7') }}"></script>
    <script>
        // Scripts de gráficos
        var ctx1 = document.getElementById("chart-line")?.getContext("2d");
        var ctx2 = document.getElementById("chart-pie")?.getContext("2d");

        if (ctx1) {
            new Chart(ctx1, {
                type: "line",
                data: {
                    labels: ["Ene", "Feb", "Mar", "Abr", "May", "Jun", "Jul", "Ago", "Sep"],
                    datasets: [{
                        label: "Ventas",
                        tension: 0.4,
                        borderWidth: 3,
                        pointRadius: 3,
                        borderColor: "#1f2833",
                        backgroundColor: "rgba(31, 40, 51, 0.1)",
                        fill: true,
                        data: [50, 40, 300, 220, 500, 250, 400, 230, 500],
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false,
                        }
                    },
                    scales: {
                        y: {
                            grid: {
                                color: "rgba(0, 0, 0, 0.05)",
                                drawBorder: false,
                            },
                            ticks: {
                                callback: function(value) {
                                    return '$' + value;
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false,
                                drawBorder: false
                            }
                        },
                    },
                },
            });
        }

        if (ctx2) {
            new Chart(ctx2, {
                type: "pie",
                data: {
                    labels: ["Polines", "Triplay", "Tablas", "Vigas", "Otros"],
                    datasets: [{
                        data: [35, 25, 20, 15, 5],
                        backgroundColor: ["#1f2833", "#2c3e50", "#ffc107", "#A3B18A", "#F8F9FA"],
                        hoverOffset: 4
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right',
                        }
                    }
                },
            });
        }
    </script>
</body>

</html>