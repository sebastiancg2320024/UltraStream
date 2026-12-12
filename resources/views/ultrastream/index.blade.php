<!doctype html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta
      name="description"
      content="Catálogo de servicios de entretenimiento digital de UltraStream."
    />
    <title>UltraStream | Entretenimiento digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
    <script src="{{ asset('js/main.js') }}" defer></script>
  </head>
  <body>
    <header class="site-header">
      <a class="brand" href="{{ route('inicio') }}" aria-label="UltraStream, inicio"
        ><img src="{{ asset('img/Milogo.jpeg') }}" alt="Logo de UltraStream"
      /></a>
      <div class="header-actions">
        <span class="header-tag"
          ><span class="status-dot"></span> Catálogo digital</span
        >
        <a class="button button-outline" href="{{ route('login') }}"
          >♙ <span>Acceso admin</span></a
        >
      </div>
    </header>

    <div class="page-layout">
      <aside class="sidebar" id="sidebar">
        <div class="sidebar-heading">Explorar</div>
        <nav class="side-nav" aria-label="Navegación principal">
          <a class="side-link active" href="#catalogo" data-filter="Todos"
            ><span>▦</span> Todos los servicios</a
          >
          <a class="side-link" href="#catalogo" data-filter="Streaming"
            ><span>▷</span> Streaming</a
          >
          <a class="side-link" href="#catalogo" data-filter="Combos"
            ><span>✧</span> Combos</a
          >
          <a class="side-link" href="#catalogo" data-filter="Ofertas"
            ><span>♧</span> Ofertas</a
          >
        </nav>
        <div class="sidebar-note">
          <span class="note-icon">✦</span><strong>¿Necesitas ayuda?</strong>
          <p>
            Consulta la disponibilidad y recibe atención personalizada por
            WhatsApp.
          </p>
          <a href="#contacto">Contáctanos →</a>
        </div>
      </aside>

      <main class="main-content">
        <section class="hero">
          <div class="hero-copy">
            <span class="eyebrow"
              ><span class="status-dot"></span> TU ENTRETENIMIENTO, A UN
              CLIC</span
            >
            <h1>Todo lo que te gusta,<br /><span>en un solo lugar.</span></h1>
            <p>
              Explora nuestro catálogo de entretenimiento digital y encuentra la
              opción ideal para ti.
            </p>
            <a class="button button-primary" href="#catalogo"
              >Explorar servicios <span>→</span></a
            >
          </div>
          <div class="hero-logo">
    <img src="{{ asset('img/Milogo.png') }}" alt="Logo de UltraStream">
          </div>
        </section>

        <section class="catalog-section" id="catalogo">
          <div class="section-heading">
            <div>
              <span class="eyebrow">CATÁLOGO ULTRASTREAM</span>
              <h2>Descubre nuestros servicios</h2>
              <p>Selecciona un servicio para conocer sus detalles.</p>
            </div>
            <label class="search-box"
              ><span aria-hidden="true">⌕</span
              ><input
                id="buscador"
                type="search"
                placeholder="Buscar un servicio..."
                aria-label="Buscar un servicio"
              /><kbd>⌕</kbd></label
            >
          </div>
          <div class="filter-row" aria-label="Filtrar catálogo">
            <button class="filter-chip selected" data-filter="Todos">
              Todos
            </button>
            <button class="filter-chip" data-filter="Streaming">
              Streaming
            </button>
            <button class="filter-chip" data-filter="Combos">Combos</button>
            <button class="filter-chip" data-filter="Ofertas">Ofertas</button>
          </div>
          <div
            class="service-grid"
            id="lista-servicios"
            aria-live="polite"
          ></div>
          <p class="empty-state" id="sin-resultados" hidden>
            No encontramos servicios que coincidan con tu búsqueda.
          </p>
          <p class="price-note">
            Los precios y la disponibilidad pueden cambiar. Confirma la
            información antes de solicitar tu servicio.
          </p>
        </section>

        <section class="contact-banner" id="contacto">
          <div>
            <span class="eyebrow">ESTAMOS PARA AYUDARTE</span>
            <h2>¿Tienes alguna pregunta?</h2>
            <p>Comunícate con UltraStream y recibe atención personalizada.</p>
          </div>
          <a
            class="button button-whatsapp"
            data-whatsapp-general
            href="#contacto"
            >◉ Hablar por WhatsApp</a
          >
        </section>
        <footer class="footer">
          <div>
            <strong>ULTRASTREAM</strong>
            <p>Entretenimiento digital, fácil y a tu alcance.</p>
          </div>
          <div class="footer-links">
            <a href="#catalogo">Catálogo</a
            ><a href="{{ route('login') }}">Acceso administrador</a>
          </div>
          <p class="copyright">
            © <span id="anio"></span> UltraStream. Todos los derechos
            reservados.
          </p>
        </footer>
      </main>
    </div>

    <dialog
      class="service-dialog"
      id="detalle-dialog"
      aria-labelledby="detalle-nombre"
    >
      <button class="dialog-close" id="cerrar-dialog" aria-label="Cerrar">
        ×
      </button>
      <div class="dialog-content">
        <img id="detalle-imagen" src="" alt="" />
        <div>
          <span class="eyebrow">DETALLES DEL SERVICIO</span>
          <h2 id="detalle-nombre"></h2>
          <p id="detalle-descripcion"></p>
          <div class="detail-price" id="detalle-precio"></div>
          <h3>Características</h3>
          <ul id="detalle-caracteristicas"></ul>
          <a
            class="button button-whatsapp"
            id="detalle-whatsapp"
            href="#"
            target="_blank"
            rel="noopener"
            >◉ Consultar por WhatsApp</a
          >
        </div>
      </div>
    </dialog>
  </body>
</html>
