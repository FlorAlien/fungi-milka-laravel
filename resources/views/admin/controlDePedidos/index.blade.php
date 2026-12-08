@extends('layoutAdmin.appAdmin')

@section('title', 'Control de Pedidos - Admin')

@section('content')
@php
    $hayFiltrosPedidos = request()->filled('estados') || request()->filled('monto_min') || request()->filled('monto_max');
@endphp

<div id="tiendita" class="w-100">
    <h2 class="visually-hidden">Gestión de Pedidos</h2>
    <div id="box-orden">
        
        <!-- Menú Lateral -->
        <aside class="asideOne">
            <div class="aside11">
                <h2>Administración de Pedidos</h2>

                <!-- 1. Estadísticas de Pedidos -->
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
                                <span>{{ $hayFiltrosPedidos ? 'Resultados:' : 'Total Pedidos:' }}</span>
                                <span class="badge bg-primary rounded-pill">{{ $pedidos->count() }}</span>
                            </li>
                            <li class="list-group-item bg-transparent text-white px-0 d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-clock me-2 text-warning"></i>En Preparación:</span>
                                <span class="badge bg-warning text-dark rounded-pill">
                                    {{ $pedidos->filter(fn($p) => str_contains(strtolower($p->estado?->nombre_estado ?? ''), 'preparación') || str_contains(strtolower($p->estado?->nombre_estado ?? ''), 'preparacion'))->count() }}
                                </span>
                            </li>
                            <li class="list-group-item bg-transparent text-white px-0 d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-check-circle me-2 text-success"></i>Entregados:</span>
                                <span class="badge bg-success rounded-pill">
                                    {{ $pedidos->filter(fn($p) => str_contains(strtolower($p->estado?->nombre_estado ?? ''), 'entregado'))->count() }}
                                </span>
                            </li>
                        </ul>
                    </div>
                </details>

                <!-- 2. Filtros de Pedidos -->
                <details class="accordion-item" open>
                    <summary class="accordion-header h2-acordeon text-white d-flex justify-content-between align-items-center">
                        Filtros de Pedidos
                        <svg class="accordion-icon" width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m2 5 6 6 6-6"/>
                        </svg>
                    </summary>

                    <div class="accordion-body my-2">
                        <form method="GET" action="{{ route('admin.controlDePedidos.index') }}" id="form-filtros-pedidos">
                            <!-- Filtro por Estado -->
                            @csrf
                            <h3 class="fs-6 text-white mt-1 mb-2">Estado del Pedido</h3>
                            <label class="marca-item d-block">
                                <input type="checkbox" name="estados[]" class="filtro-check" value="preparacion"
                                    {{ in_array('preparacion', request('estados', [])) ? 'checked' : '' }}>
                                <span class="custom-check"></span> En preparación
                            </label>
                            <label class="marca-item d-block">
                                <input type="checkbox" name="estados[]" class="filtro-check" value="entregado"
                                    {{ in_array('entregado', request('estados', [])) ? 'checked' : '' }}>
                                <span class="custom-check"></span> Entregado
                            </label>
                            <label class="marca-item d-block">
                                <input type="checkbox" name="estados[]" class="filtro-check" value="cancelado"
                                    {{ in_array('cancelado', request('estados', [])) ? 'checked' : '' }}>
                                <span class="custom-check"></span> Cancelado
                            </label>

                            <hr class="border-secondary my-3">

                            <!-- Filtro por Monto -->
                            <h3 class="fs-6 text-white mt-2 mb-2">Monto Total</h3>
                            <div class="d-flex gap-2">
                                <input type="number" name="monto_min" value="{{ request('monto_min') }}" placeholder="$ Mín" class="input-precio-custom" id="monto-min" min="0" step="0.01">
                                <input type="number" name="monto_max" value="{{ request('monto_max') }}" placeholder="$ Máx" class="input-precio-custom" id="monto-max" min="0" step="0.01">
                            </div>

                            <!-- Botones de Acción -->
                            <button type="submit" class="btn-aplicar-filtros mt-3 w-100 d-flex flex-row-reverse align-items-center justify-content-between">
                                <i class="fas fa-filter me-1"></i> Aplicar Filtros
                            </button>

                            <button 
                                type="button"
                                id="btn-limpiar" 
                                class="btn-limpiar-filtros mt-2 w-100 d-flex flex-row-reverse align-items-center justify-content-between" 
                                {{ $hayFiltrosPedidos ? '' : 'disabled' }}
                            >
                                <i class="fas fa-sync-alt me-1"></i> Limpiar Filtros
                            </button>
                        </form>
                    </div>
                </details>
            </div>
        </aside>

        <!-- Contenedor Principal de Tabla -->
        <div class="box-orden2 p-3">
            <div class="h-100 w-100 rounded text-white p-2 table-master table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col" class="text-center">Pedido</th>
                            <th scope="col">Usuario</th>
                            <th scope="col">Cantidad</th>
                            <th scope="col">Fecha</th>
                            <th scope="col">Estado</th>
                            <th scope="col" class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>

                        @forelse($pedidos as $pedido)
                            @php
                                $nombreEstado = $pedido->estado?->nombre_estado ?? 'Estado Indefinido';
                                $estadoLower = strtolower($nombreEstado);
                                $esEntregado = str_contains($estadoLower, 'entregado');
                                $esCancelado = str_contains($estadoLower, 'cancelado');
                            @endphp
                            <tr>
                                <!-- 1. Pedido con ID y Precio flotante -->
                                <td class="text-center align-middle">
                                    <div class="position-relative d-inline-block">
                                        <span class="position-absolute top-0 start-0 translate-middle badge rounded-pill bg-dark border border-light" style="font-size: 0.75rem; z-index: 2;">
                                            #{{ $pedido->id_pedido }}
                                        </span>
                                        
                                        <div class="p-2 rounded bg-secondary bg-opacity-25 border border-secondary text-center" style="width: 55px; height: 55px; display: flex; align-items: center; justify-content: center;">
                                            @if($esEntregado)
                                                <i class="fas fa-box fs-3 text-success"></i>
                                            @else
                                                <i class="fas fa-box-open fs-3 text-warning"></i>
                                            @endif
                                        </div>
                                        
                                        <p style="font-size: 0.75rem; z-index: 2; padding: 2px 5px; margin: 0; font-weight: bold; background: #2a0a3e; border-radius: 0 0 8px 8px; border: 1px solid rgba(255,255,255,0.2);">
                                            ${{ number_format($pedido->precio_total, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </td>

                                <!-- 2. Usuario -->
                                <td class="align-middle fw-bold">
                                    {{ $pedido->usuario?->name ?? 'Usuario Desconocido / Eliminado' }}
                                </td>

                                <!-- 3. Cantidad -->
                                @php
                                    $totalItems = $pedido->productos->sum(fn($p) => $p->pivot->cantidadComprada ?? 0);
                                    $detalleTooltip = $pedido->productos
                                        ->map(fn($p) => ($p->pivot->cantidadComprada ?? 0) . 'x ' . $p->nombre_producto)
                                        ->implode(', ');
                                @endphp
                                <td class="align-middle">
                                    <span class="badge bg-secondary px-2 py-1" title="{{ $detalleTooltip }}">
                                        {{ $totalItems }} {{ $totalItems === 1 ? 'ítem' : 'ítems' }}
                                    </span>
                                </td>

                                <!-- 4. Fecha -->
                                <td class="align-middle text-nowrap">{{ $pedido->fecha_pedido }}</td>

                                <!-- 5. Estado -->
                                <td class="align-middle">
                                    @if($esEntregado)
                                        <span class="badge bg-success d-inline-flex align-items-center">
                                            <i class="fas fa-check me-1"></i>{{ $nombreEstado }}
                                        </span>
                                    @elseif($esCancelado)
                                        <span class="badge bg-danger d-inline-flex align-items-center">
                                            <i class="fas fa-times me-1"></i>{{ $nombreEstado }}
                                        </span>
                                    @else
                                        <span class="badge bg-warning text-dark d-inline-flex align-items-center">
                                            <i class="fas fa-clock me-1"></i>{{ $nombreEstado }}
                                        </span>
                                    @endif
                                </td>

                                <!-- 6. Acciones (Ver Detalle) -->
                                <td class="text-center align-middle" style="width: 5%;">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <a href="{{ route('admin.controlDePedidos.show', $pedido->id_pedido) }}" class="btn btn-sm btn-outline-info action-style" title="Ver Detalle">
                                            <i class="fas fa-eye icon-action" style="margin-top: 10px !important;"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-white-50">
                                    {{ $hayFiltrosPedidos
                                        ? 'No se encontraron pedidos con los filtros seleccionados.'
                                        : 'No hay pedidos registrados actualmente.' }}
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const checks = document.querySelectorAll('.filtro-check');
        const montoMin = document.getElementById('monto-min');
        const montoMax = document.getElementById('monto-max');
        const btnLimpiar = document.getElementById('btn-limpiar');
        const hayFiltrosUrl = @json($hayFiltrosPedidos);

        function actualizarEstadoLimpiar() {
            const algunCheck = Array.from(checks).some(c => c.checked);
            const algunMonto = (montoMin && montoMin.value.trim() !== '') || (montoMax && montoMax.value.trim() !== '');
            if (btnLimpiar) {
                btnLimpiar.disabled = !(algunCheck || algunMonto || hayFiltrosUrl);
            }
        }

        checks.forEach(check => check.addEventListener('change', actualizarEstadoLimpiar));
        if (montoMin) montoMin.addEventListener('input', actualizarEstadoLimpiar);
        if (montoMax) montoMax.addEventListener('input', actualizarEstadoLimpiar);

        if (btnLimpiar) {
            btnLimpiar.addEventListener('click', function () {
                if (hayFiltrosUrl) {
                    window.location.href = "{{ route('admin.controlDePedidos.index') }}";
                } else {
                    checks.forEach(c => c.checked = false);
                    if (montoMin) montoMin.value = '';
                    if (montoMax) montoMax.value = '';
                    btnLimpiar.disabled = true;
                }
            });
        }
    });
</script>
@endpush