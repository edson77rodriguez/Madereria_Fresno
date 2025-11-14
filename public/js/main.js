/**
 * Template Name: Dewi
 * Template URL: https://bootstrapmade.com/dewi-free-multi-purpose-html-template/
 * Updated: Aug 07 2024 with Bootstrap v5.3.3
 * Author: BootstrapMade.com
 * License: https://bootstrapmade.com/license/
 */

document.addEventListener('DOMContentLoaded', () => {
  "use strict";

  // Función de ayuda para seleccionar elementos
  const $ = (selector, all = false) => all ? document.querySelectorAll(selector) : document.querySelector(selector);

  /**
   * Inicializa todos los componentes de la plantilla.
   */
  function initComponents() {
    // Inicializa la navegación móvil
    initMobileNavigation($);
    
    // Inicializa los efectos de scroll
    initScrollEffects($);
    
    // Inicializa el preloader
    initPreloader($);
    
    // Inicializa la librería AOS para animaciones
    initAOS();
    
    // Inicializa GLightbox para popups de imágenes
    initGLightbox();
    
    // Inicializa PureCounter para los contadores animados
    initPureCounter();
    
    // Inicializa los sliders Swiper
    initSwipers($);
    
    // Inicializa los diseños de Isotope
    initIsotope($);
    
    // Inicializa el scroll a los enlaces con hash
    initHashLinkScrolling($);
    
    // Inicializa el scrollspy para resaltar el menú
    initScrollspy($);
    
    // Inicializa la carga perezosa (lazy loading)
    initLazyLoading();

    // Inicializar el formulario de WhatsApp
    initWhatsAppForm();
  }

  /**
   * Lógica para mostrar y ocultar el menú de navegación en dispositivos móviles.
   * @param {Function} $ - Función de ayuda para seleccionar elementos.
   */
  function initMobileNavigation($) {
    const mobileNavToggle = $('.mobile-nav-toggle');
    const navmenu = $('#navmenu');
    const body = document.body;

    if (!mobileNavToggle || !navmenu) return;

    // Crea el overlay de fondo si no existe
    let overlay = document.querySelector('.mobile-nav-overlay');
    if (!overlay) {
      overlay = document.createElement('div');
      overlay.className = 'mobile-nav-overlay';
      body.appendChild(overlay);
    }

    // Alterna el estado del menú
    function toggleMobileNav() {
      navmenu.classList.toggle('navmenu-active');
      mobileNavToggle.classList.toggle('bi-list');
      mobileNavToggle.classList.toggle('bi-x');
      body.classList.toggle('mobile-nav-active');
      overlay.style.display = navmenu.classList.contains('navmenu-active') ? 'block' : 'none';
    }

    // Cierra el menú móvil
    function closeMobileNav() {
      if (navmenu.classList.contains('navmenu-active')) {
        navmenu.classList.remove('navmenu-active');
        mobileNavToggle.classList.remove('bi-x');
        mobileNavToggle.classList.add('bi-list');
        body.classList.remove('mobile-nav-active');
        overlay.style.display = 'none';
      }
    }

    // Event listeners
    mobileNavToggle.addEventListener('click', (e) => {
      e.preventDefault();
      toggleMobileNav();
    });

    overlay.addEventListener('click', closeMobileNav);

    // Cierra el menú al hacer clic en un enlace del menú
    const navLinks = navmenu.querySelectorAll('a');
    navLinks.forEach(link => {
      link.addEventListener('click', (e) => {
        // Solo aplica para enlaces internos (hash)
        if (link.hash && document.querySelector(link.hash)) {
          e.preventDefault();
          closeMobileNav();
          // Espera a que el menú se cierre antes de hacer scroll
          setTimeout(() => {
            const target = document.querySelector(link.hash);
            if (target) {
              const yOffset = -80; // Ajusta según la altura de tu header fijo
              const y = target.getBoundingClientRect().top + window.pageYOffset + yOffset;
              window.scrollTo({ top: y, behavior: 'smooth' });
            }
          }, 350); // Debe coincidir con la transición del menú móvil
        } else {
          closeMobileNav();
        }
      });
    });

    // Opcional: Cierra el menú al hacer scroll
    // window.addEventListener('scroll', closeMobileNav);
  }

  /**
   * Lógica para los efectos visuales de scroll, como el cambio de color del encabezado.
   * @param {Function} $ - Función de ayuda para seleccionar elementos.
   */
  function initScrollEffects($) {
    // Efecto de scroll en el encabezado
    function toggleScrolled() {
      const body = $('body');
      const header = $('#header');
      if (!header || (!header.classList.contains('scroll-up-sticky') && 
          !header.classList.contains('sticky-top') && 
          !header.classList.contains('fixed-top'))) return;
          
      window.scrollY > 100 ? body.classList.add('scrolled') : body.classList.remove('scrolled');
    }
    
    document.addEventListener('scroll', toggleScrolled);
    window.addEventListener('load', toggleScrolled);

    // Botón para volver arriba (Scroll top button)
    const scrollTop = $('.scroll-top');
    if (scrollTop) {
      function toggleScrollTop() {
        window.scrollY > 100 ? scrollTop.classList.add('active') : scrollTop.classList.remove('active');
      }
      
      scrollTop.addEventListener('click', (e) => {
        e.preventDefault();
        window.scrollTo({ top: 0, behavior: 'smooth' });
      });
      
      window.addEventListener('load', toggleScrollTop);
      document.addEventListener('scroll', toggleScrollTop);
    }
  }

  /**
   * Oculta el preloader una vez que la página ha cargado por completo.
   * @param {Function} $ - Función de ayuda para seleccionar elementos.
   */
  function initPreloader($) {
    const preloader = $('#preloader');
    if (preloader) {
      window.addEventListener('load', () => preloader.remove());
    }
  }

  /**
   * Inicializa la librería AOS para animaciones al hacer scroll.
   */
  function initAOS() {
    if (window.AOS) {
      AOS.init({
        duration: 600,
        easing: 'ease-in-out',
        once: true,
        mirror: false
      });
    }
  }

  /**
   * Inicializa GLightbox para las galerías de imágenes.
   */
  function initGLightbox() {
    if (window.GLightbox) {
      GLightbox({ selector: '.glightbox' });
    }
  }

  /**
   * Inicializa PureCounter para los contadores numéricos animados.
   */
  function initPureCounter() {
    if (window.PureCounter) {
      new PureCounter();
    }
  }

  /**
   * Inicializa los sliders de Swiper.
   * @param {Function} $ - Función de ayuda para seleccionar elementos.
   */
  function initSwipers($) {
    if (!window.Swiper) return;

    $('.init-swiper', true).forEach(swiperElement => {
      const configEl = swiperElement.querySelector('.swiper-config');
      if (!configEl) return;
      
      let config;
      try {
        config = JSON.parse(configEl.innerHTML.trim());
      } catch (e) {
        config = {};
      }
      
      if (swiperElement.classList.contains('swiper-tab') && typeof initSwiperWithCustomPagination === 'function') {
        initSwiperWithCustomPagination(swiperElement, config);
      } else {
        new Swiper(swiperElement, config);
      }
    });
  }

  /**
   * Inicializa la librería Isotope para los filtros de portafolio.
   * @param {Function} $ - Función de ayuda para seleccionar elementos.
   */
  function initIsotope($) {
    if (!window.imagesLoaded || !window.Isotope) return;

    $('.isotope-layout', true).forEach(isotopeItem => {
      const layout = isotopeItem.getAttribute('data-layout') ?? 'masonry';
      const filter = isotopeItem.getAttribute('data-default-filter') ?? '*';
      const sort = isotopeItem.getAttribute('data-sort') ?? 'original-order';
      
      const container = isotopeItem.querySelector('.isotope-container');
      if (!container) return;
      
      imagesLoaded(container, function() {
        const initIsotope = new Isotope(container, {
          itemSelector: '.isotope-item',
          layoutMode: layout,
          filter: filter,
          sortBy: sort
        });
        
        isotopeItem.querySelectorAll('.isotope-filters li').forEach(filters => {
          filters.addEventListener('click', function() {
            const active = isotopeItem.querySelector('.isotope-filters .filter-active');
            if (active) active.classList.remove('filter-active');
            
            this.classList.add('filter-active');
            initIsotope.arrange({ filter: this.getAttribute('data-filter') });
            
            if (typeof AOS !== 'undefined') {
              AOS.refresh();
            }
          });
        });
      });
    });
  }

  /**
   * Maneja el scroll a las secciones al hacer clic en un enlace con hash (#).
   * @param {Function} $ - Función de ayuda para seleccionar elementos.
   */
  function initHashLinkScrolling($) {
    window.addEventListener('load', function() {
      if (window.location.hash) {
        const section = $(window.location.hash);
        if (section) {
          setTimeout(() => {
            const scrollMarginTop = getComputedStyle(section).scrollMarginTop;
            window.scrollTo({
              top: section.offsetTop - parseInt(scrollMarginTop),
              behavior: 'smooth'
            });
          }, 100);
        }
      }
    });
  }

  /**
   * Agrega el efecto de "scrollspy" para resaltar los enlaces del menú de navegación
   * al hacer scroll por la página.
   * @param {Function} $ - Función de ayuda para seleccionar elementos.
   */
  function initScrollspy($) {
    const navmenulinks = $('.navmenu a', true);
    if (!navmenulinks.length) return;

    function navmenuScrollspy() {
      navmenulinks.forEach(navmenulink => {
        if (!navmenulink.hash) return;
        
        const section = $(navmenulink.hash);
        if (!section) return;
        
        const position = window.scrollY + 200;
        if (position >= section.offsetTop && position <= (section.offsetTop + section.offsetHeight)) {
          navmenulinks.forEach(link => link.classList.remove('active'));
          navmenulink.classList.add('active');
        } else {
          navmenulink.classList.remove('active');
        }
      });
    }
    
    window.addEventListener('load', navmenuScrollspy);
    document.addEventListener('scroll', navmenuScrollspy);
  }

  /**
   * Implementa la carga perezosa (lazy loading) para imágenes y videos.
   */
  function initLazyLoading() {
    // Carga el video después de que la página ha cargado
    const video = document.querySelector('.video-container video');
    if (video && video.getAttribute('data-src')) {
      video.src = video.getAttribute('data-src');
      video.load();
    }
    
    // Lazy loading de imágenes usando IntersectionObserver
    if ('IntersectionObserver' in window) {
      const lazyImages = document.querySelectorAll('img[loading="lazy"]');
      if (!lazyImages.length) return;
      
      const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            const img = entry.target;
            img.src = img.getAttribute('src');
            observer.unobserve(img);
          }
        });
      });
      
      lazyImages.forEach(img => {
        imageObserver.observe(img);
      });
    }
  }

  /**
   * Maneja la lógica del formulario de contacto para enviar mensajes por WhatsApp.
   */
  function initWhatsAppForm() {
    const form = document.getElementById('whatsapp-form');
    if (!form) return;

    form.addEventListener('submit', function(event) {
      event.preventDefault();
      const name = form.querySelector('[name="name"]').value;
      const phone = form.querySelector('[name="phone"]').value;
      const product = form.querySelector('[name="product"]').value;
      const details = form.querySelector('[name="details"]').value;
      const numeroWhatsApp = '527262137434';
      
      const mensaje = `¡Hola, Maderería el Fresno!\n\nQuisiera realizar un pedido con los siguientes detalles:\n\nNombre: ${name}\nTeléfono: ${phone}\nProducto: ${product}\nEspecificaciones: ${details}\n\n¡Gracias!`;
      const mensajeCodificado = encodeURIComponent(mensaje);
      
      const urlWhatsApp = `https://api.whatsapp.com/send?phone=${numeroWhatsApp}&text=${mensajeCodificado}`;
      window.open(urlWhatsApp, '_blank');
      
      const sentMessage = form.querySelector('.sent-message');
      if (sentMessage) {
        sentMessage.style.display = 'block';
        setTimeout(() => sentMessage.style.display = 'none', 5000);
      }
      
      form.reset();
    });
  }

  // Llamada a la función principal para iniciar la página
  initComponents();
});