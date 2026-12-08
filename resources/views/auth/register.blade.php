   @extends('layout.template')

@section('title', 'Registro')

@section('content')
<section id="contactanos" class="registro container-fluid">
    <h2>Registrarse</h2>

    {{-- Manejo de errores globales de validación --}}
    @if ($errors->any())
        <div class="alert alert-danger" style="border-radius: 8px; margin-bottom: 20px;">
            <ul class="mb-0" style="padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="text-center mb-4 mt-4 watahel">
        <p class="p-link">
            ¿Ya tienes cuenta?
            <a href="{{ route('login') }}">¡Inicia sesión aquí!</a>
        </p>
    </div>

    <div class="div-style-1">
        <div id="form" class="d-flex flex-column align-items-center flex-sm-row">
            <form
                autocomplete="off"
                action="{{ route('register.create') }}"
                method="post"
                class="d-flex flex-column align-items-center flex-sm-row"
                style="width: 80vw"
            >
                @csrf



                <div class="pe-3 justify-content-center editForm">
                    
                    {{-- Sección: Datos Personales --}}
                    <div class="datosPersonales">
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
                                    placeholder="Apellido"
                                    value="{{ old('apellido') }}"
                                >
                            </div>
                        </div>
                    </div>

                    {{-- Sección: Contacto --}}
                    <div class="contacto">
                        <h3>Contacto</h3>
                        <div class="onecolumn">
                            <div class="secondscolumn">
                                <label for="telefono">Nro. de teléfono</label>
                                <input
                                    class="mb-3"
                                    required
                                    type="text"
                                    name="telefono"
                                    id="telefono"
                                    pattern="^[0-9]{10}$"
                                    placeholder="{área}{número}, Ej: 1102345678"
                                    value="{{ old('telefono') }}"
                                >
                                <small id="errorTelefono" style="color: red; display: none;">
                                    Solo se permiten números.
                                </small>
                            </div>
                            <div>
                                <label for="email">E-mail</label>
                                <input
                                    class="mb-3 imheree"
                                    required
                                    type="email"
                                    name="email"
                                    id="email"
                                    placeholder="johndoe@email.com"
                                    value="{{ old('email') }}"
                                >
                            </div>
                        </div>
                    </div>

                    {{-- Sección: Dirección --}}
                    <div class="direccion">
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
                                    placeholder="Numero de calle"
                                    value="{{ old('numero') }}"
                                >
                            </div>
                        </div>
                    </div>

                    {{-- Sección: Datos de Usuario --}}
                    <div class="datosUsuario">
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
                                    placeholder="User123"
                                    value="{{ old('nombre_usuario') }}"
                                >
                                <small id="errorUsuario" style="color: red; display: none;">
                                    El nombre de usuario debe tener entre 3 y 30 caracteres. Al menos una letra mayúscula (A-Z) - Solo puede contener letras, números y guiones bajos (_). No se permiten espacios ni símbolos especiales.
                                </small>
                            </div>
                            <div>
                                <label for="contrasena">Contraseña</label>
                                <input
                                    class="mb-3 contrasena"
                                    required
                                    type="password"
                                    name="contrasena"
                                     minlength="8"
                                    id="contrasena"
                                    placeholder="Porfavor, anote bien tu contraseña"
                                >
                                <small id="errorPassword" style="color: red; display: none;">
                                    Al menos una letra mayúscula, un número, mínimo 8 caracteres, solo letras y números.
                                </small>
                            </div>
                                                        <div>
                                <label for="contrasena_confirm">Confirmar Contraseña</label>
                                <input
                                    class="mb-3 contrasena"
                                    required
                                    minlength="8"
                                    type="password"
                                    name="contrasena_confirm"
                                    id="contrasena_confirm"
                                    placeholder="Porfavor, anote bien tu contraseña"
                                >
                                <small id="errorPasswordConfirm" style="color: red; display: none;">
                                    Las contraseñas no coinciden.
                                </small>
                            </div>
                        </div>
                    </div>

                    {{-- Botón Enviar --}}
                    <div class="enviar celu">
                        <button class="mt-2" type="submit">Registrarse</button>
                    </div>

                </div>
            </form>
        </div>
    </div>
</section>
@endsection