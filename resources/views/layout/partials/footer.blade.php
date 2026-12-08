    <footer class="mt-3">
      <div class="header">
        <!--Waves Container-->
        <div>
          <svg
            class="waves"
            xmlns="http://www.w3.org/2000/svg"
            xmlns:xlink="http://www.w3.org/1999/xlink"
            viewBox="0 24 150 28"
            preserveAspectRatio="none"
            shape-rendering="auto"
          >
            <defs>
              <path
                id="gentle-wave"
                d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z"
              />
            </defs>
            <g class="parallax">
              <use
                xlink:href="#gentle-wave"
                x="48"
                y="0"
                fill="rgba(255,255,255,0.7)"
              />
              <use
                xlink:href="#gentle-wave"
                x="48"
                y="3"
                fill="rgba(255,255,255,0.5)"
              />
              <use
                xlink:href="#gentle-wave"
                x="48"
                y="5"
                fill="rgba(255,255,255,0.3)"
              />
              <use xlink:href="#gentle-wave" x="48" y="7" fill="#fff" />
            </g>
          </svg>
        </div>
        <!--Waves end-->
      </div>
      <!--Header ends-->

      <!--Content starts-->
      <!-- Footer del sitio -->
      <div class="container-footer">
        <div class="container p-4">
          <!-- Grid row -->
          <div class="row">
            <!-- Información del alumno / empresa -->
            <div class="col-lg-6 col-md-12 mb-4 mb-md-0">
              <div>
                <a class="navbar-brand" href="#">
                  <!-- Aquí podrías colocar un logo si quieres -->
                  <!-- <img src="{ asset('storage/imagenes/logo.png" alt="Logo" class="img-fluid"> -->
                </a>
              </div>
              <p style="color: black !important;" >
                Nos enfocamos en ofrecer productos de la mejor calidad para que
                estés siempre satisfecho.
              </p>
              <h2 style="color: black !important;" >Datos del Alumno</h2>
              <ul class="list-unstyled">
                <li><strong>Nombre:</strong> Rosario Florencia Urcullo</li>
                <li><strong>Edad:</strong> 19 años</li>
                <li><strong>Email:</strong> rosario.urcullo@davinci.edu.ar</li>
              </ul>
            </div>
            <!-- Fin columna alumno -->

            <!-- Navegación -->
            <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
              <h3 class="text-uppercase" style="color: black !important;">Navegación</h3>
              <ul class="list-unstyled mb-0">
                <li>
                  <a href="{{ route('frontend.home') }}" class="text-body">Inicio</a>
                </li>
                <li>
                  <a href="{{ route('frontend.tienda') }}" class="text-body">Tienda</a>
                </li>
                <li>
                  <a href="{{ route('frontend.contacto') }}" class="text-body">Unite a nosotros</a>
                </li>
                <li>
                  <p>Datos del alumno</p>
                </li>
              </ul>
            </div>
            <!-- Fin columna navegación -->

            <!-- Redes sociales -->
            <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
              <h3 class="text-uppercase">Redes sociales</h3>
              <ul class="list-unstyled">
                <li>
                  <a
                    href="https://instagram.com/"
                    target="_blank"
                    class="text-body"
                    >Instagram</a
                  >
                </li>
                <li>
                  <a
                    href="https://twitter.com/"
                    target="_blank"
                    class="text-body"
                    >Twitter</a
                  >
                </li>
                <li>
                  <a
                    href="https://youtube.com/"
                    target="_blank"
                    class="text-body"
                    >Youtube</a
                  >
                </li>
              </ul>
            </div>
            <!-- Fin columna redes sociales -->
          </div>
          <!-- Fin Grid row -->
        </div>
        <!-- Fin container -->

        <!-- Copyright -->
        <div
          class="text-center p-3"
          style="background-color: rgba(0, 0, 0, 0.05)"
        >
          © 2025 Copyright - Rosario Florencia Urcullo
        </div>
      </div>
    </footer>