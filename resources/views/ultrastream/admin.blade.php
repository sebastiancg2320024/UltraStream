<!doctype html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Panel administrativo | UltraStream</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}" />
  </head>
  <body class="admin-page">
    <header class="site-header">
      <a class="brand" href="{{ route('inicio') }}"
        ><img src="{{ asset('img/Milogo.jpeg') }}" alt="Logo de UltraStream"
      /></a>
      <div class="header-actions">
        <span class="header-tag">Vista previa del administrador</span
        ><a class="button button-outline" href="{{ route('login') }}">Cerrar vista</a>
      </div>
    </header>
    <div class="admin-layout">
      <aside class="admin-sidebar">
        <span class="eyebrow">ADMINISTRACIÓN</span>
        <a class="admin-nav active" href="#resumen">
        Resumen
        </a>
        <a class="admin-nav" href="#servicios">
        Administrar servicios
        </a>
        <a class="admin-nav" href="#combos">
        Administrar combos
        </a>
        <a class="admin-nav" href="#ofertas">
        Administrar ofertas
        </a>
        <a class="admin-nav" href="{{ route('inicio') }}">
        ↗ Ver catálogo
        </a>
      </aside>
      <main class="admin-main" id="resumen">
        <span class="eyebrow">PANEL DE CONTROL</span>
        <h1>Bienvenido a UltraStream</h1>
        <p class="admin-subtitle">
          Desde aquí se organizará la información comercial del catálogo.
        </p>
        <div class="stat-grid">
          <article class="stat-card">
            <span>Servicios de ejemplo</span><strong>06</strong
            ><small>Elementos incluidos en el prototipo</small>
          </article>
          <article class="stat-card">
            <span>Categorías previstas</span><strong>03</strong
            ><small>Streaming, combos y ofertas</small>
          </article>
          <article class="stat-card">
            <span>Estado del diseño</span
            ><strong class="stat-status">Front-end</strong
            ><small>Interfaz demostrativa</small>
          </article>
        </div>
        <section class="admin-panel" id="servicios">
          <div class="panel-heading">
            <div>
              <h2>Gestión de servicios</h2>
              <p>Vista de referencia de los servicios del catálogo.</p>
            </div>
            <button
    class="button button-primary"
    type="button"
    disabled
    style="
        opacity: 1;
        color: #ffffff;
        -webkit-text-fill-color: #ffffff;
        background: linear-gradient(100deg, #7139e8, #c13bdf);
        border: 1px solid #c78aff;
        box-shadow: 0 5px 25px rgba(155, 77, 255, 0.4);
        font-size: 15px;
        font-weight: 800;
    "
        >
            ＋ Nuevo servicio
          </button>
          </div>
          <div class="table-scroll">
            <table>
              <thead>
                <tr>
                  <th>Servicio</th>
                  <th>Categoría</th>
                  <th>Precio de referencia</th>
                  <th>Estado</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Netflix</td>
                  <td>Streaming</td>
                  <td>$14.000</td>
                  <td><span class="table-status">En catálogo</span></td>
                </tr>
                <tr>
                  <td>Disney+</td>
                  <td>Streaming</td>
                  <td>$13.000</td>
                  <td><span class="table-status">En catálogo</span></td>
                </tr>
                <tr>
                  <td>Prime Video</td>
                  <td>Streaming</td>
                  <td>$9.000</td>
                  <td><span class="table-status">En catálogo</span></td>
                </tr>
                <tr>
                  <td>HBO Max</td>
                  <td>Streaming</td>
                  <td>$9.000</td>
                  <td><span class="table-status">En catálogo</span></td>
                </tr>
                <tr>
                  <td>ViX</td>
                  <td>Streaming</td>
                  <td>$10.000</td>
                  <td><span class="table-status">En catálogo</span></td>
                </tr>
                <tr>
                  <td>Plex</td>
                  <td>Streaming</td>
                  <td>$10.000</td>
                  <td><span class="table-status">En catálogo</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>
        <section class="admin-panel" id="categorias">
          <h2>Gestión de categorías</h2>
          <p class="admin-subtitle">
            Categorías contempladas en el diseño del proyecto.
          </p>
          <div class="category-list">
            <span>Streaming</span><span>Combos</span><span>Ofertas</span>
          </div>
        </section>
        <p class="prototype-note">
          Esta pantalla es únicamente una propuesta visual. Los botones de
          gestión, el control de acceso y el almacenamiento de cambios requieren
          desarrollo del lado del servidor y conexión con MySQL.
        </p>
      </main>
    </div>
  </body>
</html>