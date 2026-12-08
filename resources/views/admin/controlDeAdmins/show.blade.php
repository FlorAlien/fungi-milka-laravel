@extends('layoutAdmin.appAdmin')

@section('title', 'Admin ' . $admin->name . ' - Admin')

@section('content')
<section id="productoindi" class="mx-auto">
    <div class="contproducto1">
        <div class="producto1 rounded position-relative p-5" style="background: #ffffff5c;">
            
            {{-- Avatar circular flotante con la inicial del administrador --}}
            <div class="position-absolute top-0 start-50 translate-middle rounded-circle bg-white shadow d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                <p class="fw-bold font fs-1 mb-0" style="color: #51226e !important;">
                    {{ strtoupper(substr($admin->name, 0, 1)) }}
                </p>
            </div>

            <div class="userInfo">
                <div class="w-50 user-individual">
                    <h2 class="fs-3">{{ $admin->name }}</h2>
                    <h3>Descripción</h3>
                    <p><strong>Nombre y Apellido:</strong> {{ $admin->name_complete }}</p>
                    <p><strong>Dirección:</strong> {{ $admin->direccion ?? 'No registrada' }}</p>
                    <p><strong>Email:</strong> {{ $admin->email }}</p>
                    <p><strong>Teléfono:</strong> {{ $admin->telefono ?? 'No registrado' }}</p>
                    <p><strong>Fecha de registro:</strong> {{ $admin->created_at?->format('d/m/Y') ?? 'No registrada' }}</p>
                </div>

                {{-- Acciones de administrador --}}
                <div class="formulario-agregar mt-3 w-50">
                    
                    <a class="detalle" href="{{ route('admins.edit', $admin->id) }}">
                        Editar Administrador
                    </a>

                    @if(auth()->id() !== $admin->id)
                        <form class="eliminar-usuario mt-2" action="{{ route('admins.destroy', $admin->id) }}" method="POST"
                              data-nombre="{{ $admin->name }}" style="width: 100%">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="botonsito eliminar1">
                                Eliminar Administrador
                            </button>
                        </form>
                    @endif

                    <a href="{{ route('admins.index') }}" class="btn btn-outline-light w-100 mt-2">
                        Volver al listado
                    </a>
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