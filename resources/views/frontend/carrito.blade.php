@extends('layout.template')
@section('title', 'Carrito')
@section('content')
    <section id="carrito_1">
        <div class="titlecarrito">
            <h2 class="mb-4">Tu carrito</h2>
        </div>

        {{-- Errores de validación (los mensajes success/error salen por SweetAlert desde el layout) --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($items->isEmpty())
            <div class="text-center my-5">
                <p class="text-muted">Tu carrito está vacío.</p>
                <a href="{{ route('frontend.tienda') }}" class="btn btn-primary">Ir a la tienda</a>
            </div>
        @else
            <div class="row box-one">

                <!-- Lista de productos -->
                <div class="col-lg-8 box-list" id="cartSidebarBody">
                    @foreach ($items as $item)
                        @php($producto = $item['producto'])

                        <div class="mb-3">
                            <div class="card-body box-contend d-flex align-items-center">
                                <img src="{{ asset($producto->imagenes->first()?->url ?? 'storage/imagenes/default.jpg') }}"
                                    alt="{{ $producto->nombre_producto }}" class="img-thumbnail me-3"
                                    style="border-radius: 0; width: 200px; height: 200px; object-fit: cover;">

                                <div class="flex-grow-1 box-carrito">
                                    <h3 class="card-title mb-1">{{ $producto->nombre_producto }}</h3>
                                    <p class="text-muted mb-1">{{ Str::limit($producto->descripcion_texto, 90) }}</p>
                                    <p class="fw-bold mb-0">${{ number_format($producto->precio, 0, ',', '.') }} c/u</p>
                                    <p class="mb-0">Subtotal: ${{ number_format($item['subtotal'], 0, ',', '.') }}</p>
                                </div>

                                <div class="d-flex align-items-center ms-3">
                                    {{-- Cambiar cantidad: se envía solo al modificar el número --}}
                                    <form action="{{ route('carrito.actualizar', $producto) }}" method="POST"
                                        class="me-2">
                                        @csrf
                                        @method('PUT')
                                        <label for="cantidad{{ $producto->id_producto }}" class="visually-hidden">
                                            Cantidad de {{ $producto->nombre_producto }}
                                        </label>
                                        <input type="number" id="cantidad{{ $producto->id_producto }}" name="cantidad"
                                            class="form-control text-center" value="{{ $item['cantidad'] }}" min="1"
                                            max="{{ $producto->stock }}" style="width: 70px" onchange="this.form.submit()">
                                    </form>

                                    {{-- Botón eliminar --}}
                                    <form action="{{ route('carrito.eliminar', $producto) }}" method="POST"
                                        id="eliminarItemCarrito">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btnBorrar borrarprodu border-0 "
                                            aria-label="Quitar {{ $producto->nombre_producto }} del carrito">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Resumen -->
                <div class="col-lg-4">
                    <div class="shadow-sm">
                        <div class="carritoprocess" id="cartSidebarBody2" > 
                            <h3 class="card-title">Resumen de compra</h3>
                            <hr>

                            <div class="products">
                                @foreach ($items as $item)
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>{{ $item['producto']->nombre_producto }} (x{{ $item['cantidad'] }})</span>
                                        <span>${{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                            </div>

                            <div class="d-flex justify-content-between fw-bold mb-3">
                                <span>Total</span>
                                <span>${{ number_format($total, 0, ',', '.') }}</span>
                            </div>

                            @guest
                                <a href="{{ route('login') }}" class="btn btn-primary w-100 mb-2">Inicia sesión para
                                    comprar</a>
                            @else
                                @if (auth()->user()->hasRole('cliente'))
                                    {{-- Va a MercadoPagoController@procesarPago, que redirige a Mercado Pago --}}
                                    <form action="{{ route('pago.procesar') }}" method="POST"
                                        onsubmit="const boton = this.querySelector('button'); boton.disabled = true; boton.textContent = 'Redirigiendo a Mercado Pago...';">
                                        @csrf
                                        <button type="submit" class="btn btn-primary w-100 mb-2" id="pagoButton"
                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                            data-bs-title="Vas a completar el pago de forma segura en Mercado Pago.">
                                            Pagar con Mercado Pago
                                        </button>
                                    </form>
                                @else
                                    <p class="small text-muted mb-3">Las cuentas de administrador no pueden realizar compras.
                                    </p>
                                @endif
                            @endguest

                            <form action="{{ route('carrito.vaciar') }}" method="POST" >
                               
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger w-100">Vaciar carrito</button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        @endif
    </section>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    if (typeof bootstrap !== 'undefined') {
      const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
      [...tooltipTriggerList].map(el => new bootstrap.Tooltip(el));
    } else {
      console.error('Bootstrap JS no está cargado.');
    }
  });
</script>
@endsection
