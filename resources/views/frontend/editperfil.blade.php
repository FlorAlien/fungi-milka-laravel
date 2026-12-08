@extends('layout.template')
@section('title', 'Editar Perfil')

@section('content')
<section id="contactanos" class="registro container-fluid">
  <h2>Editar Perfil</h2>

  <div class="div-style-1">
    <div id="form" class="d-flex flex-column align-items-center">

      <form
        autocomplete="off"
        action="{{ route('perfil.update') }}"
        method="POST"
        class="d-flex flex-column align-items-center"
        style="width: 80vw"
      >
        @csrf
        @method('PUT')

        @if ($errors->any())
          <div class="alert alert-danger w-100 mb-3" style="max-width: 600px;">
            <strong class="d-block mb-2">Por favor, corregí los siguientes errores:</strong>
            <ul class="mb-0">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <div class="pe-3 justify-content-center editForm">
          <div class="datosPersonales">
            <h3>Datos Personales</h3>
            <div class="onecolumn">
              <div class="secondscolumn">
                <label for="name_complete">Nombre Completo</label>
                <input
                  class="mb-3"
                  required
                  type="text"
                  name="name_complete"
                  maxlength="50"
                  value="{{ old('name_complete', $usuario->name_complete) }}"
                  id="name_complete"
                  placeholder="Nombre y apellido"
                >
              </div>
            </div>
          </div>

          <div class="contacto">
            <h3>Contacto</h3>
            <div class="onecolumn">
              <div class="secondscolumn">
                <label for="telefono">Nro. de teléfono</label>
                <input
                  class="mb-3"
                  required
                  type="tel"
                  inputmode="numeric"
                  name="telefono"
                  maxlength="10"
                  value="{{ old('telefono', $usuario->telefono) }}"
                  id="telefono"
                  pattern="^[0-9]{10}$"
                  placeholder="{área}{número}, Ej: 1102345678"
                >
                <small id="errorTelefono" style="color: red; display: none">
                  Solo se permiten 10 números.
                </small>
              </div>
              <div>
                <label for="email">E-mail</label>
                <input
                  class="mb-3 imheree"
                  required
                  type="email"
                  name="email"
                  value="{{ old('email', $usuario->email) }}"
                  id="email"
                  placeholder="johndoe@email.com"
                >
              </div>
            </div>
          </div>

          <div class="direccion">
            <h3>Dirección</h3>
            <div class="onecolumn">
              <div class="secondscolumn">
                <label for="direccion">Dirección</label>
                <input
                  class="mb-3"
                  required
                  type="text"
                  name="direccion"
                  maxlength="100"
                  value="{{ old('direccion', $usuario->direccion) }}"
                  id="direccion"
                  placeholder="Nombre y número de calle"
                >
              </div>
            </div>
          </div>

          <div class="datosUsuario">
            <h3>Datos de Usuario</h3>
            <div class="onecolumn">
              <div class="secondscolumn">
                <label for="name">Nombre de Usuario</label>
                <input
                  class="mb-3"
                  required
                  type="text"
                  name="name"
                  minlength="3"
                  maxlength="30"
                  value="{{ old('name', $usuario->name) }}"
                  id="name"
                  placeholder="User123"
                >
                <small id="errorUsuario" style="color: red; display: none">
                  Debe tener entre 3 y 30 caracteres y contener solo letras y números (sin espacios ni símbolos).
                </small>
              </div>
              <div>
                <label for="contrasena">Nueva Contraseña (opcional)</label>
                <input
                  class="mb-3 contrasena"
                  type="password"
                  name="contrasena"
                  minlength="8"
                  id="contrasena"
                  autocomplete="new-password"
                  placeholder="Dejala vacía para mantener la actual"
                >
                <small id="errorPassword" style="color: red; display: none">
                  Mínimo 8 caracteres.
                </small>
              </div>
            </div>
          </div>

          <div class="enviar celu d-flex flex-column align-items-center gap-2">
            <button class="mt-2" type="submit">Actualizar Perfil</button>
            <a href="{{ route('perfil.index') }}" class="btn btn-outline-light btn-sm mt-2">Volver al perfil</a>
          </div>
        </div>
      </form>

    </div>
  </div>
</section>
@endsection