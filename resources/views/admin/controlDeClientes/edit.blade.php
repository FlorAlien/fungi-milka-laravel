@extends('layoutAdmin.appAdmin')
@section('title', 'Editar clientes - Admin')

@section('content')
<section id="contactanos" class="registro container-fluid">
  <h2>Editar Cliente: {{ $cliente->name }}</h2>

  <div class="div-style-1">
    <div id="form" class="d-flex flex-column align-items-center">

      <form
        autocomplete="off"
        action="{{ route('clientes.update', $cliente->id) }}"
        method="POST"
        class="d-flex flex-column align-items-center"
        style="width: 80vw"
      >
        @csrf
        @method('PUT')

        @if ($errors->any())
          <div class="alert alert-danger w-100 mb-3" style="max-width: 600px;">
            <strong class="d-block mb-2">Por favor, corrige los siguientes errores:</strong>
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
                  value="{{ old('name_complete', $cliente->name_complete) }}"
                  id="name_complete"
                  placeholder="Nombre Completo"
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
                  value="{{ old('telefono', $cliente->telefono) }}"
                  id="telefono"
                  pattern="^[0-9]{10}$"
                  placeholder="Ej: 1102345678"
                >
                <small id="errorTelefono" style="color: red; display: none">Solo se permiten números.</small>
              </div>
              <div>
                <label for="email">E-mail</label>
                <input
                  class="mb-3 imheree"
                  required
                  type="email"
                  name="email"
                  value="{{ old('email', $cliente->email) }}"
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
                <label for="direccion">Dirección completa</label>
                <input
                  class="mb-3"
                  required
                  type="text"
                  name="direccion"
                  maxlength="100"
                  value="{{ old('direccion', $cliente->direccion) }}"
                  id="direccion"
                  placeholder="Calle y Número"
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
                  value="{{ old('name', $cliente->name) }}"
                  id="name"
                  placeholder="User123"
                >
                <small id="errorUsuario" style="color: red; display: none">
                  El nombre de usuario debe tener entre 3 y 30 caracteres.
                </small>
              </div>
            </div>
          </div>

          <div class="enviar celu d-flex gap-2">
            <a href="{{ route('clientes.index') }}" class="btn btn-secondary mt-2 d-flex align-items-center justify-content-center" style="height: fit-content; padding: 10px 20px;">
              Cancelar
            </a>
            <button class="mt-2" type="submit">Actualizar Cliente</button>
          </div>

        </div>
      </form>
    </div>
  </div>
</section>
@endsection