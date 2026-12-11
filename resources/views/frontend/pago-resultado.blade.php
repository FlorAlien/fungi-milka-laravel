@extends('layout.template')
@section('title', 'Resultado del pago')
@section('content')
<section class="compra-exitosa text-center p-4">

  {{-- $estado llega desde MercadoPagoController@resultado: failure, pending o success --}}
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
    <h2 class="mb-2">¡Pago aprobado!</h2>
    <p class="mb-4">Gracias por tu compra. Podés ver tus pedidos desde tu perfil.</p>

    <div class="d-flex justify-content-center gap-3">
      <a href="{{ route('perfil.index') }}" class="btn btn-primary">Ver mi perfil</a>
      <a href="{{ route('frontend.tienda') }}" class="btn btn-outline-light">Seguir comprando</a>
    </div>
  @endif

</section>
@endsection