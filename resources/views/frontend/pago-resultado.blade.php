@extends('layout.template')
@section('title', 'Resultado del pago')
@section('content')
<section class="compra-exitosa text-center p-4">

  {{-- Una sola vista para los tres resultados.
       $estado llega siempre: success, failure o pending.
       $pedido llega solo cuando el pago se aprobó (lo envía PedidoController@exito). --}}

  @if ($estado === 'failure')
    <div class="mb-3">
      <i class="fas fa-times-circle" style="font-size: 60px; color: #dc3545;"></i>
    </div>
    <h2 class="mb-2">No pudimos procesar tu pago</h2>
    <p class="mb-4">El pago fue rechazado o se canceló. No se realizó ningún cargo y tu carrito sigue guardado: podés intentarlo de nuevo.</p>

    <div class="d-flex justify-content-center gap-3">
      <a href="{{ route('carrito.index') }}" class="btn btn-primary">Volver al carrito</a>
      <a href="{{ route('frontend.tienda') }}" class="btn btn-outline-light">Seguir comprando</a>
    </div>

  @elseif ($estado === 'pending')
    <div class="mb-3">
      <i class="fas fa-clock" style="font-size: 60px; color: #ffc107;"></i>
    </div>
    <h2 class="mb-2">Tu pago está pendiente</h2>
    <p class="mb-4">Mercado Pago todavía no confirmó el pago. Tu carrito sigue guardado y tu pedido aún no se registró. Si el pago se acredita, comunicate con nosotros para completarlo.</p>

    <div class="d-flex justify-content-center gap-3">
      <a href="{{ route('frontend.contacto') }}" class="btn btn-primary">Contactarnos</a>
      <a href="{{ route('frontend.tienda') }}" class="btn btn-outline-light">Seguir comprando</a>
    </div>

  @else
    <div class="mb-3">
      <i class="fas fa-check-circle" style="font-size: 60px; color: #8a2be2;"></i>
    </div>
    <h2 class="mb-2">¡Compra realizada con éxito!</h2>
    <p class="mb-4">Gracias por confiar en Fungi Milka 💜</p>

    {{-- El resumen solo se muestra si tenemos el pedido --}}
    @isset($pedido)
      <div class="resumen-compra text-start p-3 mb-4">
        <p><strong>Código:</strong> #{{ $pedido->id_pedido }}</p>
        <p><strong>Fecha:</strong> {{ $pedido->fecha_pedido }}</p>
        <p><strong>Estado:</strong> {{ $pedido->estado?->nombre_estado ?? 'En preparación' }}</p>
        <p><strong>Total:</strong> ${{ number_format($pedido->precio_total, 0, ',', '.') }}</p>
      </div>

      <div class="detalle-compra text-start mb-4">
        <h3>Productos:</h3>

        @foreach ($pedido->productos as $producto)
          <div class="item-compra d-flex align-items-center gap-3 mb-2 justify-content-start">
            <img src="{{ asset($producto->imagenes->first()?->url ?? 'storage/imagenes/default.jpg') }}"
                 alt="{{ $producto->nombre_producto }}" width="60">
            <div>
              <p class="mb-0"><strong>{{ $producto->nombre_producto }}</strong></p>
              <small>x{{ $producto->pivot->cantidadComprada }} -
                ${{ number_format($producto->pivot->precio_unitario, 0, ',', '.') }} c/u</small>
            </div>
          </div>
        @endforeach
      </div>
    @endisset

    <div class="d-flex justify-content-center gap-3">
      <a href="{{ route('frontend.tienda') }}" class="btn btn-outline-light">Seguir comprando</a>
      <a href="{{ route('perfil.index') }}" class="btn btn-primary button-perfil">Ver mi perfil</a>
    </div>
  @endif

</section>
@endsection