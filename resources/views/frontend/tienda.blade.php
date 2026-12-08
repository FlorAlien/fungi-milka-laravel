@extends('layout.template')

@section('title', 'Tienda')

@section('content')
<section id="tiendita">


  <div id="box-orden">
    <!-- Barra Lateral de Filtros -->
    <aside class="asideOne">
      <form method="GET" action="{{ url()->current() }}" class="aside11">
@csrf
        <!-- Filtro por Edición / Tipo -->
        <div class="mt-3">
          <h2>Edición</h2>

          <label class="marca-item">
            <input type="checkbox" name="edicion[]" value="normal" {{ in_array('normal', request('edicion', [])) ? 'checked' : '' }}>
            <span class="custom-check"></span>
            Normal
          </label>

          <label class="marca-item">
            <input type="checkbox" name="edicion[]" value="limitada" {{ in_array('limitada', request('edicion', [])) ? 'checked' : '' }}>
            <span class="custom-check"></span>
            Edición Limitada
          </label>
        </div>

        <!-- Filtro por Categorías dinámicas desde la BD -->
        <div class="mt-3">
          <h2>Categorías</h2>

          @foreach ($categorias as $categoria)
            <label class="marca-item">
              <input
                type="checkbox"
                name="categorias[]"
                value="{{ $categoria->id_categoria }}"
                {{ in_array($categoria->id_categoria, request('categorias', [])) ? 'checked' : '' }}
              >
              <span class="custom-check"></span>
              {{ $categoria->nombre_categoria }}
              @if(isset($categoria->productos_count))
                ({{ $categoria->productos_count }})
              @endif
            </label>
          @endforeach
        </div>

        <!-- Filtro por Precio -->
        <div class="mt-3">
          <h2>Precio</h2>

          <input
            type="number"
            name="precio_min"
            placeholder="$ Mínimo"
            class="input-precio"
            id="precio-min"
            min="0"
            value="{{ request('precio_min') }}"
          >

          <input
            type="number"
            name="precio_max"
            placeholder="$ Máximo"
            class="input-precio"
            id="precio-max"
            min="0"
            value="{{ request('precio_max') }}"
          >
        </div>

        <button type="submit" class="btn-filtrar">
          Filtrar
        </button>

        @if(request()->hasAny(['categorias', 'edicion', 'precio_min', 'precio_max']))
          <a href="{{ url()->current() }}" class="btn btn-outline-light btn-sm w-100 mt-2">
            Limpiar filtros
          </a>
        @endif

      </form>
    </aside>

    <!-- Grilla de Productos (reemplaza a renderProductos() de JS) -->
    <div class="box-orden2">
      <div id="productos">
        @forelse ($productos as $producto)
          <div class="producto">
            <form class="formTotal" method="POST" action="{{ route('carrito.agregar') }}">
              @csrf
              <input type="hidden" name="id_producto" value="{{ $producto->id_producto }}">
              <input type="hidden" name="nombre_producto" value="{{ $producto->nombre_producto }}">
              <button class="botonsito btn-carrito" type="submit" aria-label="Agregar {{ $producto->nombre_producto }} al carrito">
                <i class="fa-solid fa-bag-shopping"></i>
              </button>
            </form>

            <a href="{{ route('frontend.detalle', $producto->id_producto) }}" class="producto-link">
              <div class="producto-imagen">
                <img
                  src="{{ asset($producto->imagenes->first()?->url ?? 'storage/imagenes/default.jpg') }}" 
                  alt="{{ $producto->nombre_producto }}"
                  class="img-fluid img-default"
                >
                <img
                  src="{{ asset($producto->imagenes->skip(1)->first()?->url ?? 'storage/imagenes/default.jpg') }}"
                  alt="{{ $producto->nombre_producto }} vista alternativa"
                  class="img-fluid img-hover"
                >
              </div>

              <div class="producto-info">
                <h3>{{ $producto->nombre_producto }}</h3>
                <p>{{ Str::limit($producto->descripcion_texto, 95) }}</p>
                <p>${{ number_format($producto->precio, 0, ',', '.') }}</p>
                <p>{{ $producto->categoria?->nombre_categoria ?? 'Sin categoría' }}</p>
              </div>
            </a>
          </div>
        @empty
          <div class="alert alert-warning text-center w-100 my-3">
            <i class="fas fa-exclamation-circle me-2"></i> No hay coincidencias
          </div>
        @endforelse
      </div>
    </div>
  </div>
</section>
@endsection