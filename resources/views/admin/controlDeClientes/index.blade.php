@extends('layoutAdmin.appAdmin')

@section('title', 'Clientes - Admin')

@section('content')
<div id="tiendita" class="w-100">
    <h2 class="visually-hidden">Gestión de Clientes</h2>
    <div id="box-orden">
        
        <!-- Menú Lateral -->
        <aside class="asideOne">
            <div class="aside11">
                <h2>Administración de Clientes</h2>
                <div class="my-2">
                    <div class="d-grid gap-2 mb-2">
                        <a href="{{ route('clientes.create') }}" class="btn btn-primary text-white font-weight-bold d-flex align-items-center justify-content-between flex-row">
                            <i class="fas fa-user-plus me-1"></i> Crear Cliente
                        </a>
                    </div>
                </div>

                <!-- 1. Estadísticas de Clientes -->
                <details class="accordion-item" open>
                    <summary class="accordion-header h2-acordeon text-white d-flex justify-content-between align-items-center">
                        Estadísticas
                        <svg class="accordion-icon" width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m2 5 6 6 6-6"/>
                        </svg>
                    </summary>
                    <div class="accordion-body my-2">
                        <ul class="list-group list-group-flush bg-transparent m-0 p-0">
                            <li class="list-group-item bg-transparent text-white px-0 d-flex justify-content-between align-items-center">
                                <span>{{ request()->filled('buscar') ? 'Resultados:' : 'Total Clientes:' }}</span>
                                <span class="badge bg-primary rounded-pill">
                                    {{ method_exists($clientes, 'total') ? $clientes->total() : $clientes->count() }}
                                </span>
                            </li>
                            <li class="list-group-item bg-transparent text-white px-0 d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-shopping-bag me-2 text-info"></i>Activos (en pág.):</span>
                                <span class="badge bg-info rounded-pill">
                                    {{ $clientes->where('id_estado_usuario', 1)->count() }}
                                </span>
                            </li>
                        </ul>
                    </div>
                </details>

                <!-- 2. Búsqueda y Filtros -->
                <details class="accordion-item" open>
                    <summary class="accordion-header h2-acordeon text-white d-flex justify-content-between align-items-center">
                        Filtros de Clientes
                        <svg class="accordion-icon" width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m2 5 6 6 6-6"/>
                        </svg>
                    </summary>

                    <div class="accordion-body my-2">
                        <form method="GET" action="{{ route('clientes.index') }}" id="form-filtros-clientes">
                            <h3 class="fs-6 text-white mt-1 mb-2">Buscar Cliente</h3>
                            @csrf
                            <input
                                type="text"
                                name="buscar"
                                value="{{ request('buscar') }}"
                                placeholder="Usuario o Email..."
                                class="input-precio-custom w-100 mb-3"
                                id="buscar-cliente"
                            >

                            <button type="submit" class="btn-aplicar-filtros mt-2 w-100 d-flex flex-row-reverse align-items-center justify-content-between">
                                <i class="fas fa-filter me-1"></i> Aplicar Filtro
                            </button>

                            <button 
                                type="button"
                                id="btn-limpiar" 
                                class="btn-limpiar-filtros mt-2 w-100 d-flex flex-row-reverse align-items-center justify-content-between" 
                                {{ request()->filled('buscar') ? '' : 'disabled' }}
                            >
                                <i class="fas fa-sync-alt me-1"></i> Limpiar Filtro
                            </button>
                        </form>
                    </div>
                </details>
            </div>
        </aside>

        <!-- Tabla de Clientes -->
        <div class="box-orden2 p-3">
            <div class="h-100 w-100 rounded text-white p-2 table-master table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col" class="text-center">Cliente</th>
                            <th scope="col">Nombre Usuario</th>
                            <th scope="col">Nombre Completo</th>
                            <th scope="col">Email</th>
                            <th scope="col" class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>

                        @forelse ($clientes as $cliente)
                            <tr>
                                <!-- 1. Avatar con Número de Cliente (#ID) y Estado -->
                                <td class="text-center align-middle">
                                    <div class="position-relative d-inline-block">
                                        <span class="position-absolute top-0 start-0 translate-middle badge rounded-pill bg-dark border border-light" style="font-size: 0.75rem; z-index: 2;">
                                            #C-{{ str_pad($cliente->id, 3, '0', STR_PAD_LEFT) }}
                                        </span>
                                        
                                        <div class="p-2 rounded-circle bg-secondary bg-opacity-25 border border-secondary text-center" style="width: 55px; height: 55px; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-user-circle fs-2 text-info"></i>
                                        </div>
                                        
                                        @if($cliente->id_estado_usuario == 1)
                                            <p style="font-size: 0.75rem; z-index: 2; padding: 2px 5px; margin: 0; font-weight: bold; background: #2a0a3e; color: #28a745; border-radius: 0 0 8px 8px; border: 1px solid rgba(255,255,255,0.2);">
                                                Activo
                                            </p>
                                        @else
                                            <p style="font-size: 0.75rem; z-index: 2; padding: 2px 5px; margin: 0; font-weight: bold; background: #2a0a3e; color: #dc3545; border-radius: 0 0 8px 8px; border: 1px solid rgba(255,255,255,0.2);">
                                                Suspendido
                                            </p>
                                        @endif
                                    </div>
                                </td>

                                <!-- 2. Nombre de Usuario -->
                                <td class="align-middle fw-bold">{{ $cliente->name }}</td>

                                <!-- 3. Nombre Completo -->
                                <td class="align-middle">{{ $cliente->name_complete ?: '-' }}</td>

                                <!-- 4. Email -->
                                <td class="align-middle">{{ $cliente->email }}</td>

                                <!-- 5. Acciones -->
                                <td class="text-center align-middle" style="width: 5%;">
                                    <div class="d-flex justify-content-center align-items-center gap-1 flex-column">
                                        
                                        {{-- Ver Detalle --}}
                                        <a href="{{ route('clientes.show', $cliente->id) }}" class="btn btn-sm btn-outline-info action-style" title="Ver Detalle">
                                            <i class="fas fa-eye icon-action" style="margin-top: 10px !important;"></i>
                                        </a>

                                        {{-- Suspender / Activar Usuario --}}
                                        <form action="{{ route('clientes.update', $cliente->id) }}" method="POST"
                                              data-nombre="{{ $cliente->name }}"
                                              class="m-0 {{ $cliente->id_estado_usuario == 1 ? 'suspender-usuario' : '' }}">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="accion_estado" value="true">

                                            @if($cliente->id_estado_usuario == 1)
                                                <input type="hidden" name="id_estado_usuario" value="2">
                                                <button type="submit" class="btn btn-sm btn-outline-warning action-style" title="Suspender Usuario">
                                                    <i class="fas fa-user-slash"></i>
                                                </button>
                                            @else
                                                <input type="hidden" name="id_estado_usuario" value="1">
                                                <button type="submit" class="btn btn-sm btn-outline-success action-style" title="Activar Usuario">
                                                    <i class="fas fa-user-check"></i>
                                                </button>
                                            @endif
                                        </form>

                                        {{-- Eliminar Usuario --}}
                                        <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST"
                                              data-nombre="{{ $cliente->name }}"
                                              class="eliminar-usuario m-0">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger action-style" title="Eliminar Cliente" type="submit">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-white-50">
                                    {{ request()->filled('buscar')
                                        ? 'No se encontraron clientes que coincidan con "' . request('buscar') . '".'
                                        : 'No hay clientes registrados actualmente.' }}
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- Paginación de Laravel --}}
            <div class="d-flex justify-content-center mt-4">
                {{ $clientes->links() }}
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    const inputBuscarCliente = document.getElementById('buscar-cliente');
    const btnLimpiarCliente = document.getElementById('btn-limpiar');
    const hayFiltroActivo = @json(request()->filled('buscar'));

    if (inputBuscarCliente && btnLimpiarCliente) {
        inputBuscarCliente.addEventListener('input', function () {
            btnLimpiarCliente.disabled = this.value.trim() === '' && !hayFiltroActivo;
        });

        btnLimpiarCliente.addEventListener('click', function () {
            if (hayFiltroActivo) {
                window.location.href = "{{ route('clientes.index') }}";
            } else {
                inputBuscarCliente.value = '';
                btnLimpiarCliente.disabled = true;
            }
        });
    }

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