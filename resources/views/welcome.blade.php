<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Maderería - El Fresno</title>
  <meta name="description" content="Maderería El Fresno en Valle de Bravo - Productos maderables de la más alta calidad para todos tus proyectos de construcción y carpintería">
  <meta name="keywords" content="maderería, madera, valle de bravo, construcción, carpintería, polines, vigas, triplay">

  <link rel="preload" href="{{ asset('fresno/fresno.png') }}" as="image">
  <link rel="preload" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" as="style">
  <link rel="preload" href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" as="style" crossorigin>

  <link href="{{ asset('fresno/fresno.png') }}" rel="icon">
  <link href="{{ asset('img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">



  <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" media="print" onload="this.media='all'">
  <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}" media="print" onload="this.media='all'">
  <link rel="stylesheet" href="{{ asset('vendor/aos/aos.css') }}" media="print" onload="this.media='all'">
  <link rel="stylesheet" href="{{ asset('vendor/glightbox/css/glightbox.min.css') }}" media="print" onload="this.media='all'">
  <link rel="stylesheet" href="{{ asset('vendor/swiper/swiper-bundle.min.css') }}" media="print" onload="this.media='all'">
  <noscript>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/aos/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/glightbox/css/glightbox.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/swiper/swiper-bundle.min.css') }}">
  </noscript>

  <link href="{{ asset('css/main.css') }}" rel="stylesheet" media="print" onload="this.media='all'">
  <noscript><link href="{{ asset('css/main.css') }}" rel="stylesheet"></noscript>

  <script src="{{ asset('vendor/modernizr/modernizr-custom.js') }}"></script>
</head>

<body class="index-page">

 <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">
      
      <a href="#hero" class="logo d-flex align-items-center me-auto">
        <img src="{{ asset('fresno/fresno.png') }}" alt="Logo de Maderería el Fresno" width="40" height="40">
        <h1 class="sitename">Maderería el Fresno</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="#hero" class="active">Inicio</a></li>
          <li><a href="#productos">Productos</a></li>
          <li><a href="#services">Servicios</a></li>
          <li><a href="#about">Nosotros</a></li>
          <li><a href="#contact">Contacto</a></li>
        </ul>
      </nav>
      
      <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>

      <a class="cta-btn" href="{{ auth()->check() ? App\Helpers\RedirectHelper::getDashboardRoute(auth()->user()->rol->nombre) : route('login') }}">
        {{ auth()->check() ? 'Ir a mi panel' : 'Iniciar sesión' }}
      </a>
    </div>
  </header>

  <main class="main">
    <section id="hero" class="hero section dark-background">
      <div class="video-container">
        <video autoplay muted loop playsinline data-src="{{ asset('fresno/fresno.mp4') }}">
          Tu navegador no soporta el tag de video.
        </video>
      </div>

      <div class="container d-flex flex-column align-items-center">
        <h2 data-aos="fade-up" data-aos-delay="100">La Calidad de la Madera Comienza Aquí</h2>
        <p data-aos="fade-up" data-aos-delay="200">Productos maderables de la más alta calidad para todos tus proyectos.</p>
        <div class="d-flex mt-4" data-aos="fade-up" data-aos-delay="300">
          <a href="#productos" class="btn-get-started">Ver Productos</a>
        </div>
      </div>
    </section>

    <section id="about" class="about section">
      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
            <h3>Nuestra historia, la pasión por la madera.</h3>
            <img src="{{ asset('fresno/fresno.png') }}" class="img-fluid rounded-4 mb-4" alt="Maderería el Fresno en Valle de Bravo" width="400" height="400" loading="lazy">
            <p>
              En Maderería el Fresno, ubicada en el corazón de Valle de Bravo, nuestra historia se entrelaza con la nobleza de la madera. Nacimos de una tradición familiar y una profunda pasión por este material, que consideramos el alma de cada proyecto. No somos solo una tienda, somos guardianes de un legado de calidad y servicio.
            </p>
            <p>
              Desde polines robustos hasta finas tablas de triplay, seleccionamos cada pieza con el cuidado y la dedicación que solo los años de experiencia pueden dar. Creemos que la madera es más que un simple material; es la base para crear hogares, espacios de trabajo y sueños. Nuestro compromiso es ofrecerte la mejor calidad, para que tus proyectos no solo se construyan, sino que perduren en el tiempo.
            </p>
          </div>
          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="250">
            <div class="content ps-0 ps-lg-5">
              <p class="fst-italic">
                Ofrecemos más que productos maderables; brindamos el soporte, el conocimiento y la confianza para que cada idea se convierta en una realidad.
              </p>
              <ul>
                <li><i class="bi bi-check-circle-fill"></i> <span>Maderas de la más alta calidad, seleccionadas con esmero.</span></li>
                <li><i class="bi bi-check-circle-fill"></i> <span>Asesoría personalizada para elegir el material perfecto para tu proyecto.</span></li>
                <li><i class="bi bi-check-circle-fill"></i> <span>Compromiso con el medio ambiente a través de prácticas sostenibles.</span></li>
              </ul>
              <p>
                Ven a conocernos y descubre por qué en Maderería el Fresno no solo vendemos madera, sino que construimos relaciones de confianza con cada cliente.
              </p>

              <div class="position-relative mt-4">
                <img src="{{ asset('fresno/madereria.webp') }}" class="img-fluid rounded-4" alt="Equipo de Maderería el Fresno" width="600" height="400" loading="lazy">
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="stats" class="stats section light-background">
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4">
          <div class="col-lg-3 col-md-6">
            <div class="stats-item d-flex align-items-center w-100 h-100">
              <i class="bi bi-emoji-smile color-blue flex-shrink-0"></i>
              <div>
                <span data-purecounter-start="0" data-purecounter-end="232" data-purecounter-duration="1" class="purecounter"></span>
                <p>Clientes Satisfechos</p>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <div class="stats-item d-flex align-items-center w-100 h-100">
              <i class="bi bi-journal-richtext color-orange flex-shrink-0"></i>
              <div>
                <span data-purecounter-start="0" data-purecounter-end="521" data-purecounter-duration="1" class="purecounter"></span>
                <p>Proyectos Entregados</p>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <div class="stats-item d-flex align-items-center w-100 h-100">
              <i class="bi bi-headset color-green flex-shrink-0"></i>
              <div>
                <span data-purecounter-start="0" data-purecounter-end="1463" data-purecounter-duration="1" class="purecounter"></span>
                <p>Horas de Asesoría</p>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <div class="stats-item d-flex align-items-center w-100 h-100">
              <i class="bi bi-people color-pink flex-shrink-0"></i>
              <div>
                <span data-purecounter-start="0" data-purecounter-end="15" data-purecounter-duration="1" class="purecounter"></span>
                <p>Miembros del Equipo</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="services" class="services section">
      <div class="container section-title" data-aos="fade-up">
        <h2>Nuestros Servicios</h2>
        <p>Servicios que facilitan tus proyectos</p>
      </div>
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-5">
          <div class="col-xl-4 col-md-6" data-aos="zoom-in" data-aos-delay="200">
            <div class="service-item">
              <div class="img">
                <img src="{{ asset('fresno/corte.jpg') }}" class="img-fluid" alt="Servicio de Corte y Cepillado de Madera" width="400" height="300" loading="lazy">
              </div>
              <div class="details position-relative">
                <div class="icon">
                  <i class="bi bi-gear"></i>
                </div>
                <a href="#" class="stretched-link">
                  <h3>Corte y Cepillado</h3>
                </a>
                <p>Ofrecemos servicios de corte y cepillado de precisión para que cada pieza de madera se ajuste perfectamente a las necesidades de tu proyecto.</p>
              </div>
            </div>
          </div>
          <div class="col-xl-4 col-md-6" data-aos="zoom-in" data-aos-delay="300">
            <div class="service-item">
              <div class="img">
                <img src="{{ asset('fresno/asesoria.webp') }}" class="img-fluid" alt="Asesoría para Proyectos con Madera" width="400" height="300" loading="lazy">
              </div>
              <div class="details position-relative">
                <div class="icon">
                  <i class="bi bi-chat-text"></i>
                </div>
                <a href="#" class="stretched-link">
                  <h3>Asesoría de Proyectos</h3>
                </a>
                <p>Nuestro equipo de expertos te ayudará a elegir los mejores materiales y soluciones para tu proyecto, garantizando un resultado excepcional.</p>
              </div>
            </div>
          </div>
          <div class="col-xl-4 col-md-6" data-aos="zoom-in" data-aos-delay="400">
            <div class="service-item">
              <div class="img">
                <img src="{{ asset('fresno/domicilio.jpg') }}" class="img-fluid" alt="Servicio de Entrega a Domicilio" width="400" height="300" loading="lazy">
              </div>
              <div class="details position-relative">
                <div class="icon">
                  <i class="bi bi-truck"></i>
                </div>
                <a href="#" class="stretched-link">
                  <h3>Entrega a Domicilio</h3>
                </a>
                <p>Llevamos tus materiales de forma segura y puntual hasta la puerta de tu hogar o lugar de trabajo en Valle de Bravo y alrededores.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="features" class="features section">
      <div class="container">
        <ul class="nav nav-tabs row d-flex" data-aos="fade-up" data-aos-delay="100">
          <li class="nav-item col-3">
            <a class="nav-link active show" data-bs-toggle="tab" data-bs-target="#features-tab-1">
              <i class="bi bi-tree"></i>
              <h4 class="d-none d-lg-block">Calidad Garantizada</h4>
            </a>
          </li>
          <li class="nav-item col-3">
            <a class="nav-link" data-bs-toggle="tab" data-bs-target="#features-tab-2">
              <i class="bi bi-people"></i>
              <h4 class="d-none d-lg-block">Atención Personalizada</h4>
            </a>
          </li>
          <li class="nav-item col-3">
            <a class="nav-link" data-bs-toggle="tab" data-bs-target="#features-tab-3">
              <i class="bi bi-card-checklist"></i>
              <h4 class="d-none d-lg-block">Amplio Catálogo</h4>
            </a>
          </li>
          <li class="nav-item col-3">
            <a class="nav-link" data-bs-toggle="tab" data-bs-target="#features-tab-4">
              <i class="bi bi-tools"></i>
              <h4 class="d-none d-lg-block">Soluciones a Medida</h4>
            </a>
          </li>
        </ul>
        <div class="tab-content" data-aos="fade-up" data-aos-delay="200">
          <div class="tab-pane fade active show" id="features-tab-1">
            <div class="row">
              <div class="col-lg-6 order-2 order-lg-1 mt-3 mt-lg-0">
                <h3>La más alta calidad en productos maderables.</h3>
                <p class="fst-italic">
                  En Maderería el Fresno, nos aseguramos de que cada pieza de madera cumpla con los estándares más exigentes de calidad y durabilidad.
                </p>
                <ul>
                  <li><i class="bi bi-check2-all"></i> <span>Maderas seleccionadas de origen responsable.</span></li>
                  <li><i class="bi bi-check2-all"></i> <span>Procesos de secado y curado óptimos para mayor resistencia.</span></li>
                  <li><i class="bi bi-check2-all"></i> <span>Texturas y acabados que realzan la belleza natural de la madera.</span></li>
                </ul>
                <p>
                  Nuestra garantía de calidad es el reflejo del compromiso que tenemos con cada uno de tus proyectos, grandes y pequeños.
                </p>
              </div>
              <div class="col-lg-6 order-1 order-lg-2 text-center">
                <img src="{{ asset('fresno/materia.jpg') }}" alt="Maderas de alta calidad" class="img-fluid" width="600" height="400" loading="lazy">
              </div>
            </div>
          </div>
          <div class="tab-pane fade" id="features-tab-2">
            <div class="row">
              <div class="col-lg-6 order-2 order-lg-1 mt-3 mt-lg-0">
                <h3>Te acompañamos en cada etapa de tu proyecto.</h3>
                <p>
                  Nuestro equipo de expertos está listo para brindarte la mejor asesoría, desde la elección del material hasta los detalles finales de tu proyecto.
                </p>
                <p class="fst-italic">
                  Cada cliente es único, y por eso ofrecemos una atención cercana y personalizada para entender tus necesidades.
                </p>
                <ul>
                  <li><i class="bi bi-check2-all"></i> <span>Recomendaciones expertas basadas en tu tipo de proyecto.</span></li>
                  <li><i class="bi bi-check2-all"></i> <span>Soluciones creativas para optimizar tus recursos.</span></li>
                  <li><i class="bi bi-check2-all"></i> <span>Un equipo siempre disponible para responder a tus preguntas.</span></li>
                </ul>
              </div>
              <div class="col-lg-6 order-1 order-lg-2 text-center">
                <img src="{{ asset('fresno/ase.png') }}" alt="Asesoría personalizada" class="img-fluid" width="600" height="400" loading="lazy">
              </div>
            </div>
          </div>
          <div class="tab-pane fade" id="features-tab-3">
            <div class="row">
              <div class="col-lg-6 order-2 order-lg-1 mt-3 mt-lg-0">
                <h3>Encuentra todo lo que necesitas en un solo lugar.</h3>
                <p>
                  Contamos con un amplio y variado catálogo de productos maderables, desde lo más básico hasta las maderas más especializadas.
                </p>
                <ul>
                  <li><i class="bi bi-check2-all"></i> <span>Polines, vigas y tablones para obra negra.</span></li>
                  <li><i class="bi bi-check2-all"></i> <span>Triplay, MDF y aglomerados para acabados y muebles.</span></li>
                  <li><i class="bi bi-check2-all"></i> <span>Herramientas, barnices y complementos para tu trabajo.</span></li>
                </ul>
                <p class="fst-italic">
                  No importa si eres un profesional o un entusiasta, en nuestra maderería encontrarás la solución perfecta.
                </p>
              </div>
              <div class="col-lg-6 order-1 order-lg-2 text-center">
                <img src="{{ asset('fresno/producto.jpg') }}" alt="Catálogo de productos maderables" class="img-fluid" width="600" height="400" loading="lazy">
              </div>
            </div>
          </div>
          <div class="tab-pane fade" id="features-tab-4">
            <div class="row">
              <div class="col-lg-6 order-2 order-lg-1 mt-3 mt-lg-0">
                <h3>Cortamos y preparamos la madera para ti.</h3>
                <p>
                  Ofrecemos servicios de corte y cepillado de precisión para que cada pieza se ajuste perfectamente a las dimensiones que necesitas.
                </p>
                <p class="fst-italic">
                  Nuestros equipos de alta tecnología garantizan acabados impecables y medidas exactas.
                </p>
                <ul>
                  <li><i class="bi bi-check2-all"></i> <span>Cortes rectos y angulares de precisión.</span></li>
                  <li><i class="bi bi-check2-all"></i> <span>Cepillado para superficies lisas y uniformes.</span></li>
                  <li><i class="bi bi-check2-all"></i> <span>Preparación de materiales para proyectos específicos.</span></li>
                </ul>
              </div>
              <div class="col-lg-6 order-1 order-lg-2 text-center">
                <img src="{{ asset('fresno/cortemedida.png') }}" alt="Servicios a la medida" class="img-fluid" width="600" height="400" loading="lazy">
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="productos" class="services-2 section light-background">
      <div class="container section-title" data-aos="fade-up">
        <h2>Catálogo de Productos</h2>
        <p>Descubre nuestra amplia variedad de maderas</p>
      </div>
      <div class="container">
        <div class="row gy-4">
          <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="service-item d-flex position-relative h-100">
              <i class="bi bi-box-seam icon flex-shrink-0"></i>
              <div>
                <h4 class="title"><a href="#" class="stretched-link">Polines y Vigas</a></h4>
                <p class="description">Productos estructurales de alta resistencia, perfectos para la construcción de techos, muros y cimientos.</p>
              </div>
            </div>
          </div>
          <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="service-item d-flex position-relative h-100">
              <i class="bi bi-rulers icon flex-shrink-0"></i>
              <div>
                <h4 class="title"><a href="#" class="stretched-link">Tablas y Tablones</a></h4>
                <p class="description">Madera de pino y otras especies, ideal para trabajos de carpintería, acabados y fabricación de muebles.</p>
              </div>
            </div>
          </div>
          <div class="col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="service-item d-flex position-relative h-100">
              <i class="bi bi-stack icon flex-shrink-0"></i>
              <div>
                <h4 class="title"><a href="#" class="stretched-link">Triplay y Aglomerados</a></h4>
                <p class="description">Materiales versátiles y económicos para la construcción de muros, estanterías y elementos decorativos.</p>
              </div>
            </div>
          </div>
          <div class="col-md-6" data-aos="fade-up" data-aos-delay="400">
            <div class="service-item d-flex position-relative h-100">
              <i class="bi bi-tools icon flex-shrink-0"></i>
              <div>
                <h4 class="title"><a href="#" class="stretched-link">Herramientas y Accesorios</a></h4>
                <p class="description">Todo lo que necesitas para tu proyecto, desde herramientas de corte hasta pegamentos y tornillos.</p>
              </div>
            </div>
          </div>
          <div class="col-md-6" data-aos="fade-up" data-aos-delay="500">
            <div class="service-item d-flex position-relative h-100">
              <i class="bi bi-truck icon flex-shrink-0"></i>
              <div>
                <h4 class="title"><a href="#" class="stretched-link">Entrega y Logística</a></h4>
                <p class="description">Servicio de entrega a domicilio para que tus materiales lleguen de forma segura y a tiempo a tu proyecto.</p>
              </div>
            </div>
          </div>
          <div class="col-md-6" data-aos="fade-up" data-aos-delay="600">
            <div class="service-item d-flex position-relative h-100">
              <i class="bi bi-house-door icon flex-shrink-0"></i>
              <div>
                <h4 class="title"><a href="#" class="stretched-link">Construcción y Acabados</a></h4>
                <p class="description">Asesoría especializada para la construcción y el acabado de proyectos, desde pequeñas reparaciones hasta obras completas.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="productos" class="portfolio section">
      <div class="container section-title" data-aos="fade-up">
        <h2>Nuestros Productos</h2>
        <p>Explora la variedad de maderas que tenemos para ti</p>
      </div>
      <div class="container">
        <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">
          <ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="100">
            <li data-filter="*" class="filter-active">Todo</li>
            <li data-filter=".filter-polines">Polines y Vigas</li>
            <li data-filter=".filter-tablas">Tablas y Tablones</li>
            <li data-filter=".filter-triplay">Triplay</li>
            <li data-filter=".filter-otros">Otros</li>
          </ul>
          <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">
            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-polines">
              <div class="portfolio-content h-100">
                <img src="{{ asset('fresno/polin.png') }}" class="img-fluid" alt="Polín de Madera" width="400" height="300" loading="lazy">
                <div class="portfolio-info">
                  <h4>Polín de Madera</h4>
                  <p>Ideal para estructuras y cimentación.</p>
                  <a href="{{ asset('fresno/polin.png') }}" title="Polín de Madera" data-gallery="portfolio-gallery-polines" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                  <a href="#" title="Ver Detalles" class="details-link"><i class="bi bi-link-45deg"></i></a>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-tablas">
              <div class="portfolio-content h-100">
                <img src="{{ asset('fresno/tabla.png') }}" class="img-fluid" alt="Tabla de Madera" width="400" height="300" loading="lazy">
                <div class="portfolio-info">
                  <h4>Tabla de Pino</h4>
                  <p>Perfecta para carpintería y acabados.</p>
                  <a href="{{ asset('fresno/tabla.png') }}" title="Tabla de Pino" data-gallery="portfolio-gallery-tablas" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                  <a href="#" title="Ver Detalles" class="details-link"><i class="bi bi-link-45deg"></i></a>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-triplay">
              <div class="portfolio-content h-100">
                <img src="{{ asset('fresno/triplay.png') }}" class="img-fluid" alt="Lámina de Triplay" width="400" height="300" loading="lazy">
                <div class="portfolio-info">
                  <h4>Triplay de Madera</h4>
                  <p>Ideal para muebles y paneles interiores.</p>
                  <a href="{{ asset('fresno/triplay.png') }}" title="Triplay de Madera" data-gallery="portfolio-gallery-triplay" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                  <a href="#" title="Ver Detalles" class="details-link"><i class="bi bi-link-45deg"></i></a>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-polines">
              <div class="portfolio-content h-100">
                <img src="{{ asset('fresno/viga.png') }}" class="img-fluid" alt="Viga de Madera" width="400" height="300" loading="lazy">
                <div class="portfolio-info">
                  <h4>Viga de Madera</h4>
                  <p>Para estructuras de gran resistencia.</p>
                  <a href="{{ asset('fresno/viga.png') }}" title="Viga de Madera" data-gallery="portfolio-gallery-polines" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                  <a href="#" title="Ver Detalles" class="details-link"><i class="bi bi-link-45deg"></i></a>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-otros">
              <div class="portfolio-content h-100">
                <img src="{{ asset('fresno/herramientas.png') }}" class="img-fluid" alt="Herramientas de Carpintería" width="400" height="300" loading="lazy">
                <div class="portfolio-info">
                  <h4>Kit de Herramientas</h4>
                  <p>Todo lo que necesitas para tu proyecto.</p>
                  <a href="{{ asset('fresno/herramientas.png') }}" title="Kit de Herramientas" data-gallery="portfolio-gallery-otros" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                  <a href="#" title="Ver Detalles" class="details-link"><i class="bi bi-link-45deg"></i></a>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-triplay">
              <div class="portfolio-content h-100">
                <img src="{{ asset('fresno/aglo.png') }}" class="img-fluid" alt="Lámina de Aglomerado" width="400" height="300" loading="lazy">
                <div class="portfolio-info">
                  <h4>Lámina de Aglomerado</h4>
                  <p>Material económico y versátil.</p>
                  <a href="{{ asset('fresno/aglo.png') }}" title="Lámina de Aglomerado" data-gallery="portfolio-gallery-triplay" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                  <a href="#" title="Ver Detalles" class="details-link"><i class="bi bi-link-45deg"></i></a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="contact" class="contact section">
      <div class="container section-title" data-aos="fade-up">
        <h2>Realiza tu Pedido</h2>
        <p>Completa el formulario y te atenderemos por WhatsApp para confirmar tu pedido.</p>
      </div>
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4">
          <div class="col-lg-6">
            <form id="whatsapp-form" class="php-email-form" data-aos="fade-up" data-aos-delay="500">
              <div class="row gy-4">
                <div class="col-md-12">
                  <input type="text" name="name" class="form-control" placeholder="Tu Nombre Completo" required>
                </div>
                <div class="col-md-12">
                  <input type="tel" class="form-control" name="phone" placeholder="Tu Número de WhatsApp" required>
                </div>
                <div class="col-md-12">
                  <input type="text" class="form-control" name="product" placeholder="Producto de interés (Ej: Polín de 4m)" required>
                </div>
                <div class="col-md-12">
                  <textarea class="form-control" name="details" rows="4" placeholder="Especificaciones o Mensaje Adicional (Ej: 10 piezas, cepillado, con envío...)" required></textarea>
                </div>
                <div class="col-md-12 text-center">
                  <div class="loading">Cargando...</div>
                  <div class="error-message"></div>
                  <div class="sent-message">¡Generando mensaje de WhatsApp!</div>
                  <button type="submit">Enviar Pedido por WhatsApp</button>
                </div>
              </div>
            </form>
          </div>
          <div class="col-lg-6">
            <div class="map-container" data-aos="fade-up" data-aos-delay="200">
              <h3 class="mb-3">Encuéntranos en Google Maps</h3>
              <div class="ratio ratio-16x9">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3767.149206198651!2d-100.01529122557404!3d19.183492728258525!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85cd493214b62287%3A0xcf82c611488c9735!2sMaderer%C3%ADa%20el%20Fresno!5e0!3m2!1sen!2smx!4v1723758257000!5m2!1sen!2smx" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer id="footer" class="footer dark-background">
    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6 footer-about">
          <a href="#hero" class="logo d-flex align-items-center">
            <img src="{{ asset('fresno/fresno.png') }}" alt="Logo de Maderería el Fresno" width="40" height="40" loading="lazy" style="max-height: 40px; margin-right: 10px;">
            <span class="sitename">Maderería el Fresno</span>
          </a>
          <div class="footer-contact pt-3">
            <p>El Fresno, Valle de Bravo</p>
            <p>Estado de México, México</p>
            <p class="mt-3"><strong>Teléfono:</strong> <span>+52 7262137434</span></p>
            <p><strong>Email:</strong> <span>contacto@madereriaelfresno.com</span></p>
          </div>
          <div class="social-links d-flex mt-4">
            <a href="#" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
            <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
            <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
            <a href="#" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Enlaces Útiles</h4>
          <ul>
            <li><i class="bi bi-chevron-right"></i> <a href="#hero">Inicio</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#about">Nosotros</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#services">Servicios</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#productos">Productos</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#contact">Contacto</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Nuestros Servicios</h4>
          <ul>
            <li><i class="bi bi-chevron-right"></i> <a href="#services">Corte y Cepillado</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#services">Asesoría de Proyectos</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#services">Entrega a Domicilio</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#productos">Polines y Vigas</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#productos">Triplay y Aglomerado</a></li>
          </ul>
        </div>

        <div class="col-lg-4 col-md-12 footer-newsletter">
          <h4>Boletín Informativo</h4>
          <p>¡Suscríbete a nuestro boletín para recibir noticias, ofertas y consejos sobre proyectos!</p>
          <form action="forms/newsletter.php" method="post" class="php-email-form">
            <div class="newsletter-form"><input type="email" name="email" placeholder="Tu correo electrónico"><input type="submit" value="Suscribirse"></div>
            <div class="loading">Cargando</div>
            <div class="error-message"></div>
            <div class="sent-message">¡Gracias por suscribirte!</div>
          </form>
        </div>
      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename">Maderería el Fresno</strong> <span>Todos los derechos reservados</span></p>
      <div class="credits">
        Diseñado por <a href="https://www.instagram.com/x_edsonj?igsh=Ynh0cXBsZXFpZDR6">EdRise</a>
      </div>
    </div>
  </footer>

  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center" aria-label="Volver arriba"><i class="bi bi-arrow-up-short"></i></a>

  <div id="preloader"></div>

  <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}" defer></script>
  <script src="{{ asset('vendor/php-email-form/validate.js') }}" defer></script>
  <script src="{{ asset('vendor/aos/aos.js') }}" defer></script>
  <script src="{{ asset('vendor/glightbox/js/glightbox.min.js') }}" defer></script>
  <script src="{{ asset('vendor/purecounter/purecounter_vanilla.js') }}" defer></script>
  <script src="{{ asset('vendor/swiper/swiper-bundle.min.js') }}" defer></script>
  <script src="{{ asset('vendor/imagesloaded/imagesloaded.pkgd.min.js') }}" defer></script>
  <script src="{{ asset('vendor/isotope-layout/isotope.pkgd.min.js') }}" defer></script>

  <script src="{{ asset('js/main.js') }}" defer></script>
</body>
</html>