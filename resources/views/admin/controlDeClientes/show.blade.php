@extends('layoutAdmin.appAdmin')

@section('title', 'Cliente ' . $cliente->name . ' - Admin')

@section('content')
<section id="productoindi" class="mx-auto">
    <div class="contproducto1">
        <div class="producto1 rounded position-relative p-5" style="background: #ffffff5c;">
            
            {{-- Avatar circular flotante con la inicial del cliente --}}
            <div class="position-absolute top-0 start-50 translate-middle rounded-circle bg-white shadow d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                <p class="fw-bold font fs-1 mb-0" style="color: #51226e !important;">
                    {{ strtoupper(substr($cliente->name, 0, 1)) }}
                </p>
            </div>

            <div class="userInfo">
                <div class="w-50 user-individual">
                    <h2 class="fs-3">{{ $cliente->name }}</h2>
                    <h3>Descripción</h3>
                    <p><strong>Nombre y Apellido:</strong> {{ $cliente->name_complete }}</p>
                    <p><strong>Dirección:</strong> {{ $cliente->direccion ?? 'No registrada' }}</p>
                    <p><strong>Email:</strong> {{ $cliente->email }}</p>
                    <p><strong>Teléfono:</strong> {{ $cliente->telefono ?? 'No registrado' }}</p>
                    <p><strong>Fecha de registro:</strong> {{ $cliente->created_at?->format('d/m/Y') ?? 'No registrada' }}</p>
                </div>

                {{-- Acciones de usuario --}}
                <div class="formulario-agregar mt-3 w-50">
                    
                    <button
                        type="button"
                        class="btn btn-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#staticBackdrop"
                    >
                        Ver Pedidos ({{ $pedidos->count() }})
                    </button>

                    {{-- Modal de pedidos --}}
                    <div
                        class="modal fade"
                        role="dialog"
                        id="staticBackdrop"
                        data-bs-backdrop="static"
                        data-bs-keyboard="false"
                        tabindex="-1"
                        aria-labelledby="staticBackdropLabel"
                        aria-hidden="true"
                    >
                        <div class="modal-dialog modal-dialog-scrollable" style="width: 60% !important; height: 84% !important; margin-top: 5rem;">
                            <div class="modal-content" style="background-color: #19121b;">
                                <div class="modal-header">
                                    <h4 class="modal-title" id="staticBackdropLabel">
                                        Pedidos del usuario
                                    </h4>
                                    <button
                                        type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal"
                                        aria-label="Cerrar"
                                    ></button>
                                </div>
                                <div class="modal-body">

                                    @forelse ($pedidos as $pedido)
                                        <div
                                            class="pedido mb-3 p-2 border rounded"
                                            onclick="location.href = '{{ route('admin.controlDePedidos.show', $pedido->id_pedido) }}'"
                                            style="cursor: pointer"
                                        >
                                            <h3>Pedido #{{ $pedido->id_pedido }}</h3>
                                            <p>Fecha: {{ $pedido->fecha_pedido }}</p>
                                            <p>Total: ${{ number_format($pedido->precio_total, 2, ',', '.') }}</p>
                                            <p>
                                                Estado:
                                                <span class="badge bg-secondary">
                                                    {{ $pedido->estado->nombre_estado ?? 'Sin Estado' }}
                                                </span>
                                            </p>

                                            @if(method_exists($pedido, 'productos') && $pedido->productos->count() > 0)
                                                <ul>
                                                    @foreach($pedido->productos as $item)
                                                        <li>{{ $item->nombre_producto ?? $item->nombre }} x{{ $item->pivot->cantidadComprada ?? 1 }} - ${{ number_format($item->pivot->precio_unitario ?? $item->precio, 2, ',', '.') }}</li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </div>
                                    @empty
                                        <div class="text-center p-3">
                                            <p class="text-muted">Este cliente aún no ha realizado ningún pedido.</p>
                                        </div>
                                    @endforelse

                                </div>
                            </div>
                        </div>
                    </div>

                    <a class="detalle" href="{{ route('clientes.edit', $cliente->id) }}">
                        Editar Usuario
                    </a>

                    <form action="{{ route('clientes.update', $cliente->id) }}" method="POST" style="width: 100%"
                          data-nombre="{{ $cliente->name }}"
                          class="mt-2 {{ $cliente->id_estado_usuario == 1 ? 'suspender-usuario' : '' }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="accion_estado" value="true">

                        @if($cliente->id_estado_usuario == 1)
                            <input type="hidden" name="id_estado_usuario" value="2">
                            <button type="submit" class="botonsito suspender" style="background-color: #ffc107; color: #212529;">
                                Suspender Usuario
                            </button>
                        @else
                            <input type="hidden" name="id_estado_usuario" value="1">
                            <button type="submit" class="botonsito" style="background-color: #28a745; color: white;">
                                Activar Usuario
                            </button>
                        @endif
                    </form>

                    <form class="eliminar-usuario mt-2" action="{{ route('clientes.destroy', $cliente->id) }}" method="POST"
                          data-nombre="{{ $cliente->name }}" style="width: 100%">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="botonsito eliminar1">
                            Eliminar Usuario
                        </button>
                    </form>

                </div>
            </div>

        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.eliminar-usuario').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const nombre = this.dataset.nombre || 'este cliente';
            Swal.fire({
                title: '¿Seguro que querés eliminar?',
                text: `Se va a eliminar permanentemente a ${nombre}. Esta acción no se puede deshacer.`,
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

    document.querySelectorAll('.suspender-usuario').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const nombre = this.dataset.nombre || 'este cliente';
            Swal.fire({
                title: '¿Suspender cliente?',
                text: `${nombre} no podrá iniciar sesión hasta que vuelvas a activarlo.`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#ffc107',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, suspender',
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