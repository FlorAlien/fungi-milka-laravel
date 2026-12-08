@extends('layoutAdmin.appAdmin')

@section('title', 'Administración de Productos')

@section('content')
<section id="tiendita">
    <h2 class="visually-hidden">Gestión de Tienda y Productos</h2>
    <div id="box-orden">

        <!-- Menú Lateral -->
        <aside class="asideOne">
            <div class="aside11">
                <h2>Administración de Productos</h2>
                <div class="my-2">
                    <div class="d-grid gap-2 mb-2">
                        <a href="{{ Route::has('productos.create') ? route('productos.create') : '#' }}" class="btn btn-primary text-white font-weight-bold d-flex align-items-center justify-content-between flex-row">
                            <span><i class="fas fa-plus-circle me-1"></i> Crear Producto</span>
                        </a>
                        <a href="{{ route('categorias.index') }}" class="btn btn-outline-warning d-flex align-items-center justify-content-between flex-row">
                            <span><i class="fas fa-tasks me-1"></i> Categorías</span>
                        </a>
                    </div>
                </div>

                <!-- 1. Estadísticas -->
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
                                <span>Total:</span>
                                <span class="badge bg-primary rounded-pill" id="cant-total">{{ $totalProductos ?? $productos->count() }}</span>
                            </li>
                            <li class="list-group-item bg-transparent text-white px-0 d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-check-circle me-2 text-success"></i>Activos:</span>
                                <span class="badge bg-success rounded-pill" id="cant-activos">{{ $productosActivos ?? $productos->where('id_estado_producto', 1)->count() }}</span>
                            </li>
                            <li class="list-group-item bg-transparent text-white px-0 d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-times-circle me-2 text-danger"></i>Inactivos:</span>
                                <span class="badge bg-danger rounded-pill" id="cant-inactivos">{{ $productosInactivos ?? $productos->where('id_estado_producto', '!=', 1)->count() }}</span>
                            </li>
                        </ul>
                    </div>
                </details>

                <!-- 2. Filtros de Productos -->
                <details class="accordion-item" open>
                    <summary class="accordion-header h2-acordeon text-white d-flex justify-content-between align-items-center">
                        Filtros de Productos
                        <svg class="accordion-icon" width="16" height="16" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m2 5 6 6 6-6"/>
                        </svg>
                    </summary>

                    <form method="GET" action="{{ url()->current() }}" class="accordion-body my-2">
@csrf
                        <!-- Subsección Edición / Tipo -->
                        <h3 class="fs-6 text-white mt-1 mb-2">Edición / Tipo</h3>
                        <label class="marca-item d-block">
                            <input type="checkbox" name="edicion[]" class="filtro-check" value="normal" {{ in_array('normal', request('edicion', [])) ? 'checked' : '' }}>
                            <span class="custom-check"></span> Normal
                        </label>
                        <label class="marca-item d-block">
                            <input type="checkbox" name="edicion[]" class="filtro-check" value="limitada" {{ in_array('limitada', request('edicion', [])) ? 'checked' : '' }}>
                            <span class="custom-check"></span> Limitada
                        </label>

                        <hr class="border-secondary my-3">

                        <!-- Subsección Categorías -->
                        <h3 class="fs-6 text-white mt-2 mb-2">Categorías</h3>
                        @forelse($categorias ?? [] as $categoria)
                            <label class="marca-item d-block">
                                <input
                                    type="checkbox"
                                    name="categorias[]"
                                    class="filtro-check filtro-categoria"
                                    value="{{ $categoria->id_categoria }}"
                                    {{ in_array($categoria->id_categoria, request('categorias', [])) ? 'checked' : '' }}
                                >
                                <span class="custom-check"></span> {{ $categoria->nombre_categoria }}
                            </label>
                        @empty
                            <p class="text-white-50 small mb-0">Sin categorías cargadas.</p>
                        @endforelse

                        <hr class="border-secondary my-3">

                        <!-- Subsección Estado -->
                        <h3 class="fs-6 text-white mt-2 mb-2">Estado</h3>
                        <label class="marca-item d-block">
                            <input type="checkbox" name="estados[]" class="filtro-check filtro-estado" value="1" {{ in_array('1', request('estados', [])) ? 'checked' : '' }}>
                            <span class="custom-check"></span> Activo
                        </label>
                        <label class="marca-item d-block">
                            <input type="checkbox" name="estados[]" class="filtro-check filtro-estado" value="2" {{ in_array('2', request('estados', [])) ? 'checked' : '' }}>
                            <span class="custom-check"></span> Inactivo
                        </label>

                        <hr class="border-secondary my-3">

                        <!-- Subsección Precio -->
                        <h3 class="fs-6 text-white mt-2 mb-2">Rango de Precio</h3>
                        <div class="d-flex gap-2">
                            <input type="number" name="precio_min" placeholder="$ Mín" class="input-precio-custom" id="precio-min" min="0" value="{{ request('precio_min') }}">
                            <input type="number" name="precio_max" placeholder="$ Máx" class="input-precio-custom" id="precio-max" min="0" value="{{ request('precio_max') }}">
                        </div>

                        <!-- Botones de Acción -->
                        <button type="submit" class="btn-aplicar-filtros mt-3 w-100 d-flex flex-row-reverse align-items-center justify-content-between">
                            <i class="fas fa-filter me-1"></i> Aplicar Filtros
                        </button>

                        @if(request()->hasAny(['edicion', 'categorias', 'estados', 'precio_min', 'precio_max']))
                            <a href="{{ url()->current() }}" class="btn-limpiar-filtros mt-2 w-100 d-flex flex-row-reverse align-items-center justify-content-between text-decoration-none">
                                <i class="fas fa-sync-alt me-1"></i> Limpiar Filtros
                            </a>
                        @endif

                    </form>
                </details>
            </div>
        </aside>

        <!-- Contenido Principal: Tabla de Productos -->
        <div class="box-orden2 p-3">
            <div class="h-100 w-100 rounded text-white p-2 table-master table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col" class="text-center">Producto</th>
                            <th scope="col">Nombre</th>
                            <th scope="col">Categoría</th>
                            <th scope="col">Edición / Tipo</th>
                            <th scope="col">Estado</th>
                            <th scope="col" class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="tablaAdminProductos">
                        @forelse($productos as $producto)
                            @php
                                

                                $urlShow = Route::has('productos.show') ? route('productos.show', $producto->id_producto) : '#';
                                $urlEdit = Route::has('productos.edit') ? route('productos.edit', $producto->id_producto) : '#';
                                $urlDestroy = Route::has('productos.destroy') ? route('productos.destroy', $producto->id_producto) : '#';
                            @endphp
                            <tr>
                                <!-- 1. Imagen con ID arriba y Precio abajo flotantes -->
                                <td class="text-center align-middle">
                                    <div class="position-relative d-inline-block">
                                        <!-- Badge ID (Arriba Izquierda) -->
                                        <span class="position-absolute top-0 start-0 translate-middle badge rounded-pill bg-dark border border-light" style="font-size: 0.75rem; z-index: 2;">
                                            #{{ $producto->id_producto }}
                                        </span>

                                        <!-- Imagen Dinámica -->
                                        <img src="{{ asset($producto->imagenes->first()?->url ?? 'storage/imagenes/default.jpg') }}" alt="{{ $producto->nombre_producto }}" class="rounded" style="object-fit: cover;">

                                        <!-- Badge Precio Superpuesto (Abajo) -->
                                        <p style="font-size: 0.75rem; z-index: 2; padding: 2px 5px; margin: 0; font-weight: bold; background: #2a0a3e; border-radius: 0 0 8px 8px; border: 1px solid rgba(255,255,255,0.2);">
                                            ${{ number_format($producto->precio, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </td>

                                <!-- 2. Nombre del Producto -->
                                <td class="align-middle fw-bold">{{ $producto->nombre_producto }}</td>

                                <!-- 3. Categoría -->
                                <td class="align-middle">
                                    <span class="badge bg-secondary d-inline-flex align-items-center">
                                        {{ $producto->categoria?->nombre_categoria ?? 'Sin categoría' }}
                                    </span>
                                </td>

                                <!-- 4. Edición / Tipo -->
                                <td class="align-middle text-capitalize">
                                    <span class="badge bg-outline-info text-white border border-info px-2 py-1">
                                        {{ $producto->edicion ?? 'normal' }}
                                    </span>
                                </td>

                                <!-- 5. Estado -->
                                <td class="align-middle">
                                    @if($producto->id_estado_producto == 1)
                                        <span class="badge bg-success d-inline-flex align-items-center">
                                            <i class="fas fa-check me-1"></i>Activo
                                        </span>
                                    @else
                                        <span class="badge bg-danger d-inline-flex align-items-center">
                                            <i class="fas fa-times me-1"></i>Inactivo
                                        </span>
                                    @endif
                                </td>

                                <!-- 6. Acciones -->
                                <td class="text-center align-middle" style="width: 5%;">
                                    <div class="d-flex justify-content-center align-items-center gap-1 flex-column">
                                        <a href="{{ $urlShow }}" class="btn btn-sm btn-outline-info action-style" title="Ver detalle">
                                            <i class="fas fa-eye icon-action" style="margin-top: 10px !important;"></i>
                                        </a>
                                        <a href="{{ $urlEdit }}" class="btn btn-sm btn-outline-warning action-style" title="Editar">
                                            <i class="fas fa-edit" style="margin-top: 10px !important;"></i>
                                        </a>
                                        <form action="{{ $urlDestroy }}" method="POST" class="m-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger action-style" title="Eliminar">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-warning fw-bold fs-5">
                                    <i class="fas fa-exclamation-circle me-2"></i> No hay coincidencias
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</section>
@endsection
@push('scripts')
<script>
    document.querySelectorAll('#tablaAdminProductos form').forEach(form => {
        if (!form.querySelector('input[name="_method"][value="DELETE"]')) return;

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const fila = this.closest('tr');
            const nombre = fila?.querySelector('td:nth-child(2)')?.textContent.trim() || 'este producto';

            Swal.fire({
                title: '¿Seguro que querés eliminar?',
                text: `Se va a eliminar permanentemente "${nombre}". Esta acción no se puede deshacer.`,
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