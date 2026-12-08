<!doctype html>
<html lang="es">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('storage/imagenes/logo/logo1.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
      href="https://fonts.googleapis.com/css2?family=Finger+Paint&amp;family=Nunito:ital,wght@0,200..1000;1,200..1000&amp;family=Rubik+Microbe&amp;display=swap"
      rel="stylesheet"
    >
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"
    >

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
      crossorigin="anonymous"
    >

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <title>@yield('title', 'Acceso') | Fungi Milka</title>
    @stack('styles')
  </head>

  <body class="container-fluid acatoy pagina-tienda">
    <header class="mt-0 w-100 sticky-top">
      @include('layoutAdmin.partials.navbarAdminLogin')
    </header>

    <main>
      @yield('content')
    </main>

    <!-- Modal de Perfil -->
    <div class="modal fade" id="modalPerfil" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content perfil-modal">
          <div class="modal-header">
            <h2 class="modal-title">Cuenta</h2>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
            ></button>
          </div>

          <div class="modal-body">
            <div class="perfil-opciones">
              <a role="button" href="{{ route('login') }}" class="btn btn-outline-primary w-100 mb-2">
                Iniciar sesión
              </a>
              <a role="button" href="{{ route('login.admin') }}" class="btn btn-outline-warning w-100 mb-2">
                Iniciar sesión admin
              </a>
              <a role="button" href="{{ route('register') }}" class="btn btn-outline-success w-100">
                Registrarse
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <footer class="mt-3">
      <div class="header">
        <div>
          <svg class="waves" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 24 150 28" preserveAspectRatio="none" shape-rendering="auto">
            <defs>
              <path id="gentle-wave" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z" />
            </defs>
            <g class="parallax">
              <use xlink:href="#gentle-wave" x="48" y="0" fill="rgba(255,255,255,0.7)" />
              <use xlink:href="#gentle-wave" x="48" y="3" fill="rgba(255,255,255,0.5)" />
              <use xlink:href="#gentle-wave" x="48" y="5" fill="rgba(255,255,255,0.3)" />
              <use xlink:href="#gentle-wave" x="48" y="7" fill="#fff" />
            </g>
          </svg>
        </div>
      </div>

      <div class="container-footer">
        <div class="container p-4">
          <div class="row">
            <div class="col-lg-6 col-md-12 mb-4 mb-md-0">
              <p>Nos enfocamos en ofrecer productos de la mejor calidad para que estés siempre satisfecho.</p>
              <h2>Datos del Alumno</h2>
              <ul class="list-unstyled">
                <li><strong>Nombre:</strong> Rosario Florencia Urcullo</li>
                <li><strong>Edad:</strong> 21 años</li>
                <li><strong>Email:</strong> rosario.urcullo@davinci.edu.ar</li>
              </ul>
            </div>

            <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
              <h3 class="text-uppercase">Navegación</h3>
              <ul class="list-unstyled mb-0">
                <li><a href="{{ url('/') }}" class="text-body">Inicio</a></li>
                <li><a href="{{ route('frontend.tienda') }}" class="text-body">Tienda</a></li>
                <li><a href="{{ route('login') }}" class="text-body">Iniciar sesión</a></li>
                <li><a href="{{ route('register') }}" class="text-body">Registrarse</a></li>
              </ul>
            </div>

            <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
              <h3 class="text-uppercase">Redes sociales</h3>
              <ul class="list-unstyled">
                <li><a href="https://instagram.com/" target="_blank" class="text-body">Instagram</a></li>
                <li><a href="https://twitter.com/" target="_blank" class="text-body">Twitter</a></li>
                <li><a href="https://youtube.com/" target="_blank" class="text-body">Youtube</a></li>
              </ul>
            </div>
          </div>
        </div>

        <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.05);">
          © 2025 Copyright - Rosario Florencia Urcullo
        </div>
      </div>
    </footer>

    <script src="{{ asset('js/script.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <script>
      @if(session('success'))
        Swal.fire({ icon: 'success', title: '¡Perfecto!', text: @json(session('success')), timer: 2000, showConfirmButton: false });
      @endif

      @if(session('error'))
        Swal.fire({ icon: 'error', title: 'Oops...', text: @json(session('error')) });
      @endif

      document.addEventListener("DOMContentLoaded", function () {
        const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
        navLinks.forEach(link => {
          link.addEventListener('click', function () {
            const navbarCollapse = document.getElementById('navbarSupportedContent');
            if (navbarCollapse) {
              const bootstrapCollapse = bootstrap.Collapse.getOrCreateInstance(navbarCollapse, { toggle: false });
              bootstrapCollapse.hide();
            }
          });
        });
      });
    </script>

    @stack('scripts')
  </body>
</html>