<!doctype html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-PDDRVGMQ"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
    </script>
    {{-- Reemplazá la ruta por el archivo real de tu logo (o public/favicon.png) --}}
    <link rel="icon" type="image/png" href="{{ asset('storage/imagenes/logo/logo1.png') }}">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Finger+Paint&amp;family=Nunito:ital,wght@0,200..1000;1,200..1000&amp;family=Rubik+Microbe&amp;display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <title>@yield('title', 'Inicio') | Fungi Milka</title>
    @stack('styles')
</head>

<body class="container-fluid acatoy pagina-tienda">
    @include('layout.partials.flag')

    <header class="header-master sticky-top" style="z-index: 1080;">
        @include('layout.partials.navbar')
    </header>

    <main>
        @yield('content')
    </main>

    @include('layout.partials.footer')
    @include('layout.partials.modals')

    <script src="{{ asset('js/script.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>

    <script>
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: '¡Perfecto!',
                text: @json(session('success')),
                timer: 2000,
                showConfirmButton: false
            });
        @endif

        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: @json(session('error'))
            });
        @endif

        document.addEventListener("DOMContentLoaded", function() {
            const navLinks = document.querySelectorAll(".navbar-nav .nav-link");

            navLinks.forEach((link) => {
                link.addEventListener("click", function() {
                    const navbarCollapse = document.getElementById("navbarSupportedContent");
                    if (navbarCollapse) {
                        const bootstrapCollapse = bootstrap.Collapse.getOrCreateInstance(
                            navbarCollapse, {
                                toggle: false
                            });
                        bootstrapCollapse.hide();
                    }
                });
            });
        });
    </script>

    @stack('scripts')
</body>

</html>
