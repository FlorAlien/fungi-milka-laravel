@extends('layoutAdmin.appAdminLogin')

@section('title', 'Login Admin')

@section('content')
<section id="loginAdmin">
  <div class="login-container">
    <!-- Lado izquierdo con mensaje -->
    <div class="login-left">
      <h2>Hola de nuevo...</h2>
      <p>
        ¿List@ para trabajar con <strong>Fungi Milka</strong>?
        <br>Ingresa tus credenciales y entra al panel de administradores.
      </p>
    </div>

    <!-- Lado derecho con formulario -->
    <div class="login-right">
      <h3>Iniciar sesión</h3>
      <form id="loginForm" method="POST" action="{{ route('login.admin.post') }}">
        @csrf

        <div class="mb-3">
          <label for="email_admin" class="form-label">Email</label>
          <input
            type="email"
            class="form-control"
            id="email_admin"
            name="email"
            placeholder="Email de usuario"
            autocomplete="email"
            value="{{ old('email') }}"
            required
          >
          <small id="errorUsuario" class="error-msg">El Email es inválido.</small>
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Contraseña</label>
          <input
            type="password"
            class="form-control"
            id="password"
            name="password"
            placeholder="Contraseña"
            autocomplete="current-password"
            required
          >
          <small id="errorPassword" class="error-msg">Contraseña incorrecta.</small>
        </div>

        <button type="submit" class="btn btn-primary w-100">
          Ingresar
        </button>
      </form>
    </div>
  </div>

  @error('email')
    <div class="alert alert-danger mt-2">
      {{ $message }}
    </div>
  @enderror
</section>
@endsection