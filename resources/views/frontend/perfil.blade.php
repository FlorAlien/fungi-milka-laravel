@extends('layout.template')
@section('title', 'Perfil')

@section('content')
{{-- El controlador (PerfilController@index) ya entrega $usuario y $pedidos, no hace falta calcular nada más acá --}}
@php($ultimoPedido = $pedidos->first())

<section id="perfil-user">
  <div class="container-xl pf-wrap">

    <div class="row g-4">

      <!-- COLUMNA IZQUIERDA: identidad + opciones -->
      <div class="col-lg-4">

        <!-- Tarjeta de identidad -->
        <div class="pf-card">
          <div class="pf-card-body">
            <div class="d-flex flex-column align-items-center text-center">
              <img
                src="{{ asset('storage/imagenes/background/icon-perfil.jpg') }}"
                alt="Avatar de {{ $usuario->name }}"
                class="rounded-circle pf-avatar"
                width="130"
                height="130"
              >
              <div class="mt-3">
                <h2 class="pf-name">{{ $usuario->name_complete ?: $usuario->name }}</h2>
                <span class="badge pf-badge">{{ $usuario->rol->nombre_rol }}</span>
                <p class="pf-muted mt-3">
                  <i class="fas fa-map-marker-alt me-2"></i>
                  <span>{{ $usuario->direccion ?: 'Sin dirección cargada' }}</span>
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- Sidebar (solo PC) -->
        <aside class="perfil-sidebar pf-card mt-4">
          <h3><i class="fas fa-sliders-h me-2"></i>Opciones</h3>
          <div class="d-grid gap-2">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
              <i class="fas fa-box me-2"></i>Ver Pedidos
            </button>

            <a href="{{ route('perfil.edit') }}" class="btn btn-outline-light">
              <i class="fas fa-user-edit me-2"></i>Editar Perfil
            </a>

            <form action="{{ route('logout') }}" method="POST" class="d-grid form-logout">
              @csrf
              <button type="submit" class="btn btn-danger">
                <i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión
              </button>
            </form>

            <form action="{{ route('perfil.desactivar') }}" method="POST" class="d-grid desactivar-cuenta">
              @csrf
              <button type="submit" class="btn btn-dark">
                <i class="fas fa-user-slash me-2"></i>Desactivar Cuenta
              </button>
            </form>
          </div>
        </aside>
      </div>

      <!-- COLUMNA DERECHA: datos del perfil + tarjetas secundarias -->
      <div class="col-lg-8 d-flex flex-column justify-content-between">

        <!-- Datos personales -->
        <div class="pf-card mb-4 h-100">
          <div class="pf-card-body">
            <h2 class="pf-title"><i class="fas fa-id-card me-2"></i>Mi Perfil</h2>

            <div class="row">
              <div class="col-sm-4 pf-label">Nombre de usuario</div>
              <div class="col-sm-8 pf-value">{{ $usuario->name }}</div>
            </div>
            <hr class="pf-hr">

            <div class="row">
              <div class="col-sm-4 pf-label">Nombre completo</div>
              <div class="col-sm-8 pf-value">{{ $usuario->name_complete ?: '-' }}</div>
            </div>
            <hr class="pf-hr">

            <div class="row">
              <div class="col-sm-4 pf-label">Dirección</div>
              <div class="col-sm-8 pf-value">{{ $usuario->direccion ?: '-' }}</div>
            </div>
            <hr class="pf-hr">

            <div class="row">
              <div class="col-sm-4 pf-label">Teléfono</div>
              <div class="col-sm-8 pf-value">{{ $usuario->telefono ?: '-' }}</div>
            </div>
            <hr class="pf-hr">

            <div class="row">
              <div class="col-sm-4 pf-label">Rol</div>
              <div class="col-sm-8 pf-value">{{ $usuario->rol->nombre_rol }}</div>
            </div>
          </div>
        </div>

        <!-- Tarjetas secundarias -->
        <div class="row g-4 h-100">

          <!-- Mi cuenta -->
          <div class="col-md-6">
            <div class="pf-card h-100">
              <div class="pf-card-body">
                <h3 class="pf-title pf-title-sm"><i class="fas fa-user-circle me-2"></i>Mi cuenta</h3>
                <ul class="pf-stats list-unstyled mb-0">
                  <li><span>Correo electrónico</span><strong>{{ $usuario->email }}</strong></li>
                  <li><span>Cliente desde</span><strong>{{ $usuario->created_at->format('d/m/Y') }}</strong></li>
                </ul>
              </div>
            </div>
          </div>

          <!-- Resumen de pedidos -->
          <div class="col-md-6">
            <div class="pf-card h-100">
              <div class="pf-card-body d-flex flex-column">
                <h3 class="pf-title pf-title-sm"><i class="fas fa-receipt me-2"></i>Resumen de pedidos</h3>
                <ul class="pf-stats list-unstyled mb-4">
                  <li><span>Pedidos realizados</span><strong>{{ $pedidos->count() }}</strong></li>
                  <li><span>Último pedido</span><strong>{{ $ultimoPedido ? '#' . $ultimoPedido->id_pedido : '-' }}</strong></li>
                  <li>
                    <span>Estado</span>
                    <span class="badge pf-badge-ok">{{ $ultimoPedido?->estado?->nombre_estado ?? 'Sin pedidos' }}</span>
                  </li>
                  <li>
                    <span>Total</span>
                    <strong>{{ $ultimoPedido ? '$' . number_format($ultimoPedido->precio_total, 0, ',', '.') : '$0' }}</strong>
                  </li>
                </ul>
                <button type="button" class="btn btn-primary w-100 mt-auto" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                  <i class="fas fa-box me-2"></i>Ver detalle
                </button>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</section>

<!-- Modal de pedidos -->
<div
  class="modal fade"
  id="staticBackdrop"
   role="dialog"
  data-bs-backdrop="static"
  data-bs-keyboard="false"
  tabindex="-1"
  aria-labelledby="staticBackdropLabel"
  aria-hidden="true"
>
  <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered" style="margin-top: 5rem;">
    <div class="modal-content pf-modal" style="background-color: #19121b;">
      <div class="modal-header">
        <h3 class="modal-title" id="staticBackdropLabel">Mis pedidos</h3>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        @forelse ($pedidos as $pedido)
          <div class="pedido mb-3">
            <h4>Pedido #{{ $pedido->id_pedido }}</h4>
            <p>Fecha: {{ $pedido->fecha_pedido }}</p>
            <p>Estado: {{ $pedido->estado?->nombre_estado ?? '-' }}</p>
            <ul>
              @foreach ($pedido->productos as $producto)
                <li>{{ $producto->nombre_producto }} x{{ $producto->pivot->cantidadComprada }}</li>
              @endforeach
            </ul>
            <p><strong>Total: ${{ number_format($pedido->precio_total, 0, ',', '.') }}</strong></p>
          </div>
        @empty
          <p class="mb-0">Todavía no realizaste pedidos.</p>
        @endforelse
      </div>
    </div>
  </div>
</div>

<!-- Menú móvil -->
<nav class="menu-movil" aria-label="Opciones del perfil">
  <button type="button" class="btn btn-primary pedidonav" data-bs-toggle="modal" data-bs-target="#staticBackdrop" aria-label="Ver pedidos">
    <i class="fas fa-box"></i>
  </button>

  <a href="{{ route('perfil.edit') }}" class="btn btn-outline-light editarnav" aria-label="Editar perfil">
    <i class="fas fa-user-edit"></i>
  </a>

  <form action="{{ route('logout') }}" method="POST" class="d-inline form-logout">
    @csrf
    <button type="submit" class="btn btn-danger cerrarnav" aria-label="Cerrar sesión">
      <i class="fas fa-sign-out-alt"></i>
    </button>
  </form>

  <form action="{{ route('perfil.desactivar') }}" method="POST" class="d-inline desactivar-cuenta">
    @csrf
    <button type="submit" class="btn btn-dark borrarnav" aria-label="Desactivar cuenta">
      <i class="fas fa-user-slash"></i>
    </button>
  </form>
</nav>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.form-logout').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            Swal.fire({
                title: '¿Cerrar sesión?',
                text: 'Estás por cerrar tu sesión. Vas a tener que volver a ingresar tus datos para entrar.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, cerrar sesión',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    });

    document.querySelectorAll('.desactivar-cuenta').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            Swal.fire({
                title: '¿Seguro que querés dar de baja tu cuenta?',
                text: 'Tu cuenta quedará suspendida y no vas a poder iniciar sesión hasta que soporte la reactive.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, desactivar cuenta',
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