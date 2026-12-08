@extends('layoutAdmin.appAdmin')
@section('title', 'Crear Producto')
@section('content')
<section id="contactanos" class="registro container-fluid crearProducto">
    <h2>Crea un producto</h2>

    @if (session('error'))
      <div class="alert alert-danger alert-dismissible fade show mx-auto mb-3" style="max-width: 700px;" role="alert">
        <i class="fa-solid fa-circle-exclamation me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
      </div>
    @endif

    @if ($errors->any())
      <div class="alert alert-danger alert-dismissible fade show mx-auto mb-3" style="max-width: 700px;" role="alert">
        <strong class="d-block mb-1"><i class="fa-solid fa-triangle-exclamation me-2"></i>Revisá los siguientes errores:</strong>
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
      </div>
    @endif

    <div class="crear">
      <form
        action="{{ route('productos.store') }}"
        method="POST"
        enctype="multipart/form-data"
        id="formWizard"
        class="d-flex flex-column align-items-center flex-sm-row w-100"
      >
      @csrf

        <div class="wizard-step" id="step1">
          <h3>Datos principales</h3>

          <div class="mb-3">
            <label for="nombre_producto" class="form-label">Nombre del producto</label>
            <input
              type="text"
              class="form-control @error('nombre_producto') is-invalid @enderror"
              name="nombre_producto"
              id="nombre_producto"
              value="{{ old('nombre_producto') }}"
              maxlength="100"
              required
              placeholder="Ej: Extracto de Melena de León"
            >
            @error('nombre_producto')
              <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="descripcion_texto" class="form-label">Descripción General</label>
            <textarea
              class="form-control @error('descripcion_texto') is-invalid @enderror"
              name="descripcion_texto"
              id="descripcion_texto"
              required
              placeholder="Describe el producto..."
              rows="3"
            >{{ old('descripcion_texto') }}</textarea>
            @error('descripcion_texto')
              <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="edicion" class="form-label">Edición</label>
            <select class="form-select @error('edicion') is-invalid @enderror" name="edicion" id="edicion" required>
              <option value=""> Seleccionar Edicion </option>
              <option value="limitada" {{ old('edicion') == 'limitada' ? 'selected' : '' }}>Limitada</option>
              <option value="normal" {{ old('edicion') == 'normal' ? 'selected' : '' }}>Normal</option>
            </select>
            @error('edicion')
              <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
          </div>

          <button type="button" class="btn btn-primary ayudaaaa" onclick="nextStep(1)">
            Continuar <i class="fa-solid fa-arrow-right "></i>
          </button>
        </div>

        <div class="wizard-step d-none" id="step2">
          <h3>Stock y categoría</h3>

          <div class="mb-3">
            <label for="stock" class="form-label">Stock / Cantidad</label>
            <input
              type="number"
              class="form-control @error('stock') is-invalid @enderror"
              name="stock"
              id="stock"
              value="{{ old('stock') }}"
              required
              min="0"
              placeholder="Ej: 10"
            >
            @error('stock')
              <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="precio" class="form-label">Precio</label>
            <input
              type="number"
              class="form-control @error('precio') is-invalid @enderror"
              name="precio"
              id="precio"
              value="{{ old('precio') }}"
              required
              min="0"
              step="0.01"
              placeholder="Ej: 499.99"
            >
            @error('precio')
              <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="id_categoria" class="form-label">Categoría</label>
            <select class="form-select @error('id_categoria') is-invalid @enderror" name="id_categoria" id="id_categoria" required>
              <option value=""> Seleccionar categoría </option>
              @foreach($categorias as $categoria)
                <option value="{{ $categoria->id_categoria ?? $categoria->id }}" {{ old('id_categoria') == ($categoria->id_categoria ?? $categoria->id) ? 'selected' : '' }}>
                    {{ $categoria->nombre_categoria ?? $categoria->nombre }}
                </option>
              @endforeach
            </select>
            @error('id_categoria')
              <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
          </div>

          <button type="button" class="btn btn-secondary me-2 ayudaaaa2" onclick="prevStep(2)">
            <i class="fa-solid fa-arrow-left-long"></i> Atrás
          </button>
          <button type="button" class="btn btn-primary ayudaaaa" onclick="nextStep(2)">
            Continuar <i class="fa-solid fa-arrow-right"></i>
          </button>
        </div>

        <div class="wizard-step d-none" id="step3">
          <h3>Imágenes del producto (Selecciona exactamente 3)</h3>

          <div class="mb-3">
            <label for="imagenes" class="form-label">Seleccionar 3 imágenes (JPG, PNG o WEBP · Máx. 2 MB c/u)</label>
            <input
              type="file"
              class="form-control @error('imagenes') is-invalid @enderror @error('imagenes.*') is-invalid @enderror"
              name="imagenes[]"
              id="imagenes"
              accept="image/jpeg,image/png,image/jpg,image/webp"
              multiple
              required
            >
            <div id="alertaImagenesJs" class="alert alert-warning mt-2 d-none" role="alert"></div>
            @error('imagenes')
              <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
            @error('imagenes.*')
              <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
          </div>

          <button type="button" class="btn btn-secondary me-2 ayudaaaa2" onclick="prevStep(3)">
            <i class="fa-solid fa-arrow-left-long"></i> Atrás
          </button>
          <button type="button" class="btn btn-primary ayudaaaa" onclick="nextStep(3)">
            Continuar <i class="fa-solid fa-arrow-right"></i>
          </button>
        </div>

        <div class="wizard-step d-none" id="step4">
          <h3>Resumen de datos</h3>
          <div id="resumen" class="mb-3"></div>

          <button type="button" class="btn btn-secondary me-2 ayudaaaa2" onclick="prevStep(4)">
            <i class="fa-solid fa-arrow-left-long"></i> Atrás
          </button>
          <button type="submit" class="btn btn-success ayudaaaa">
            Crear producto
          </button>
        </div>
      </form>
    </div>
</section>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const primerError = document.querySelector(".wizard-step .is-invalid");
    if (primerError) {
      const stepConError = primerError.closest(".wizard-step");
      if (stepConError && stepConError.id !== "step1") {
        document.getElementById("step1").classList.add("d-none");
        stepConError.classList.remove("d-none");
      }
    }
  });

  function mostrarAlertaImagen(mensaje) {
    const alerta = document.getElementById("alertaImagenesJs");
    alerta.textContent = mensaje;
    alerta.classList.remove("d-none");

    if (typeof Swal !== "undefined") {
      Swal.fire({
        icon: "warning",
        title: "Revisá las imágenes",
        text: mensaje,
        confirmButtonText: "Entendido"
      });
    }
  }

  function nextStep(current) {
    const stepDiv = document.getElementById("step" + current);
    const inputs = stepDiv.querySelectorAll("input, select, textarea");

    for (const input of inputs) {
      if (!input.checkValidity()) {
        input.reportValidity();
        return;
      }
    }

    if (current === 3) {
      const fileInput = document.getElementById("imagenes");
      const alerta = document.getElementById("alertaImagenesJs");
      alerta.classList.add("d-none");

      if (fileInput.files.length !== 3) {
        mostrarAlertaImagen("Por favor, seleccioná exactamente 3 imágenes.");
        return;
      }

      const tiposPermitidos = ["image/jpeg", "image/png", "image/jpg", "image/webp"];
      const maxBytes = 2 * 1024 * 1024;

      for (const file of fileInput.files) {
        if (!tiposPermitidos.includes(file.type)) {
          mostrarAlertaImagen(`El archivo "${file.name}" no es válido. Usá JPG, PNG o WEBP.`);
          return;
        }
        if (file.size > maxBytes) {
          mostrarAlertaImagen(`La imagen "${file.name}" supera los 2 MB permitidos.`);
          return;
        }
      }
    }

    stepDiv.classList.add("d-none");
    const next = current + 1;
    const nextDiv = document.getElementById("step" + next);

    if (next === 4) {
      const files = document.getElementById("imagenes").files;
      let nombresImagenes = "";
      for (let i = 0; i < files.length; i++) {
        nombresImagenes += `<li>Vista ${i + 1}: ${files[i].name}</li>`;
      }

      const resumen = document.getElementById("resumen");
      resumen.innerHTML = `
        <p><strong>Nombre:</strong> ${document.getElementById("nombre_producto").value}</p>
        <p><strong>Descripción:</strong> ${document.getElementById("descripcion_texto").value}</p>
        <p><strong>Edición:</strong> ${document.getElementById("edicion").value}</p>
        <p><strong>Stock:</strong> ${document.getElementById("stock").value}</p>
        <p><strong>Precio:</strong> $${document.getElementById("precio").value}</p>
        <p><strong>Categoría:</strong> ${document.getElementById("id_categoria").selectedOptions[0].text}</p>
        <p><strong>Imágenes seleccionadas:</strong></p>
        <ul>${nombresImagenes}</ul>
      `;
    }

    nextDiv.classList.remove("d-none");
  }

  function prevStep(current) {
    document.getElementById("step" + current).classList.add("d-none");
    document.getElementById("step" + (current - 1)).classList.remove("d-none");
  }
</script>
@endsection