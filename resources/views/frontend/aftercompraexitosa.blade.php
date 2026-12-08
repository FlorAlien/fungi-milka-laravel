@extends('layout.template')
@section('title', 'Compra exitosa')
@section('content')
    <section class="compra-exitosa text-center p-4">

        <!-- ICONO -->
        <div class="mb-3">
            <i class="fas fa-check-circle" style="font-size: 60px; color: #8a2be2;"></i>
        </div>

        <!-- TITULO -->
        <h2 class="mb-2">¡Compra realizada con éxito!</h2>
        <p class="mb-4">Gracias por confiar en Fungi Milka 💜</p>

        <!-- RESUMEN -->
        <div class="resumen-compra text-start p-3 mb-4">
            <p><strong>Código:</strong> #{{ $pedido->id_pedido }}</p>
            <p><strong>Fecha:</strong> {{ $pedido->fecha_pedido }}</p>
            <p><strong>Estado:</strong> {{ $pedido->estado?->nombre_estado ?? 'En preparación' }}</p>
            <p><strong>Total:</strong> ${{ number_format($pedido->precio_total, 0, ',', '.') }}</p>
        </div>

        <!-- DETALLE -->
        <div class="detalle-compra text-start mb-4">
            <h3>Productos:</h3>

            @foreach ($pedido->productos as $producto)
                <div class="item-compra d-flex align-items-center gap-3 mb-2 justify-content-start">
                    <img src="{{ asset($producto->imagenes->first()?->url ?? 'storage/imagenes/default.jpg') }}"
                        alt="{{ $producto->nombre_producto }}"  width="60">
                    <div>
                        <p class="mb-0"><strong>{{ $producto->nombre_producto }}</strong></p>
                        <small>x{{ $producto->pivot->cantidadComprada }} -
                            ${{ number_format($producto->pivot->precio_unitario, 0, ',', '.') }} c/u</small>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- BOTONES -->
        <div class="d-flex justify-content-center gap-3">
            <a href="{{ route('frontend.tienda') }}" class="btn btn-outline-light">Seguir comprando</a>
            <a href="{{ route('perfil.index') }}" class="btn btn-primary button-perfil">Ver mi perfil</a>
        </div>

    </section>
@endsection
