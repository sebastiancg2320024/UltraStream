<!doctype html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Acceso administrativo | UltraStream</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}" />
    <script src="{{ asset('js/login.js') }}" defer></script>
  </head>
  <body class="admin-page">
    <header class="site-header login-header">
      <a class="brand login-brand" href="{{ route('inicio') }}" aria-label="UltraStream, volver al catálogo">
        <img src="{{ asset('img/Milogo.jpeg') }}" alt="Logo de UltraStream" />
      </a>
      <a class="button button-outline" href="{{ route('inicio') }}">
        ← Volver al catálogo
      </a>
    </header>
    <main class="auth-wrap">
      <section class="auth-card">
        <div class="auth-icon">♙</div>
        <span class="eyebrow">ÁREA PRIVADA</span>
        <h1>Inicio de sesión</h1>
        <p class="auth-intro">
          Ingresa tus credenciales para acceder a la administración de
          UltraStream.
        </p>
        <form id="form-login">
          <label for="correo">Correo electrónico</label
          ><input
            id="correo"
            name="correo"
            type="email"
            placeholder="admin@ultrastream.com"
            required
          /><label for="contrasena">Contraseña</label>
          <div class="password-field">
            <input
              id="contrasena"
              name="contrasena"
              type="password"
              placeholder="Ingresa tu contraseña"
              required
              minlength="6"
            /><button
              type="button"
              id="ver-clave"
              aria-label="Mostrar contraseña"
            >
              ◉
            </button>
          </div>
          <label class="remember"
            ><input type="checkbox" name="recordar" /> Recordarme</label
          ><button class="button button-primary submit-login" type="submit">
            Iniciar sesión →
          </button>
          <p id="mensaje-login" class="form-message" role="status"></p>
        </form>
        <p class="auth-footnote">
          Acceso restringido al administrador de UltraStream.
        </p>
        <p class="prototype-note">
          Prototipo visual: la autenticación real se implementará posteriormente
          con PHP y MySQL.
        </p>
      </section>
    </main>
  </body>
</html>
