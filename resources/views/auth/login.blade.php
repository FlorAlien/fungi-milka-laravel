@extends('layout.template')

@section('title', 'Iniciar Sesión')

@section('content')
<section id="loginClient" class="login-container">
  <div class="login-card">

    <h2>Iniciar Sesión</h2>

    <form id="loginForm" method="POST" action="{{ route('login.post') }}">
      @csrf

      <div class="input-group-custom">
        <i class="fa-regular fa-envelope"></i>
        <input
          type="email"
          name="email"
          id="email"
          placeholder="Ingresar Email..."
          autocomplete="email"
          value="{{ old('email') }}"
          required
        >
      </div>

      <div class="input-group-custom">
        <i class="fa-solid fa-lock"></i>
        <input
          type="password"
          name="password"
          id="password"
          placeholder="Ingresar clave..."
          autocomplete="current-password"
          required
        >
      </div>

      <div class="login-links">
        <a href="{{ route('register') }}">Registrarme</a>
      </div>

      <button type="submit" class="btn-login">LOGIN</button>

      <p class="privacy">Política de Privacidad</p>
    </form>

    @error('email')
      <div class="alert alert-danger mt-2">
        {{ $message }}
      </div>
    @enderror

  </div>
</section>
@endsection