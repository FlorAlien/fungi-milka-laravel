@extends('layout.template')

@section('title', 'Contacto')

@section('content')
<div class="proyectos-contacto">
  <div class="project-container">
    <div class="project project--3 full">
      <div class="preview-container">
        {{-- Reemplazá estas 3 rutas por fotos reales de tus productos o banners en storage/imagenes/ --}}
        <picture tabindex="0">
          <img
            src="{{ asset('storage/imagenes/background/contact-back-2.jpg') }}"
            alt="Extracto funcional Fungi Milka"
            loading="lazy"
          >
        </picture>

        <picture tabindex="0">
          <img
            src="{{ asset('storage/imagenes/background/contact-back.jpg') }}"
            alt="Presentación de hongos adaptógenos Fungi Milka"
            loading="lazy"
            style="object-position: 15% center"
          >
        </picture>

        <div class="glam-hero-content text-center text-white text-center-contact">
          <h2>Fungi Milka · Hongos Adaptógenos</h2>
          <p>
            Acompañamos tu rutina con extractos y fórmulas de hongos funcionales
            elaborados con foco en la pureza, la transparencia y tu bienestar diario.
          </p>
        </div>

        <picture tabindex="0">
          <img
            src="{{ asset('storage/imagenes/background/contact-back-3.jpg') }}"
            alt="Fórmula natural Fungi Milka"
            loading="lazy"
          >
        </picture>
      </div>

      <div class="content-container">
        <hgroup>
          <h2>¡Contactate con nosotros!</h2>
          <p>
            ¿Tenés dudas sobre nuestros extractos, packs mixtos, formas de consumo
            o el estado de tu pedido? Escribinos y nuestro equipo te asesorará a la
            brevedad para encontrar la opción ideal para vos.
          </p>
        </hgroup>

        <ul class="tag-container">
          <li class="tag design">hongos adaptógenos</li>
          <li class="tag design">mente y enfoque</li>
          <li class="tag design">extractos puros</li>
          <li class="tag dev">packs mixtos</li>
          <li class="tag dev">asesoramiento</li>
          <li class="tag dev">envíos a todo el país</li>
          <li class="tag dev">atención personalizada</li>
        </ul>
      </div>
    </div>
  </div>
</div>

<section id="contactanos">
  <div class="boxcontact">
    <div class="formcontact">
      <h2>¡Contactanos!</h2>

      @if ($errors->any())
        <div class="alert alert-danger mx-auto mb-3" style="max-width: 720px;">
          <ul class="mb-0">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <div id="form" class="d-flex flex-column align-items-center justify-center ">
        <form
          action="{{ route('frontend.contacto.enviar') }}"
          method="POST"
          class="d-flex flex-column align-items-center flex-sm-row"
        >
          @csrf
          <div class="form-div">
            <div class="pe-3 justify-content-center">
              <div>
                <div>
                  <label for="nombre">Nombre</label>
                  <input
                    class="mb-3"
                    required
                    type="text"
                    name="nombre"
                    id="nombre"
                    value="{{ old('nombre') }}"
                    placeholder="Nombre"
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
                    value="{{ old('apellido') }}"
                    placeholder="Apellido"
                  >
                </div>
              </div>

              <div>
                <label for="telefono">Nro. de teléfono</label>
                <input
                  class="mb-3"
                  required
                  type="tel"
                  name="telefono"
                  id="telefono"
                  value="{{ old('telefono') }}"
                  placeholder="11 2345-6789"
                >
                <small id="errorTelefono" style="color: red; display: none">
                  Solo se permiten números.
                </small>

                <label for="email">E-mail</label>
                <input
                  class="mb-3"
                  required
                  type="email"
                  name="email"
                  id="email"
                  value="{{ old('email') }}"
                  placeholder="tuemail@ejemplo.com"
                >
              </div>
            </div>

            <div class="ps-3 texarea">
              <label for="comentario" class="d-block mb-2">
                Envianos un comentario y te responderemos a la brevedad
              </label>
              <textarea
                name="comentario"
                id="comentario"
                rows="4"
                cols="50"
                required
                placeholder="Contanos en qué podemos ayudarte..."
              >{{ old('comentario') }}</textarea>
            </div>
          </div>

          <button class="mt-2" type="submit">
            Enviar
          </button>
        </form>
      </div>
    </div>
  </div>
</section>
@endsection