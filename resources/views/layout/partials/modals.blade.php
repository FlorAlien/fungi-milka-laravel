<!-- Modal de Perfil -->
<div class="modal fade" id="modalPerfil" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content perfil-modal">
            <div class="modal-header">
                <h3 class="modal-title">Cuenta</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body">
                <div class="perfil-opciones">
                    <a role="button" href="{{ route('login') }}" class="btn btn-outline-primary w-100 mb-2">
                        Iniciar sesión
                    </a>

                    <a role="button" href="{{ route('login.admin') }}" class="btn btn-outline-warning w-100 mb-2">
                        Iniciar sesión admin
                    </a>

                    <a role="button" href="{{ route('register') }}" class="btn btn-outline-success w-100">
                        Registrarse
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Carrito Offcanvas -->
<div class="offcanvas offcanvas-end" style="z-index: 11111;" id="cartSidebar">
    <div class="offcanvas-header">
        <h2>Tu carrito</h2>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
    </div>

    <div class="offcanvas-body" id="cartSidebarBody">
        @forelse ($itemsCarrito as $item)
            @php
                $producto = $item['producto'];
            @endphp

            <div class="d-flex align-items-center gap-2 mb-3">
                <img
                    src="{{ asset($producto->imagenes->first()?->url ?? 'storage/imagenes/default.jpg') }}"
                    alt="{{ $producto->nombre_producto }}"
                    width="60"
                    height="60"
                    style="object-fit: cover;"
                >

                <div class="flex-grow-1">
                    <p class="mb-0">{{ $producto->nombre_producto }}</p>
                    <small>x{{ $item['cantidad'] }} · ${{ number_format($item['subtotal'], 0, ',', '.') }}</small>
                </div>

                <form action="{{ route('carrito.eliminar', $producto) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="btnBorrar border-0 bg-transparent"
                        aria-label="Quitar {{ $producto->nombre_producto }} del carrito"
                    ><i class="fas fa-trash-alt"></i></button>
                </form>
            </div>
        @empty
            <p class="text-muted text-center my-4">Tu carrito está vacío.</p>
        @endforelse

        @if ($itemsCarrito->isNotEmpty())
            <div class="d-flex justify-content-between align-items-center mt-3">
                <strong>Total:</strong>
                <span>${{ number_format($totalCarrito, 0, ',', '.') }}</span>
            </div>

            <div class="mt-3 d-grid gap-2" id="cartSidebarBody2">
                <a href="{{ route('carrito.index') }}" class="btn btn-primary">
                    Ver carrito y finalizar compra
                </a>

                <form
                    action="{{ route('carrito.vaciar') }}"
                    method="POST"
                   
                >
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger w-100">Vaciar carrito</button>
                </form>
            </div>
        @endif
    </div>
</div>
<script>
    document.querySelectorAll('#cartSidebarBody form').forEach(form => {
        if (!form.querySelector('input[name="_method"][value="DELETE"]')) return;

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const fila = this.closest('div');

            Swal.fire({
                title: '¿Seguro que querés eliminar este item del carrito?',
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
     document.querySelectorAll('#cartSidebarBody2 form').forEach(form => {
        if (!form.querySelector('input[name="_method"][value="DELETE"]')) return;

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const fila = this.closest('div');

            Swal.fire({
                title: '¿Seguro que querés vaciar el carrito?',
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
</script>