<h1>Fungi Milka</h1>
<nav class="nav-principal nav-img navbar navbar-expand-lg">

    <div class="container-fluid div-buttons">
        <button class="custom-toggler button-custom" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="toggler-line"></span>
            <span class="toggler-line"></span>
            <span class="toggler-line"></span>
        </button>
        <div class="logowidth">
            <a class="navbar-brand" href="#">
                    <!-- Fallback por si el navegador no soporta <picture> -->
                    <img id="logo" src="{{ asset('storage/imagenes/logo/fungimilka.png') }}" alt="Fungi Milka" class="img-fluid">
            </a>
        </div>
        <div class="position-relative w-100 justify-content-flex-end">
            <div class="collapse navbar-collapse position-lg-static top-100 navOne" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto pb-0 mb-lg-0 justify-content-center nav2do">
                    <li class="nav-item position-relative">
                        <a class="nav-link hover-underline-animation left"
                            href="{{ route('frontend.home') }}">INICIO</a>

                        <!-- Tooltip grande -->
                    </li>

                    <li class="nav-item position-relative">
                        <a class="nav-link hover-underline-animation left"
                            href="{{ route('frontend.tienda') }}">TIENDA</a>
                    </li>

                    <li class="nav-item position-relative">
                        <a class="nav-link hover-underline-animation left"
                            href="{{ route('frontend.contacto') }}">CONTACTANOS</a>

                        <!-- Tooltip grande -->
                    </li>

                    <li class="nav-item position-relative">
                        <a class="nav-link hover-underline-animation left"
                            href="{{ route('frontend.sobre-nosotros') }}">SOBRE NOSOTROS</a>

                        <!-- Tooltip grande -->
                    </li>
                </ul>
            </div>
        </div>
        <div class="dosiconos">
            <div class="dropdown-right div-button">
                @auth
                    <button title="Tu perfil" onclick="window.location.href='{{ route('perfil.index') }}'"
                        class="btn btn-outline-light">


                        <svg class="perfilicon icongreen" viewBox="0 0 24 24" width="24" height="24">

                            <path
                                d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                        </svg>
                    </button>
                @else
                    <button class="btn btn-outline-light" data-bs-toggle="modal" data-bs-target="#modalPerfil">
                        <svg class="perfilicon" viewBox="0 0 24 24" width="24" height="24">
                            <path
                                d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                        </svg>
                    </button>
                @endauth


            </div>

            <div class="carritobox">
                <button id="verCarrito" class="btn btn-primary" data-bs-toggle="offcanvas"
                    data-bs-target="#cartSidebar">
                    <svg class="carritoboton bi bi-cart3" xmlns="http://www.w3.org/2000/svg" width="16"
                        height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path
                            d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .49.598l-1 5a.5.5 0 0 1-.465.401l-9.397.472L4.415 11H13a.5.5 0 0 1 0 1H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M3.102 4l.84 4.479 9.144-.459L13.89 4zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2" />

                    </svg>
                    @if ($cantidadCarrito > 0)
                        <span class="mxh-badge mxh-badge--visible" id="contador">{{ $cantidadCarrito }}</span>
                    @endif
                </button>

            </div>
        </div>
    </div>
</nav>
