@extends('layoutAdmin.appAdmin')

@section('title', 'Control de Categorías')

@section('content')
<div id="tiendita" class="w-100">
    <h2 class="visually-hidden">Gestión de Categorías</h2>
    <div id="box-orden">
        
        <!-- Menú Lateral -->
        <aside class="asideOne">
            <div class="aside11">
                <h2>Gestión Categorías</h2>
                <div class="my-2">
                    <div class="d-grid gap-2 mb-2">
                        <a href="{{ route('categorias.create') }}" class="btn btn-primary text-white font-weight-bold d-flex align-items-center justify-content-between flex-row">
                            <span><i class="fas fa-plus-circle me-1"></i> Crear Categoría</span>
                        </a>
                    </div>
                </div>

                <!-- Estadísticas dinámicas -->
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
                                <span>Total Categorías:</span>
                                <span class="badge bg-primary rounded-pill">{{ $categorias->count() }}</span>
                            </li>
                            <li class="list-group-item bg-transparent text-white px-0 d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-check-circle me-2 text-success"></i>Activas:</span>
                                <span class="badge bg-success rounded-pill">{{ $categorias->where('id_estado_categoria', 1)->count() }}</span>
                            </li>
                            <li class="list-group-item bg-transparent text-white px-0 d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-pause-circle me-2 text-secondary"></i>Pausadas:</span>
                                <span class="badge bg-secondary rounded-pill">{{ $categorias->where('id_estado_categoria', '!=', 1)->count() }}</span>
                            </li>
                        </ul>
                    </div>
                </details>

                <!-- Reglas de negocio -->
                <div class="mt-3 p-3 rounded" style="background: #061025; border: 1px solid rgba(255,255,255,0.15);">
                    <p class="mb-2" style="font-size: 0.85rem; color: #fff;">• No puedes crear una categoría con el mismo nombre que una existente.</p>
                    <p class="mb-2" style="font-size: 0.85rem; color: #fff;">• No puedes borrar una categoría con productos asociados.</p>
                    <p class="mb-0" style="font-size: 0.85rem; color: #fff;">• Las categorías inactivas o pausadas no se mostrarán en la tienda hasta que las actives.</p>
                </div>
            </div>
        </aside>

        <!-- Tabla de Categorías -->
        <div class="box-orden2 p-3">

            @if ($errors->any())
                <div class="alert alert-danger mb-3">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="h-100 w-100 rounded text-white p-2 table-master table-responsive">
                <table class="t-edit table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col" class="text-center">Ícono</th>
                            <th scope="col">Nombre Categoría</th>
                            <th scope="col">Slug / Identificador</th>
                            <th scope="col">Cant. Productos</th>
                            <th scope="col">Estado</th>
                            <th scope="col" class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>

                        @forelse($categorias as $categoria)
                            <tr>
                                <td class="text-center align-middle">
                                    <div class="position-relative d-inline-block">
                                        <span class="position-absolute top-0 start-0 translate-middle badge rounded-pill bg-dark border border-light" style="font-size: 0.75rem; z-index: 2;">
                                            #CAT-{{ str_pad($categoria->id_categoria, 2, '0', STR_PAD_LEFT) }}
                                        </span>
                                        <div class="p-2 rounded bg-secondary bg-opacity-25 border border-secondary text-center text-info" style="width: 55px; height: 55px; display: flex; align-items: center; justify-content: center;">
                                            <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                <path d="M12 2C6.48 2 2 6.03 2 11c0 1.66 1.34 3 3 3h4v5a3 3 0 0 0 6 0v-5h4c1.66 0 3-1.34 3-3 0-4.97-4.48-9-10-9zm-4 6a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3zm4-2.5a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3zm4 2.5a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3z"/>
                                            </svg>
                                        </div>
                                    </div>
                                </td>
                                <td class="align-middle fw-bold">{{ $categoria->nombre_categoria }}</td>
                                <td class="align-middle"><code>{{ \Illuminate\Support\Str::slug($categoria->nombre_categoria) }}</code></td>
                                <td class="align-middle">
                                    <span class="badge bg-secondary">{{ $categoria->productos_count ?? 0 }} Productos</span>
                                </td>
                                <td class="align-middle">
                                    @if($categoria->id_estado_categoria == 1)
                                        <span class="badge bg-success"><i class="fas fa-check me-1"></i>Activa</span>
                                    @else
                                        <span class="badge bg-secondary"><i class="fas fa-pause me-1"></i>Pausada</span>
                                    @endif
                                </td>
                                <td class="text-center align-middle" style="width: 5%;">
                                    <div class="d-flex justify-content-center align-items-center gap-1 flex-column">
                                        
                                        {{-- Ver Detalle --}}
                                        <a href="{{ route('categorias.show', $categoria) }}" class="btn btn-sm btn-outline-info action-style" title="Ver Detalle">
                                            <i class="fas fa-eye icon-action" style="margin-top: 10px !important;"></i>
                                        </a>

                                        {{-- Editar Categoría --}}
                                        <a href="{{ route('categorias.edit', $categoria) }}" class="btn btn-sm btn-outline-warning action-style" title="Editar Categoría">
                                            <i class="fas fa-edit" style="margin-top: 10px !important;"></i>
                                        </a>

                                        {{-- Eliminar Categoría --}}
                                        <form action="{{ route('categorias.destroy', $categoria) }}" method="POST"
                                              data-nombre="{{ $categoria->nombre_categoria }}"
                                              class="eliminar-categoria m-0">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger action-style" title="Eliminar" type="submit">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-white-50">Todavía no hay categorías cargadas.</td>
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
    document.querySelectorAll('.eliminar-categoria').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const nombre = this.dataset.nombre || 'esta categoría';
            Swal.fire({
                title: '¿Seguro que querés eliminar?',
                text: `Se va a eliminar la categoría "${nombre}". Esta acción no se puede deshacer.`,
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