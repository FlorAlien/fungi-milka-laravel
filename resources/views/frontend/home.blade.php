@extends('layout.template')
@section('title', 'Inicio')
@section('content')

    <section class="mx-auto home-responsive align-items-center " id="home">
        <div class="hero-card">
            <svg class="star-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 0L14.59 9.41L24 12L14.59 14.59L12 24L9.41 14.59L0 12L9.41 9.41L12 0Z" fill="#F3A93B" />
            </svg>

            <div class="hero-content">
                <h2 class="hero-title">¡CONOCE AL MUNDO FUNGI!</h2>
                <p class="hero-description">
                    Los hongos son organismos fascinantes con una gran diversidad de formas y funciones en la naturaleza.
                </p>
                <a href="{{ route('frontend.tienda') }}" class="hero-btn">EXPLORAR MÁS</a>
            </div>
        </div>
        <div id="carouselExampleFade" class="carousel slide carousel-fade div-renponsive" data-bs-ride="carousel">

            <div class="carousel-indicators" style="display: flex; flex-direction: column; align-items: center;">
                <div>
                    <button type="button" data-bs-target="#carouselExampleFade" data-bs-slide-to="0" class="active"
                        aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#carouselExampleFade" data-bs-slide-to="1"
                        aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#carouselExampleFade" data-bs-slide-to="2"
                        aria-label="Slide 3"></button>
                </div>
            </div>

            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="d-block w-100" src="{{ asset('storage/imagenes/background/back-home-1.jpg') }}"
                        alt="Mundo Fungi Fungi Milka - Slide 1">
                </div>
                <div class="carousel-item">
                    <img class="d-block w-100" src="{{ asset('storage/imagenes/background/back-home-2.jpg') }}"
                        alt="Mundo Fungi Fungi Milka - Slide 2">
                </div>
                <div class="carousel-item">
                    <img class="d-block w-100" src="{{ asset('storage/imagenes/background/back-home-3.jpg') }}"
                        alt="Mundo Fungi Fungi Milka - Slide 3">
                </div>
            </div>
        </div>
    </section>

    <!-- Banner Separador -->
    <section class="bannerseparador aura-container cloud-wrapper fn-diag-grid-wrapper">
        <img src="{{ asset('storage/imagenes/polaroids/polaroid1polaroid-1.jpg') }}"
            class="fn-float-sticker fn-sticker-top-right" alt="">
        <img src="{{ asset('storage/imagenes/polaroids/polaroid2.png') }}"
            class="fn-float-sticker fn-float-sticker2 fn-sticker-bottom-left" alt="">
        <img src="{{ asset('storage/imagenes/polaroids/polaroid3.png') }}"
            class="fn-float-sticker fn-sticker-mid-right" alt="">
        <img src="{{ asset('storage/imagenes/polaroids/polaroid4.png') }}"
            class="fn-float-sticker fn-float-sticker2 fn-sticker-mid-left" alt="">
        <p class="aura">Mundo oculto</p>
        <h2>¿Que calidad brindamos?</h2>
        <div class="fn-diag-grid-wrapper">

            <div class="fn-diag-card-item">
                <div class="fn-diag-card-badge"></div>
                <h3 class="fn-diag-card-title">Cuerpo fructífero</h3>
                <p class="fn-diag-card-text">Solo hongo. Nada más.
                    Nosotros usamos 100% cuerpo fructífero natural, sin aditivos ni conservantes.</p>
            </div>

            <div class="fn-diag-card-item">
                <div class="fn-diag-card-badge">🎨</div>
                <h3 class="fn-diag-card-title">Cultivo organico</h3>
                <p class="fn-diag-card-text">Con certificado orgánico internacional. Nuestros hongos están cultivados sin
                    químicos sintéticos, con respeto ambiental y trazabilidad.</p>
            </div>

            <div class="fn-diag-card-item">
                <div class="fn-diag-card-badge">🔒</div>
                <h3 class="fn-diag-card-title">Análisis de laboratorio</h3>
                <p class="fn-diag-card-text">Nuestros hongos, analizados por el IPATEC (CONICET).</p>
            </div>

            <div class="fn-diag-card-item">
                <div class="fn-diag-card-badge">⚡</div>
                <h3 class="fn-diag-card-title">Activados con vapor</h3>
                <p class="fn-diag-card-text">
                    Utilizamos vapor y temperatura controlada para procesar el hongo, facilitando el acceso a sus compuestos
                    activos y mejorando su aprovechamiento por el organismo.</p>
            </div>

        </div>
        <div class="banner-content info-fungi">
            <h2>¿Queres saber más?</h2>
            <p>
                Conoce nuestra historia y de forma detallada el proceso de nuestros productos
            </p>
            <a href="{{ route('frontend.sobre-nosotros') }}" class="btn-banner">Ver más</a>
        </div>
        <!-- SEPARADOR DE PAPEL RASGADO -->
        <div class="fn-paper-divider">
            <img src="{{ asset('storage/imagenes/background/hol.png') }}" alt="Papel rasgado">
        </div>
    </section>

    <!-- Productos Destacados -->
    <section id="destacados" class="container my-5">
        <div class="flag">
            <h2 class="text-center mb-4">
                <span>Conocé nuestros</span> productos destacados
            </h2>
        </div>

        @if ($destacados->isEmpty())
            <p class="text-center">Todavía no hay productos destacados para mostrar.</p>
        @else
            @php
                $carruseles = [
                    [
                        'id'          => 'carouselProductosLg',
                        'visibilidad' => 'd-none d-lg-block',
                        'por_slide'   => 4,
                        'row_class'   => 'row justify-content-center box_create',
                        'card_class'  => 'producto col-lg-3 mb-4',
                    ],
                    [
                        'id'          => 'carouselProductosMd',
                        'visibilidad' => 'd-none d-md-block d-lg-none',
                        'por_slide'   => 3,
                        'row_class'   => 'row justify-content-center box_create',
                        'card_class'  => 'producto col-md-4 mb-4',
                    ],
                    [
                        'id'          => 'carouselProductosSm',
                        'visibilidad' => 'd-block d-md-none',
                        'por_slide'   => 1,
                        'row_class'   => 'd-flex justify-content-center',
                        'card_class'  => 'producto w-75',
                    ],
                ];
            @endphp

            @foreach ($carruseles as $carrusel)
                <div id="{{ $carrusel['id'] }}"
                     class="carousel slide carousel-productos {{ $carrusel['visibilidad'] }}"
                     data-bs-ride="carousel"
                     data-bs-interval="4000">

                    <div class="carousel-inner">
                        @foreach ($destacados->chunk($carrusel['por_slide']) as $grupo)
                            <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                <div class="{{ $carrusel['row_class'] }}">
                                    @foreach ($grupo as $producto)
                                        @php
                                            $primera    = $producto->imagenes->get(0);
                                            $segunda    = $producto->imagenes->get(1);
                                            $fallback   = asset('storage/imagenes/default.jpg');
                                            $imgDefault = $primera ? asset($primera->url) : $fallback;
                                            $imgHover   = $segunda ? asset($segunda->url) : $imgDefault;
                                        @endphp

                                        <div class="{{ $carrusel['card_class'] }}">
                                            <form class="formTotal" method="POST" action="{{ route('carrito.agregar') }}">
                                                @csrf
                                                <input type="hidden" name="id_producto" value="{{ $producto->id_producto }}">
                                                <button class="botonsito btn-carrito" type="submit"
                                                    aria-label="Agregar {{ $producto->nombre_producto }} al carrito">
                                                    <i class="fa-solid fa-bag-shopping"></i>
                                                </button>
                                            </form>

                                            <a href="{{ route('frontend.detalle', $producto) }}" class="producto-link">
                                                <div class="producto-imagen">
                                                    <img src="{{ $imgDefault }}" alt="{{ $producto->nombre_producto }}"
                                                        class="img-fluid img-default">
                                                    <img src="{{ $imgHover }}" alt="{{ $producto->nombre_producto }}, vista alternativa"
                                                        class="img-fluid img-hover">
                                                </div>

                                                <div class="producto-info">
                                                    <h3>{{ $producto->nombre_producto }}</h3>
                                                    <p>{{ \Illuminate\Support\Str::limit($producto->descripcion_texto, 95) }}</p>
                                                    <p>${{ number_format($producto->precio, 0, ',', '.') }}</p>
                                                    <p>{{ $producto->categoria?->nombre_categoria ?? 'Sin categoría' }}</p>
                                                </div>
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if ($destacados->count() > $carrusel['por_slide'])
                        <button class="carousel-control-prev" type="button" data-bs-target="#{{ $carrusel['id'] }}" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>

                        <button class="carousel-control-next" type="button" data-bs-target="#{{ $carrusel['id'] }}" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    @endif
                </div>
            @endforeach
        @endif
    </section>

    <!-- Categorías (dinámicas: 1 bloque principal + 4 bloques chicos) -->
    @if (isset($categorias) && $categorias->isNotEmpty())
        @php
            $categoriasHome = $categorias->take(5)->values();
            $catPrincipal = $categoriasHome->first();
            $catsChicas = $categoriasHome->slice(1)->values();
            $fallbacksCategorias = [
                'storage/imagenes/default.jpg',
                'storage/imagenes/polaroids/polaroid1polaroid-1.jpg',
                'storage/imagenes/polaroids/polaroid2.png',
                'storage/imagenes/polaroids/polaroid3.png',
                'storage/imagenes/polaroids/polaroid4.png',
            ];
            $imgPrincipal = $catPrincipal->productos->first()?->imagenes->first()?->url
                ?? $fallbacksCategorias[0];
        @endphp

        <section id="categorias" class="my-5">
            <div class="flag">
                <h2 class="text-center mb-4">
                    <span>Conocé nuestras</span> categorías principales
                </h2>
            </div>

            <div class="categorias-grid">
                <a href="{{ route('frontend.tienda', ['categorias' => [$catPrincipal->id_categoria]]) }}"
                    class="categoria categoria-grande text-decoration-none text-reset rounded-0 p-0 m-0"
                    data-cat="{{ \Illuminate\Support\Str::slug($catPrincipal->nombre_categoria) }}">
                    <img alt="{{ $catPrincipal->nombre_categoria }}" src="{{ asset($imgPrincipal) }}">
                    <p>{{ mb_strtoupper($catPrincipal->nombre_categoria) }}</p>
                </a>

                <div class="categorias-chicas">
                    @foreach ($catsChicas as $index => $categoria)
                        @php
                            $imgCat = $categoria->productos->first()?->imagenes->first()?->url
                                ?? ($fallbacksCategorias[$index + 1] ?? $fallbacksCategorias[0]);
                        @endphp

                        <a href="{{ route('frontend.tienda', ['categorias' => [$categoria->id_categoria]]) }}"
                            class="categoria position-relative text-decoration-none text-reset rounded-0 p-0 m-0"
                            data-cat="{{ \Illuminate\Support\Str::slug($categoria->nombre_categoria) }}">
                            <img alt="{{ $categoria->nombre_categoria }}" src="{{ asset($imgCat) }}">
                            <p>{{ mb_strtoupper($categoria->nombre_categoria) }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Banner Separador -->
    <section class="bannerseparador my-5">
        <div class="banner-content">
            <h2>Recibe descuentos <span>Especiales</span></h2>
            <p>
                Unite a nuestro newsletter y recibe ofertas exclusivas,
                promociones especiales y descuentos únicos en tus productos
                favoritos.
            </p>
            <a href="{{ route('frontend.contacto') }}" class="btn-banner">Inscribite</a>
        </div>
    </section>

@endsection