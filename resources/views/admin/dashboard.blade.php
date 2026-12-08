@extends('layoutAdmin.appAdmin')

@section('title', 'Dashboard')

@push('styles')
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
@endpush

@section('content')
<div id="tiendita" class="w-100">
    <h2 class="visually-hidden">Panel de Control Dashboard</h2>
    <div id="box-orden">

        <!-- Menú Lateral -->
        <aside class="asideOne">
            <div class="aside11">
                <h2>Panel de Control</h2>

                <!-- Acciones rápidas -->
                <details class="accordion-item" open>
                    <summary class="accordion-header h2-acordeon text-white d-flex justify-content-between align-items-center">
                        Acciones Rápidas
                        <svg class="accordion-icon" width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m2 5 6 6 6-6" />
                        </svg>
                    </summary>
                    <div class="accordion-body my-2">
                        <div class="d-grid gap-2">
                            <a href="{{ route('productos.create') }}" class="btn btn-sm btn-primary text-white d-flex align-items-center justify-content-between">
                                <span><i class="fas fa-plus-circle me-1"></i> Nuevo Producto</span>
                                <i class="fas fa-chevron-right"></i>
                            </a>
                            <a href="{{ route('admin.controlDePedidos.index') }}" class="btn btn-sm btn-outline-warning d-flex align-items-center justify-content-between">
                                <span><i class="fas fa-box-open me-1"></i> Revisar Pedidos</span>
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </div>
                    </div>
                </details>
            </div>
        </aside>

        <!-- Sección Principal Dashboard -->
        <div class="box-orden2 p-3">

            <!-- Banner de Bienvenida -->
            <div class="shadow-inset d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4 hero-image rounded">
                <div style="padding: 1rem; border: 1px solid white; border-radius: 5px;">
                    <h2 class="text-white fw-bold mb-1 fs-3">Bienvenido al Panel de Administración</h2>
                    <p class="text-white-50 mb-0">
                        Hola, <strong class="text-white">{{ auth()->user()->name_complete ?: auth()->user()->name }}</strong>.
                        Desde acá podés gestionar productos, categorías, usuarios y pedidos de la tienda.
                    </p>
                </div>
            </div>

            <!-- Estadísticas -->
            <div class="row g-3 mb-4 w-100">
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="p-3 rounded-4 bg-secondary bg-opacity-25 border border-secondary text-white d-flex align-items-center gap-3">
                        <div class="p-3 rounded-3 bg-info bg-opacity-25 text-info d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="bx bxs-calendar-check fs-1"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold fs-4">{{ $pedidosNuevos }}</h3>
                            <span class="text-white-50">Pedidos en preparación</span>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="p-3 rounded-4 bg-secondary bg-opacity-25 border border-secondary text-white d-flex align-items-center gap-3">
                        <div class="p-3 rounded-3 bg-warning bg-opacity-25 text-warning d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="bx bxs-group fs-1"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold fs-4">{{ $totalClientes }}</h3>
                            <span class="text-white-50">Clientes registrados</span>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="p-3 rounded-4 bg-secondary bg-opacity-25 border border-secondary text-white d-flex align-items-center gap-3">
                        <div class="p-3 rounded-3 bg-primary bg-opacity-25 text-primary d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="bx bxs-package fs-1"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold fs-4">{{ $productosActivos }}</h3>
                            <span class="text-white-50">Productos activos</span>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="p-3 rounded-4 bg-secondary bg-opacity-25 border border-secondary text-white d-flex align-items-center gap-3">
                        <div class="p-3 rounded-3 bg-success bg-opacity-25 text-success d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="bx bxs-dollar-circle fs-1"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold fs-4">${{ number_format($ventasTotales, 0, ',', '.') }}</h3>
                            <span class="text-white-50">Ventas totales</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pedidos recientes y alertas de stock -->
            <div class="row g-3 w-100">

                <!-- Pedidos recientes -->
                <div class="col-12 col-lg-7">
                    <div class="h-100 rounded-4 text-white p-3 table-master border border-secondary bg-secondary bg-opacity-10">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h3 class="fs-5 fw-bold mb-0">Pedidos recientes</h3>
                            <a href="{{ route('admin.controlDePedidos.index') }}" class="btn btn-sm btn-outline-light">Ver todos</a>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 text-white">
                                <thead>
                                    <tr>
                                        <th scope="col">Usuario</th>
                                        <th scope="col">Fecha</th>
                                        <th scope="col">Total</th>
                                        <th scope="col">Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($ultimosPedidos as $pedido)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center justify-content-start gap-2">
                                                    <i class="fas fa-user-circle fs-4 text-info"></i>
                                                    <span class="fw-semibold">{{ $pedido->usuario?->name ?? 'Usuario eliminado' }}</span>
                                                </div>
                                            </td>
                                            <td>{{ $pedido->fecha_pedido}}</td>
                                            <td>${{ number_format($pedido->precio_total, 0, ',', '.') }}</td>
                                            <td>
                                                <span class="badge {{ $pedido->id_estado_pedido == 1 ? 'bg-warning text-dark' : 'bg-success' }}">
                                                    {{ $pedido->estado?->nombre_estado ?? '-' }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-white-50">Todavía no hay pedidos.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Alertas de stock -->
                <div class="col-12 col-lg-5">
                    <div class="h-100 rounded-4 text-white p-3 border border-secondary bg-secondary bg-opacity-10">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h3 class="fs-5 fw-bold mb-0">Stock bajo</h3>
                            <a href="{{ route('productos.index') }}" class="btn btn-sm btn-outline-light">Ver productos</a>
                        </div>

                        <ul class="list-group list-group-flush gap-2">
                            @forelse ($pocoStock as $producto)
                                <li class="list-group-item bg-secondary bg-opacity-25 text-white rounded-3 border-start border-4 {{ $producto->stock <= 2 ? 'border-danger' : 'border-warning' }} d-flex justify-content-between align-items-center py-2 px-3">
                                    <span>{{ $producto->nombre_producto }}</span>
                                    <span class="badge {{ $producto->stock <= 2 ? 'bg-danger' : 'bg-warning text-dark' }}">
                                        {{ $producto->stock }} {{ $producto->stock == 1 ? 'unidad' : 'unidades' }}
                                    </span>
                                </li>
                            @empty
                                <li class="list-group-item bg-secondary bg-opacity-25 text-white rounded-3 py-2 px-3">
                                    Todos los productos activos tienen stock suficiente.
                                </li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>
@endsection