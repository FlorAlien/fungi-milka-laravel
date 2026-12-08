@extends('layoutAdmin.appAdmin')
@section('title', 'Editar Producto')
@section('content')
<section id="contactanos" class="registro container-fluid crearProducto">
    <h2>Editar un producto</h2>

    <div class="crear">
      <form
        action="{{ route('productos.update', $producto->id_producto) }}"
        method="POST"
        enctype="multipart/form-data"
        id="formWizard"
        class="d-flex flex-column align-items-center flex-sm-row w-100"
      >
        @csrf
        @method('PUT')

        <div class="wizard-step" id="step1">
          <h3>Datos principales</h3>

          <div class="mb-3">
            <label for="nombre_producto" class="form-label">Nombre del producto</label>
            <input
              type="text"
              class="form-control"
              name="nombre_producto"
              id="nombre_producto"
              required
              placeholder="Ej: Labial Gótico"
              value="{{ old('nombre_producto', $producto->nombre_producto) }}"
            >
            @error('nombre_producto')
              <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="descripcion_texto" class="form-label">Descripción</label>
            <textarea
              class="form-control"
              name="descripcion_texto"
              id="descripcion_texto"
              required
              placeholder="Describe el producto..."
              rows="3"
            >{{ old('descripcion_texto', $producto->descripcion_texto) }}</textarea>
            @error('descripcion_texto')
              <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="descripcion_features" class="form-label">Características (Opcional)</label>
            <textarea
              class="form-control"
              name="descripcion_features"
              id="descripcion_features"
              placeholder="Detalles técnicos, materiales, etc..."
              rows="2"
            >{{ old('descripcion_features', $producto->descripcion_features) }}</textarea>
            @error('descripcion_features')
              <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="marca" class="form-label">Marca</label>
            <input
              type="text"
              class="form-control"
              name="marca"
              id="marca"
              maxlength="100"
              placeholder="Máx 100 caracteres"
              value="{{ old('marca', $producto->marca) }}"
              required
            >
            @error('marca')
              <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="edicion" class="form-label">Edición</label>
            <select
              class="form-select"
              name="edicion"
              id="edicion"
              required
            >
              <option value=""> Seleccionar Edicion </option>
              <option value="limitada" {{ old('edicion', $producto->edicion) == 'limitada' ? 'selected' : '' }}>Limitada</option>
              <option value="normal" {{ old('edicion', $producto->edicion) == 'normal' ? 'selected' : '' }}>Normal</option>
            </select>
            @error('edicion')
              <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
          </div>

          <button
            type="button"
            class="btn btn-primary ayudaaaa"
            onclick="nextStep(1)"
          >
            Continuar <i class="fa-solid fa-arrow-right "></i>
          </button>
        </div>

        <div class="wizard-step d-none" id="step2">
          <h3>Stock y categoría</h3>

          <div class="mb-3">
            <label for="stock" class="form-label">Cantidad en Stock</label>
            <input
              type="number"
              class="form-control"
              name="stock"
              id="stock"
              required
              min="0"
              placeholder="Ej: 10"
              value="{{ old('stock', $producto->stock) }}"
            >
            @error('stock')
              <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="precio" class="form-label">Precio</label>
            <input
              type="number"
              class="form-control"
              name="precio"
              id="precio"
              required
              min="0"
              step="0.01"
              placeholder="Ej: 499.99"
              value="{{ old('precio', $producto->precio) }}"
            >
            @error('precio')
              <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="id_categoria" class="form-label">Categoría</label>
            <select
              class="form-select"
              name="id_categoria"
              id="id_categoria"
              required
            >
              <option value=""> Seleccionar categoría </option>
              @foreach($categorias as $categoria)
                <option value="{{ $categoria->id_categoria }}" {{ old('id_categoria', $producto->id_categoria) == $categoria->id_categoria ? 'selected' : '' }}>
                  {{ $categoria->nombre_categoria }}
                </option>
              @endforeach
            </select>
            @error('id_categoria')
              <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
          </div>

          <button
            type="button"
            class="btn btn-secondary me-2 ayudaaaa2"
            onclick="prevStep(2)"
          >
            <i class="fa-solid fa-arrow-left-long"></i> Atrás
          </button>
          <button
            type="button"
            class="btn btn-primary ayudaaaa"
            onclick="nextStep(2)"
          >
            Continuar <i class="fa-solid fa-arrow-right"></i>
          </button>
        </div>

        <div class="wizard-step d-none" id="step3">
          <h3>Imágenes del producto (Reemplazar con 3 nuevas)</h3>

          <div class="mb-3">
            <label for="imagenes" class="form-label">Seleccionar 3 imágenes nuevas</label>
            <input
              type="file"
              class="form-control"
              name="imagenes[]"
              id="imagenes"
              accept="image/*"
              multiple
              required
            >
            @error('imagenes')
              <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
            @error('imagenes.*')
              <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
          </div>

          <button
            type="button"
            class="btn btn-secondary me-2 ayudaaaa2"
            onclick="prevStep(3)"
          >
            <i class="fa-solid fa-arrow-left-long"></i> Atrás
          </button>
          <button
            type="button"
            class="btn btn-primary ayudaaaa"
            onclick="nextStep(3)"
          >
            Continuar <i class="fa-solid fa-arrow-right"></i>
          </button>
        </div>

        <div class="wizard-step d-none" id="step4">
          <h3>Resumen de datos</h3>
          <div id="resumen" class="mb-3"></div>

          <button
            type="button"
            class="btn btn-secondary me-2 ayudaaaa2"
            onclick="prevStep(4)"
          >
            <i class="fa-solid fa-arrow-left-long"></i> Atrás
          </button>
          <button type="submit" class="btn btn-success ayudaaaa">
            Actualizar producto
          </button>
        </div>
      </form>
    </div>
</section>

<script>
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
      if (fileInput.files.length !== 3) {
        alert("Por favor, selecciona exactamente 3 imágenes para actualizar.");
        return;
      }
    }

    stepDiv.classList.add("d-none");
    const next = current + 1;
    const nextDiv = document.getElementById("step" + next);

    if (next === 4) {
      const files = document.getElementById("imagenes").files;
      let nombresImagenes = "";
      for (let i = 0; i < files.length; i++) {
        nombresImagenes += `<li>${files[i].name}</li>`;
      }

      const resumen = document.getElementById("resumen");
      resumen.innerHTML = `
        <p><strong>Nombre:</strong> ${document.getElementById("nombre_producto").value}</p>
        <p><strong>Descripción:</strong> ${document.getElementById("descripcion_texto").value}</p>
        <p><strong>Características:</strong> ${document.getElementById("descripcion_features").value || 'Ninguna'}</p>
        <p><strong>Marca:</strong> ${document.getElementById("marca").value}</p>
        <p><strong>Edición:</strong> ${document.getElementById("edicion").value}</p>
        <p><strong>Cantidad en Stock:</strong> ${document.getElementById("stock").value}</p>
        <p><strong>Precio:</strong> $${document.getElementById("precio").value}</p>
        <p><strong>Categoría:</strong> ${document.getElementById("id_categoria").selectedOptions[0].text}</p>
        <p><strong>Nuevas imágenes a subir:</strong></p>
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
