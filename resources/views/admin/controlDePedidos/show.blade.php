@extends('layoutAdmin.appAdmin')
@section('title', 'Control de Pedidos - Admin')
@section('content')
    <section id="productoindi" class="mx-auto">
        <a href="{{ route('admin.controlDePedidos.index') }}" class="boton-flotante">👈</a>

        <div class="contproducto1">
            <div class="producto1">
                <div class="productoinfo">
                    <h2>Pedido #{{ $pedido->id_pedido }}</h2>

                    <div class="mb-3 p-2 border rounded " style="width: 100%;">
                        <p class="mb-1"><strong>Comprador:</strong> {{ $pedido->usuario?->name }}</p>
                        <p class="mb-2 text-muted" style="font-size: 0.9rem; color: white !important; ">Email:
                            {{ $pedido->usuario?->email }}</p>
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('clientes.show', $pedido->id_usuario) }}">
                            Ver Perfil del Cliente
                        </a>
                    </div>

                    <p><strong>Fecha:</strong> {{ $pedido->fecha_pedido }}</p>

                    <div class="mb-3">
                        <form action="{{ route('admin.controlDePedidos.update', $pedido->id_pedido) }}" method="POST"
                            class="d-flex align-items-center gap-2">
                            @csrf
                            @method('PUT')

                            <label for="id_estado_pedido" class="me-2 " style="color: white;"><strong>Estado
                                    actual:</strong></label>

                            {{-- Select que se pinta automáticamente según el estado del pedido --}}
                            <select name="id_estado_pedido" id="id_estado_pedido" class="form-select form-select-sm"
                                style="width: auto;" onchange="this.form.submit()">
                                <option value="1" {{ $pedido->id_estado_pedido == 1 ? 'selected' : '' }}>En preparacion
                                </option>
                                <option value="2" {{ $pedido->id_estado_pedido == 2 ? 'selected' : '' }}>Entregado
                                </option>
                            </select>
                        </form>
                    </div>

                    <p><strong>Total:</strong> ${{ number_format($pedido->precio_total, 0, ',', '.') }}</p>

                    <h3>Detalle Pedido</h3>

                    <!-- Producto 1 -->
                    @foreach ($producto as $item)
                        <div class="detalle-producto  wtahelno mb-2"
                            style="
                            border: 1px solid #ccc;
                            padding: 10px;
                            display: flex;
                            width: 100%;
                            margin-top: 0;
                            flex-direction: row;
                            align-items: flex-start;
                            justify-content: space-between;">
                            <div style="width: 50%; margin-right: 1rem !important" class="wtahelno2">
                                <img src="{{ asset($item->imagenes->first()?->url ?? 'storage/imagenes/default.jpg') }}"
                                    alt="{{ $item->nombre_producto }}" style="width: 100%">
                            </div>
                            <div
                                style="
                                display: flex !important;
                                flex-direction: column !important;
                                align-items: flex-start !important;
                                height: 100%;
                                width: 100%;
                                justify-content: center !important;">
                                <p>
                                    <strong>{{ $item->nombre_producto }}</strong>
                                    x{{ $item->pivot->cantidadComprada }} - ${{ $item->pivot->precio_unitario }} c/u
                                </p>
                                <a class="detalle" href="{{ route('productos.show', $item->id_producto) }}">
                                    Ver Detalle
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
