@extends('layoutAdmin.appAdmin')
@section('title', 'Perfil de Administrador')

@section('content')
@php
    $rolAdmin = $admin->rol?->nombre_rol ?? ($admin->id_rol === 1 ? 'Administrador General' : 'Personal');
@endphp

<section id="perfil-user">
  <div class="container-xl pf-wrap">

    <div class="row g-4">

      <!-- COLUMNA IZQUIERDA: identidad + accesos rápidos -->
      <div class="col-lg-4">

        <!-- Tarjeta de identidad -->
        <div class="pf-card">
          <div class="pf-card-body">
            <div class="d-flex flex-column align-items-center text-center">
              <img
                src="{{ asset('storage/imagenes/background/icon-perfil.jpg') }}"
                alt="Avatar de {{ $admin->name }}"
                class="rounded-circle pf-avatar"
                width="130"
                height="130"
              >
              <div class="mt-3">
                <h2 class="pf-name">{{ $admin->name_complete ?: $admin->name }}</h2>
                <span class="badge pf-badge">{{ $rolAdmin }}</span>
                <p class="pf-muted mt-3 mb-0">
                  <i class="fas fa-envelope me-2"></i>
                  <span>{{ $admin->email }}</span>
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- Sidebar (solo PC) -->
        <aside class="perfil-sidebar pf-card mt-4">
          <h3><i class="fas fa-sliders-h me-2"></i>Panel Admin</h3>
          <div class="d-grid gap-2">
            <a href="{{ route('admin.controlDePedidos.index') }}" class="btn btn-primary">
              <i class="fas fa-shopping-basket me-2"></i>Controlar Pedidos
            </a>

            <a href="{{ route('productos.index') }}" class="btn btn-secondary">
              <i class="fas fa-boxes me-2"></i>Gestionar Productos
            </a>

            <a href="{{ route('admin.editPerfil') }}" class="btn btn-outline-light">
              <i class="fas fa-user-edit me-2"></i>Editar Datos
            </a>

            <form action="{{ route('logout') }}" method="POST" class="d-grid form-logout">
              @csrf
              <button type="submit" class="btn btn-danger">
                <i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión
              </button>
            </form>
          </div>
        </aside>
      </div>

      <!-- COLUMNA DERECHA: datos básicos + tarjetas operativas -->
      <div class="col-lg-8 d-flex flex-column justify-content-between">

        <!-- Datos esenciales del admin -->
        <div class="pf-card mb-4 h-100">
          <div class="pf-card-body">
            <h2 class="pf-title"><i class="fas fa-user-shield me-2"></i>Mi Perfil Administrativo</h2>

            <div class="row">
              <div class="col-sm-4 pf-label">Nombre de usuario</div>
              <div class="col-sm-8 pf-value">{{ $admin->name }}</div>
            </div>
            <hr class="pf-hr">

            <div class="row">
              <div class="col-sm-4 pf-label">Nombre completo</div>
              <div class="col-sm-8 pf-value">{{ $admin->name_complete ?: '-' }}</div>
            </div>
            <hr class="pf-hr">

            <div class="row">
              <div class="col-sm-4 pf-label">Teléfono</div>
              <div class="col-sm-8 pf-value">{{ $admin->telefono ?: 'No especificado' }}</div>
            </div>
            <hr class="pf-hr">

            <div class="row">
              <div class="col-sm-4 pf-label">Rol</div>
              <div class="col-sm-8 pf-value">
                <span class="badge bg-danger px-2 py-1">{{ $rolAdmin }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Tarjetas secundarias -->
        <div class="row g-4 h-100">

          <!-- Datos de acceso -->
          <div class="col-md-6">
            <div class="pf-card h-100">
              <div class="pf-card-body">
                <h3 class="pf-title pf-title-sm"><i class="fas fa-id-badge me-2"></i>Cuenta</h3>
                <ul class="pf-stats list-unstyled mb-0">
                  <li><span>Correo</span><strong>{{ $admin->email }}</strong></li>
                  <li><span>Activo desde</span><strong>{{ $admin->created_at?->format('d/m/Y') ?? '-' }}</strong></li>
                </ul>
              </div>
            </div>
          </div>

          <!-- Estado general de pedidos de la tienda -->
          <div class="col-md-6">
            <div class="pf-card h-100">
              <div class="pf-card-body d-flex flex-column">
                <h3 class="pf-title pf-title-sm"><i class="fas fa-clipboard-list me-2"></i>Pedidos de la tienda</h3>
                <ul class="pf-stats list-unstyled mb-4">
                  <li>
                    <span>Pendientes</span>
                    <span class="badge bg-warning text-dark">{{ $pedidosPendientes ?? 0 }}</span>
                  </li>
                  <li>
                    <span>En preparación</span>
                    <span class="badge bg-info text-dark">{{ $pedidosEnPreparacion ?? 0 }}</span>
                  </li>
                  <li>
                    <span>Total registrados</span>
                    <strong>{{ $totalPedidos ?? 0 }}</strong>
                  </li>
                </ul>

                <a href="{{ route('admin.controlDePedidos.index') }}" class="btn btn-primary w-100 mt-auto">
                  <i class="fas fa-arrow-right me-2"></i>Ir a pedidos
                </a>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</section>

<!-- Menú móvil -->
<nav class="menu-movil" aria-label="Opciones del panel admin">
  <a href="{{ route('admin.controlDePedidos.index') }}" class="btn btn-primary pedidonav" aria-label="Controlar pedidos">
    <i class="fas fa-clipboard-list"></i>
  </a>

  <a href="{{ route('productos.index') }}" class="btn btn-secondary" aria-label="Gestionar productos">
    <i class="fas fa-boxes"></i>
  </a>

  <a href="{{ route('admin.editPerfil') }}" class="btn btn-outline-light editarnav" aria-label="Editar perfil">
    <i class="fas fa-user-edit"></i>
  </a>

  <form action="{{ route('logout') }}" method="POST" class="d-inline form-logout">
    @csrf
    <button type="submit" class="btn btn-danger cerrarnav" aria-label="Cerrar sesión">
      <i class="fas fa-sign-out-alt"></i>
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
                text: 'Estás por cerrar tu sesión en el panel de administración.',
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
</script>
@endpush