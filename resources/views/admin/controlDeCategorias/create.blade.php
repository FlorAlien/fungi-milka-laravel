@extends('layoutAdmin.appAdmin')

@section('title', 'Crear Categoría')

@section('content')
<div class="container my-5 text-white d-flex w-100 flex-column align-items-stretch">
    <div class="row justify-content-center w-100">
        <div class="col-lg-8">
            <div class="card bg-secondary bg-opacity-25 border border-secondary text-white p-4 rounded-4 w-100">
                <div class="d-flex justify-content-between align-items-center mb-4 w-100">
                    <h2 class="fw-bold mb-0">Crear Nueva Categoría</h2>
                    <a href="{{ route('categorias.index') }}" class="btn btn-outline-light btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Volver
                    </a>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger mb-3">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('categorias.store') }}" method="POST" class="w-100">
                    @csrf

                    <div class="mb-3">
                        <label for="nombre_categoria" class="form-label">Nombre de la Categoría</label>
                        <input
                            type="text"
                            class="form-control input-precio-custom @error('nombre_categoria') is-invalid @enderror"
                            id="nombre_categoria"
                            name="nombre_categoria"
                            placeholder="Ej: Extractos"
                            value="{{ old('nombre_categoria') }}"
                            maxlength="100"
                            required
                        >
                        @error('nombre_categoria')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <p class="form-label mb-2">Estado</p>
                        <div class="form-check form-check-inline">
                            <input
                                class="form-check-input"
                                type="radio"
                                name="id_estado_categoria"
                                id="activo"
                                value="1"
                                {{ old('id_estado_categoria', '2') == '1' ? 'checked' : '' }}
                            >
                            <label class="form-check-label" for="activo">Activa</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input
                                class="form-check-input"
                                type="radio"
                                name="id_estado_categoria"
                                id="inactivo"
                                value="2"
                                {{ old('id_estado_categoria', '2') == '2' ? 'checked' : '' }}
                            >
                            <label class="form-check-label" for="inactivo">Pausada</label>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary py-2 fw-bold text-white">
                            <i class="fas fa-save me-1"></i> Guardar Categoría
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection