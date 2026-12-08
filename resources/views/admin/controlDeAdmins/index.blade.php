@extends('layoutAdmin.appAdmin')

@section('title', 'Administradores - Admin')

@section('content')
<div id="tiendita" class="w-100">
    <h2 class="visually-hidden">Gestión de Administradores</h2>
    <div id="box-orden">
        
        <!-- Menú Lateral -->
        <aside class="asideOne">
            <div class="aside11">
                <h2>Administración de Admins</h2>
                <div class="my-2">
                    <div class="d-grid gap-2 mb-2">
                        <a href="{{ route('admins.create') }}" class="btn btn-primary text-white font-weight-bold d-flex align-items-center justify-content-between flex-row">
                            <i class="fas fa-user-shield me-1"></i> Crear Administrador
                        </a>
                    </div>
                </div>

                <!-- 1. Estadísticas de Admins -->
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
                                <span>{{ request()->filled('buscar') ? 'Resultados:' : 'Total Admins:' }}</span>
                                <span class="badge bg-primary rounded-pill">
                                    {{ method_exists($admins, 'total') ? $admins->total() : $admins->count() }}
                                </span>
                            </li>
                            <li class="list-group-item bg-transparent text-white px-0 d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-shield-alt me-2 text-warning"></i>Rol:</span>
                                <span class="badge bg-warning text-dark rounded-pill">Administrador</span>
                            </li>
                        </ul>
                    </div>
                </details>

                <!-- 2. Filtros de Administradores -->
                <details class="accordion-item" open>
                    <summary class="accordion-header h2-acordeon text-white d-flex justify-content-between align-items-center">
                        Filtros de Admins
                        <svg class="accordion-icon" width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m2 5 6 6 6-6"/>
                        </svg>
                    </summary>

                    <div class="accordion-body my-2">
                        <form method="GET" action="{{ route('admins.index') }}" id="form-filtros-admins">
                            @csrf
                            <h3 class="fs-6 text-white mt-1 mb-2">Buscar Administrador</h3>
                            <input
                                type="text"
                                name="buscar"
                                value="{{ request('buscar') }}"
                                placeholder="Usuario o Email..."
                                class="input-precio-custom w-100 mb-3"
                                id="buscar-admin"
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

        <!-- Tabla de Administradores -->
        <div class="box-orden2 p-3">
            <div class="h-100 w-100 rounded text-white p-2 table-master table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col" class="text-center">Admin</th>
                            <th scope="col">Nombre Usuario</th>
                            <th scope="col">Nombre Completo</th>
                            <th scope="col">Email</th>
                            <th scope="col" class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>

                        @forelse ($admins as $admin)
                            <tr>
                                <!-- 1. Avatar con ID y Rol flotante -->
                                <td class="text-center align-middle">
                                    <div class="position-relative d-inline-block">
                                        <span class="position-absolute top-0 start-0 translate-middle badge rounded-pill bg-dark border border-light" style="font-size: 0.75rem; z-index: 2;">
                                            #ADM-{{ str_pad($admin->id, 2, '0', STR_PAD_LEFT) }}
                                        </span>
                                        
                                        <div class="p-2 rounded-circle bg-secondary bg-opacity-25 border border-warning text-center" style="width: 55px; height: 55px; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-user-shield fs-2 text-warning"></i>
                                        </div>
                                        
                                        <p style="font-size: 0.75rem; z-index: 2; padding: 2px 5px; margin: 0; font-weight: bold; background: #2a0a3e; border-radius: 0 0 8px 8px; border: 1px solid rgba(255,255,255,0.2);">
                                            Admin
                                        </p>
                                    </div>
                                </td>

                                <!-- 2. Nombre de Usuario -->
                                <td class="align-middle fw-bold">
                                    {{ $admin->name }}
                                    @if(auth()->id() === $admin->id)
                                        <span class="badge bg-info text-dark ms-1">Vos</span>
                                    @endif
                                </td>

                                <!-- 3. Nombre Completo -->
                                <td class="align-middle">{{ $admin->name_complete ?: '-' }}</td>

                                <!-- 4. Email -->
                                <td class="align-middle">{{ $admin->email }}</td>

                                <!-- 5. Acciones -->
                                <td class="text-center align-middle" style="width: 5%;">
                                    <div class="d-flex justify-content-center align-items-center gap-1 flex-column">
                                        {{-- Ver Detalle --}}
                                        <a href="{{ route('admins.show', $admin->id) }}" class="btn btn-sm btn-outline-info action-style" title="Ver Detalle">
                                            <i class="fas fa-eye icon-action" style="margin-top: 10px !important;"></i>
                                        </a>

                                        {{-- Eliminar Usuario (oculto para la propia sesión) --}}
                                        @if(auth()->id() !== $admin->id)
                                            <form action="{{ route('admins.destroy', $admin->id) }}" method="POST"
                                                  data-nombre="{{ $admin->name }}"
                                                  class="eliminar-usuario m-0">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger action-style" title="Eliminar Administrador" type="submit">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-white-50">
                                    {{ request()->filled('buscar')
                                        ? 'No se encontraron administradores que coincidan con "' . request('buscar') . '".'
                                        : 'No hay administradores registrados actualmente.' }}
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- Paginación de Laravel --}}
            <div class="d-flex justify-content-center mt-4">
                {{ $admins->links() }}
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    const inputBuscarAdmin = document.getElementById('buscar-admin');
    const btnLimpiarAdmin = document.getElementById('btn-limpiar');
    const hayFiltroAdminActivo = @json(request()->filled('buscar'));

    if (inputBuscarAdmin && btnLimpiarAdmin) {
        inputBuscarAdmin.addEventListener('input', function () {
            btnLimpiarAdmin.disabled = this.value.trim() === '' && !hayFiltroAdminActivo;
        });

        btnLimpiarAdmin.addEventListener('click', function () {
            if (hayFiltroAdminActivo) {
                window.location.href = "{{ route('admins.index') }}";
            } else {
                inputBuscarAdmin.value = '';
                btnLimpiarAdmin.disabled = true;
            }
        });
    }

    document.querySelectorAll('.eliminar-usuario').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const nombre = this.dataset.nombre || 'este administrador';
            Swal.fire({
                title: '¿Seguro que querés eliminar?',
                text: `Se va a eliminar permanentemente al administrador ${nombre}. Esta acción no se puede deshacer.`,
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
@endpush