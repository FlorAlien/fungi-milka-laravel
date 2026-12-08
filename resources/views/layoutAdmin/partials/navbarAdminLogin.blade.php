<header class="header-master sticky-top" style="z-index: 1080; margin: 0 !important;">
    <h1>Fungi Milka</h1>
    <nav class="nav-principal nav-img navbar navbar-expand-lg">
        <div class="container-fluid div-buttons">
            <button
                class="custom-toggler button-custom"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent"
                aria-expanded="false"
                aria-label="Toggle navigation"
            >
                <span class="toggler-line"></span>
                <span class="toggler-line"></span>
                <span class="toggler-line"></span>
            </button>

            <div class="logowidth">
                <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
                    <img id="logo" src="{{ asset('storage/imagenes/logo/fungimilka.png') }}" alt="Fungi Milka" class="img-fluid">

                </a>
            </div>

            <div class="position-relative w-100 justify-content-flex-end">
                <div
                    class="collapse navbar-collapse position-lg-static top-100 navOne"
                    id="navbarSupportedContent"
                >
                    <ul class="navbar-nav me-auto pb-0 mb-lg-0 justify-content-center nav2do">
                        <li class="nav-item position-relative">
                            <a class="nav-link hover-underline-animation left" href="{{ route('frontend.home') }}">INICIO</a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="dosiconos d-flex align-items-center justify-end gap-2">
                <div class="dropdown-right div-button">
                    @auth
                        {{-- Botón Perfil Admin (si tenés ruta de perfil, reemplazá '#' por route('admin.perfil')) --}}
                        <button title="Tu perfil" onclick="window.location.href='#'" class="btn btn-outline-light">
                            <svg class="perfilicon icongreen" viewBox="0 0 24 24" width="24" height="24">
                                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                            </svg>
                        </button>
                    @else
                        <button class="btn btn-outline-light d-flex justify-end" data-bs-toggle="modal" data-bs-target="#modalPerfil">
                            <svg class="perfilicon" viewBox="0 0 24 24" width="24" height="24">
                                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                            </svg>
                        </button>
                    @endauth
                </div>

                {{-- Botón Cerrar Sesión de Laravel --}}
                @auth
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Cerrar sesión">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>
</header>