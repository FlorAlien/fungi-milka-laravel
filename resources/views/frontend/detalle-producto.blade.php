@extends('layout.template')
@section('title', $producto->nombre_producto)
@section('content')
    <section id="productoindi" class="my-5">

        {{-- Errores de validación al agregar al carrito (success/error salen por SweetAlert desde el layout) --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="indi">
            <!-- Galería de imágenes -->
            <div class="col-md-6 box-img">
                <div class="position-relative zoom-wrap principalimg">
                    <img id="imagen-principal"
                        src="{{ asset($producto->imagenes->first()?->url ?? 'storage/imagenes/default.jpg') }}"
                        alt="{{ $producto->nombre_producto }}" class="img-fluid border rounded">
                    <div class="zoom-lens"></div>
                </div>

                @if ($producto->imagenes->isNotEmpty())
                    <div class="d-flex gap-2 mt-2 overflow-hidden" id="miniaturas">
                        @foreach ($producto->imagenes as $imagen)
                            <img src="{{ asset($imagen->url) }}"
                                class="img-thumbnail thumb" style="width: 80px; cursor: pointer"
                                alt="{{ $producto->nombre_producto }} vista {{ $loop->iteration }}">
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Información de compra -->
            <div class="col-md-6 div-info-2">
                <div class="div-info">

                    <h2>{{ $producto->nombre_producto }}</h2>
                    <p class="preciope">${{ number_format($producto->precio, 0, ',', '.') }}</p>

                    @if ($producto->edicion === 'limitada')
                        <p class="edicion-limitada">Edición limitada</p>
                    @endif

                    <div class="info-compra">
                        <div class="item-info {{ $producto->stock > 0 ? 'success' : 'error' }}">
                            <span class="icono">
                                <i class="fa-regular {{ $producto->stock > 0 ? 'fa-circle-check' : 'fa-circle-xmark' }}"></i>
                            </span>
                            <div>
                                @if ($producto->stock <= 0)
                                    <p class="titulo">SIN STOCK</p>
                                @elseif ($producto->stock <= 10)
                                    <p class="titulo">¡ÚLTIMAS UNIDADES! ({{ $producto->stock }})</p>
                                @else
                                    <p class="titulo">Stock disponible</p>
                                @endif
                                <span>Solo para compra online.</span>
                            </div>
                        </div>

                        <div class="item-info">
                            <span class="icono"><i class="fa-solid fa-truck"></i></span>
                            <div>
                                <p class="titulo">Envío a todo el país.</p>
                                <span>Envío gratis en la primera compra</span>
                            </div>
                        </div>

                        <div class="item-info">
                            <span class="icono"><i class="fa-solid fa-shield"></i></span>
                            <div>
                                <p class="titulo">Calidad certificada</p>
                                <span>Analizados por IPATEC (CONICET)</span>
                            </div>
                        </div>
                    </div>

                    @if ($producto->stock > 0)
                        <form class="mt-3 form-contend" method="POST" action="{{ route('carrito.agregar') }}">
                            @csrf
                            <input type="hidden" name="id_producto" value="{{ $producto->id_producto }}">

                            <label for="cantidad" class="visually-hidden">Cantidad</label>
                            <div class="cantidad">
                                <button type="button" class="cant-menos" aria-label="Restar una unidad">−</button>
                                <input type="number" id="cantidad" name="cantidad" class="input-cantidad" value="1"
                                    min="1" max="{{ $producto->stock }}">
                                <button type="button" class="cant-mas" aria-label="Sumar una unidad">+</button>
                            </div>

                            <button type="submit" class="btn ejem btn-dark botonsito btn-lg w-100">Agregar al
                                carrito</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <!-- Detalle del producto -->
        <div class="detalle-producto">
            <div class="detalle-overlay">
                <div class="detalle-box">
                    <div class="h4-txt">
                        <h3>Sobre este producto</h3>
                    </div>
                    <div class="div-txt">
                        <p>{!! nl2br(e($producto->descripcion_texto)) !!}</p>

                        @if ($producto->descripcion_features)
                            <ul>
                                @foreach (array_filter(array_map('trim', explode(',', $producto->descripcion_features))) as $caracteristica)
                                    <li>{{ $caracteristica }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.thumb').forEach(function(miniatura) {
            miniatura.addEventListener('click', function() {
                document.getElementById('imagen-principal').src = miniatura.src;
            });
        });

        var inputCantidad = document.getElementById('cantidad');
        if (inputCantidad) {
            document.querySelector('.cant-menos').addEventListener('click', function() {
                inputCantidad.stepDown();
            });
            document.querySelector('.cant-mas').addEventListener('click', function() {
                inputCantidad.stepUp();
            });
        }
    </script>
@endpush