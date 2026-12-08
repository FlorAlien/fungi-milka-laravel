@extends('layoutAdmin.appAdmin')

@section('title', $producto->nombre_producto)

@section('content')
    <section id="productoindi" class="my-5">

        <div class="indi">
            <!-- Galería de imágenes -->
            <div class="col-md-6 box-img">
                <div class="position-relative zoom-wrap principalimg">
                    <img id="imagen-principal"
                        src="{{ asset($producto->imagenes->first()?->url ?? 'storage/imagenes/default.jpg') }}"
                        alt="{{ $producto->nombre_producto }}" class="img-fluid border rounded">
                    <div class="zoom-lens"></div>
                </div>

                <div class="d-flex gap-2 mt-2 overflow-hidden" id="miniaturas">
                    <img src="{{ asset($producto->imagenes->skip(1)->first()?->url ?? 'storage/imagenes/default.jpg') }}"
                        class="img-thumbnail thumb" style="width: 80px; cursor: pointer"
                        alt="{{ $producto->nombre_producto }} vista 1">
                    <img src="{{ asset($producto->imagenes->skip(2)->first()?->url ?? 'storage/imagenes/default.jpg') }}"
                        class="img-thumbnail thumb" style="width: 80px; cursor: pointer"
                        alt="{{ $producto->nombre_producto }} vista 2">
                    <img src="{{ asset($producto->imagenes->first()?->url ?? 'storage/imagenes/default.jpg') }}"
                        class="img-thumbnail thumb" style="width: 80px; cursor: pointer"
                        alt="{{ $producto->nombre_producto }} vista 3">
                </div>
            </div>

            <!-- Información del producto -->
            <div class="col-md-6 div-info-2">
                <div class="div-info">

                    <h2>{{ $producto->nombre_producto }}</h2>

                    <div>
                        <p class="preciope">${{ number_format($producto->precio, 2, ',', '.') }}</p>
                    </div>

                    <p class="edicion-limitada">{{ ucfirst($producto->edicion) }}</p>

                    <div class="info-compra">
                        <div class="item-info success">
                            <span class="icono"><i class="fa-regular fa-circle-check"></i></span>
                            <div>
                                <p class="titulo">Stock: {{ $producto->stock }}</p>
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
                                <p class="titulo">Garantía</p>
                                <span>365 días</span>
                            </div>
                        </div>
                    </div>

                    <!-- Bloque Destacar Producto -->
                    <div class="destacado-box" style="margin-top: 1.5rem;">
                        @if ($producto->destacado == 'si')
                            <p class="textoDestacado" style="color: #ffc107; font-weight: bold;">
                                <i class="fa-solid fa-star"></i> ¡Este producto está destacado!
                            </p>
                            <form action="{{ route('productos.cambiarDestacado', $producto->id_producto) }}"
                                method="POST">
                                @csrf
                                <input type="hidden" name="destacado" value="no">
                                <button type="submit" class="botonsito boton-destacar"
                                    style="background-color: #6c757d; color: white;">
                                    Quitar de destacados
                                </button>
                            </form>
                        @elseif($producto->destacado == 'no')
                            <p class="textoNoDestacado" style="color: #6c757d;">Producto normal</p>
                            <form action="{{ route('productos.cambiarDestacado', $producto->id_producto) }}"
                                method="POST">
                                @csrf
                                <input type="hidden" name="destacado" value="si">
                                <button type="submit" class="botonsito boton-destacar"
                                    style="background-color: #ffc107; color: #212529;">
                                    <i class="fa-regular fa-star"></i> Marcar como destacado
                                </button>
                            </form>
                        @endif
                    </div>

                    <!-- Estado / Pausar o Activar -->
                    <div class="pausar">
                        @if ($producto->id_estado_producto == 1)
                            <p class="estadoActivo">Estado: Activo</p>
                            <form class="w-100 estado" action="{{ route('productos.cambiarEstado', $producto->id_producto) }}"
                                method="POST" style="margin-top: 1rem" >
                                @csrf
                                <input type="hidden" name="nuevo_estado" value="2">
                                <button type="submit"  style= "border: none; background-color: #737565;" class="botonsito m-0 btn-success" >Pausar producto</button>
                            </form>
                        @else
                            <p class="estadoPausado" style="color: #dc3545;">Estado: Pausado / En espera</p>
                            <form class="w-100 estado" action="{{ route('productos.cambiarEstado', $producto->id_producto) }}"
                                method="POST" style="margin-top: 1rem" >
                                @csrf
                                <input type="hidden" name="nuevo_estado" value="1">
                                <button type="submit"  style= "border: none; background-color: #3b8755;" class="botonsito btn-success m-0" >Activar producto</button>
                           </form>
                        @endif
                    </div>

                    <!-- Editar y Eliminar -->
                    <div class="editdelet" style="margin-top: 1.5rem; display: flex; align-items: flex-start;">
                        <div style="width: 100%;">
                            <a href="{{ route('productos.edit', $producto->id_producto) }}" class="detalle m-0">
                                Editar Producto
                            </a>
                        </div>

                        <form class="eliminar-producto1 eliminar-producto rounded" method="POST"
                            action="{{ route('productos.destroy', $producto->id_producto) }}" style="width: 100%">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class=" border-0 rounded">Eliminar producto</button>
                        </form>
                    </div>

                </div>
            </div>
        </div>

        <!-- Detalle del producto -->
        <div class="detalle-producto">
            <div class="detalle-overlay">
                <h3>Especificaciones</h3>

                <div class="detalle-box">
                    <div class="h4-txt">
                        <h4>Descripción del Producto</h4>
                    </div>
                    <div class="div-txt">
                        <p>{{ $producto->descripcion_texto }}</p>
                        @if ($producto->descripcion_features)
                            <hr>
                            <h5>Características destacadas:</h5>
                            <p>{{ $producto->descripcion_features }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    </section>
@endsection
@push('scripts')
<script>
    const nombreProducto = document.querySelector('.div-info h2')?.textContent.trim() || 'este producto';

    // 1. Eliminar producto
    document.querySelectorAll('.eliminar-producto').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            Swal.fire({
                title: '¿Seguro que querés eliminar?',
                text: `Se va a eliminar permanentemente "${nombreProducto}". Esta acción no se puede deshacer.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    });

    // 2. Pausar o Activar producto
    document.querySelectorAll('form.estado').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const nuevoEstado = this.querySelector('input[name="nuevo_estado"]')?.value;
            const esPausar = nuevoEstado === '2';

            Swal.fire({
                title: esPausar ? '¿Pausar producto?' : '¿Activar producto?',
                text: esPausar
                    ? `"${nombreProducto}" dejará de mostrarse en la tienda.`
                    : `"${nombreProducto}" volverá a estar visible en la tienda.`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: esPausar ? '#ffc107' : '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: esPausar ? 'Sí, pausar' : 'Sí, activar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    });

    // 3. Marcar o quitar de destacados
    document.querySelectorAll('.destacado-box form').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const valorDestacado = this.querySelector('input[name="destacado"]')?.value;
            const esDestacar = valorDestacado === 'si';

            Swal.fire({
                title: esDestacar ? '¿Destacar producto?' : '¿Quitar de destacados?',
                text: esDestacar
                    ? `"${nombreProducto}" aparecerá en la sección de productos destacados.`
                    : `"${nombreProducto}" dejará de mostrarse como destacado.`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: esDestacar ? '#ffc107' : '#6c757d',
                cancelButtonColor: '#6c757d',
                confirmButtonText: esDestacar ? 'Sí, destacar' : 'Sí, quitar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    });
</script>
@endpush