@extends('layoutAdmin.appAdmin')
@section('title', 'Crear Admin - Admin')

@section('content')
<section id="contactanos" class="registro container-fluid">
  <h2>Crear Administrador</h2>

  <div>
    <div id="form" class="d-flex flex-column align-items-center">

      <form
        autocomplete="off"
        action="{{ route('admins.store') }}"
        method="POST"
        id="formWizardUsuario"
        class="d-flex flex-column align-items-center"
        style="width: 80vw"
      >
        @csrf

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

        <div class="wizard-step" id="step1">
          <h3>Datos Personales</h3>
          <div class="onecolumn">
            <div class="secondscolumn">
              <label for="nombre">Nombre</label>
              <input
                class="mb-3"
                required
                type="text"
                name="nombre"
                id="nombre"
                maxlength="255"
                placeholder="Nombre"
                value="{{ old('nombre') }}"
              >
            </div>
            <div>
              <label for="apellido">Apellido</label>
              <input
                class="mb-3"
                required
                type="text"
                name="apellido"
                id="apellido"
                maxlength="255"
                placeholder="Apellido"
                value="{{ old('apellido') }}"
              >
            </div>
          </div>
          <a href="{{ route('admins.index') }}" class="btn btn-secondary me-2">
            Cancelar
          </a>
          <button
            type="button"
            class="btn btn-primary"
            onclick="nextStepUsuario(1)"
          >
            Continuar
          </button>
        </div>

        <div class="wizard-step d-none" id="step2">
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
                id="telefono"
                maxlength="10"
                pattern="^[0-9]{10}$"
                placeholder="Ej: 1102345678"
                value="{{ old('telefono') }}"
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
                id="email"
                placeholder="admin@email.com"
                value="{{ old('email') }}"
              >
            </div>
          </div>
          <button
            type="button"
            class="btn btn-secondary me-2"
            onclick="prevStepUsuario(2)"
          >
            Atrás
          </button>
          <button
            type="button"
            class="btn btn-primary"
            onclick="nextStepUsuario(2)"
          >
            Continuar
          </button>
        </div>

        <div class="wizard-step d-none" id="step3">
          <h3>Dirección</h3>
          <div class="onecolumn">
            <div class="secondscolumn">
              <label for="calle">Nombre de calle</label>
              <input
                class="mb-3"
                required
                type="text"
                name="calle"
                id="calle"
                maxlength="255"
                placeholder="Nombre de calle"
                value="{{ old('calle') }}"
              >
            </div>
            <div>
              <label for="numero">Número de calle</label>
              <input
                class="mb-3"
                required
                type="text"
                name="numero"
                id="numero"
                maxlength="255"
                placeholder="Número de calle"
                value="{{ old('numero') }}"
              >
            </div>
          </div>
          <button
            type="button"
            class="btn btn-secondary me-2"
            onclick="prevStepUsuario(3)"
          >
            Atrás
          </button>
          <button
            type="button"
            class="btn btn-primary"
            onclick="nextStepUsuario(3)"
          >
            Continuar
          </button>
        </div>

        <div class="wizard-step d-none" id="step4">
          <h3>Datos de Usuario</h3>
          <div class="onecolumn">
            <div class="secondscolumn">
              <label for="nombre_usuario">Nombre de Usuario</label>
              <input
                class="mb-3"
                required
                type="text"
                name="nombre_usuario"
                id="nombre_usuario"
                minlength="4"
                maxlength="30"
                placeholder="Admin123"
                value="{{ old('nombre_usuario') }}"
              >
              <small id="errorUsuario" style="color: red; display: none">
                El usuario debe comenzar con mayúscula y tener entre 4 y 30 caracteres.
              </small>
            </div>
            <div>
              <label for="contrasena">Contraseña</label>
              <input
                class="mb-3"
                required
                type="password"
                name="contrasena"
                id="contrasena"
                minlength="8"
                autocomplete="new-password"
                placeholder="Mínimo 8 caracteres"
              >
              <small id="errorPassword" style="color: red; display: none">
                La contraseña debe tener al menos 8 caracteres, una mayúscula y un número (sin espacios).
              </small>
            </div>
          </div>

          <div class="mt-3">
            <button
              type="button"
              class="btn btn-secondary me-2"
              onclick="prevStepUsuario(4)"
            >
              Atrás
            </button>
            <button
              type="button"
              class="btn btn-primary"
              onclick="nextStepUsuario(4)"
            >
              Continuar
            </button>
          </div>
        </div>

        <div class="wizard-step d-none" id="step5">
          <h3>Resumen Final</h3>
          <div id="resumenUsuario" class="p-3 border rounded"></div>

          <div class="mt-3">
            <button
              type="button"
              class="btn btn-secondary me-2"
              onclick="prevStepUsuario(5)"
            >
              Atrás
            </button>
            <button type="submit" class="btn btn-success">
              Registrar
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>
</section>

<script>
  function nextStepUsuario(current) {
    const stepDiv = document.getElementById("step" + current);
    const inputs = stepDiv.querySelectorAll("input, select, textarea");

    for (const input of inputs) {
      if (!input.checkValidity()) {
        input.reportValidity();
        return;
      }
    }

    stepDiv.classList.add("d-none");
    const next = current + 1;
    const nextDiv = document.getElementById("step" + next);

    if (next === 5) {
      const resumen = document.getElementById("resumenUsuario");
      resumen.textContent = "";

      const campos = [
        { etiqueta: "Nombre: ", valor: document.getElementById("nombre").value },
        { etiqueta: "Apellido: ", valor: document.getElementById("apellido").value },
        { etiqueta: "Teléfono: ", valor: document.getElementById("telefono").value },
        { etiqueta: "Email: ", valor: document.getElementById("email").value },
        { etiqueta: "Calle: ", valor: document.getElementById("calle").value },
        { etiqueta: "Número: ", valor: document.getElementById("numero").value },
        { etiqueta: "Usuario: ", valor: document.getElementById("nombre_usuario").value },
      ];

      for (const campo of campos) {
        const p = document.createElement("p");
        const strong = document.createElement("strong");
        strong.textContent = campo.etiqueta;

        const spanValor = document.createElement("span");
        spanValor.textContent = campo.valor;

        p.appendChild(strong);
        p.appendChild(spanValor);
        resumen.appendChild(p);
      }
    }

    nextDiv.classList.remove("d-none");
  }

  function prevStepUsuario(current) {
    document.getElementById("step" + current).classList.add("d-none");
    document.getElementById("step" + (current - 1)).classList.remove("d-none");
  }
</script>
@endsection