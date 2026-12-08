@extends('layoutAdmin.appAdmin')

@section('title', 'Detalle de Categoría: ' . $categoria->nombre_categoria)

@section('content')
    <div class="container my-5 text-white">
        <div class="w-100">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Detalle de Categoría: <span class="text-warning">{{ $categoria->nombre_categoria }}</span></h2>
                <a href="{{ route('categorias.index') }}" class="d-flex align-items-center btn btn-outline-light">
                    <i class="fas fa-arrow-left me-1"></i> Volver a Categorías
                </a>
            </div>

            <!-- Tarjeta Informativa -->
            <div class="w-100 card bg-secondary bg-opacity-25 border border-secondary text-white mb-4 p-4 rounded-4">
                <div class="w-100 row align-items-center">
                    <div class="col-md-2 text-center">
                        <div class="d-inline-flex align-items-center justify-content-center p-3 rounded-circle bg-dark border border-info text-info" style="width: 72px; height: 72px;">
                            <svg width="34" height="34" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M12 2C6.48 2 2 6.03 2 11c0 1.66 1.34 3 3 3h4v5a3 3 0 0 0 6 0v-5h4c1.66 0 3-1.34 3-3 0-4.97-4.48-9-10-9zm-4 6a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3zm4-2.5a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3zm4 2.5a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="col-md-10">
                        <h3 class="fw-bold mb-1">{{ $categoria->nombre_categoria }}</h3>
                        <p class="text-white-50 mb-0">
                            <strong>Slug:</strong>
                            <code>{{ \Illuminate\Support\Str::slug($categoria->nombre_categoria) }}</code>
                            |
                            <strong>Estado:</strong>
                            @if ($categoria->id_estado_categoria == 1)
                                <span class="badge bg-success">Activa</span>
                            @else
                                <span class="badge bg-secondary">Pausada</span>
                            @endif
                            |
                            <strong>Productos:</strong> {{ $categoria->productos->count() }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Productos en esta Categoría -->
            <h3 class="fs-4 mb-3">Productos Asociados</h3>
            <div class="table-responsive table-master rounded p-2">
                <table style="--bs-table-bg: #ffffff00 !important;" class="table table-hover align-middle mb-0 text-white">
                    <thead>
                        <tr>
                            <th scope="col">Foto</th>
                            <th scope="col">Producto</th>
                            <th scope="col">Precio</th>
                            <th scope="col">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categoria->productos as $producto)
                            <tr>
                                <td>
                                    <img
                                        src="{{ asset($producto->imagenes->first()?->url ?? 'storage/imagenes/default.jpg') }}"
                                        class="img-thumbnail thumb"
                                        style="width: 80px; cursor: pointer"
                                        alt="{{ $producto->nombre_producto }} vista 1"
                                    >
                                </td>
                                <td>{{ $producto->nombre_producto }}</td>
                                <td>${{ number_format($producto->precio ?? 0, 0, ',', '.') }}</td>
                                <td>
                                    @if ($producto->id_estado_producto == 1)
                                        <span class="badge bg-success">Activo</span>
                                    @else
                                        <span class="badge bg-danger">Inactivo</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-white-50">
                                    No hay productos asociados a esta categoría.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection