@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-white py-3">
                    <h2 class="h4 fw-bold mb-0">✏️ Editar Voluntariado</h2>
                    <p class="text-muted mb-0 mt-1">Actualiza la información del voluntariado - Ce Yolo Kalli</p>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <h5 class="fw-bold mb-4">Información del Voluntariado</h5>

                    <form action="{{ route('voluntariado.update', $voluntariado->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- Nombre Completo --}}
                        <div class="mb-4">
                            <label class="fw-semibold mb-2">Nombre Completo</label>
                            <div class="border rounded p-3 bg-light">
                                {{ old('nombre', $voluntariado->nombre) }}
                            </div>
                            <input type="hidden" name="nombre" value="{{ old('nombre', $voluntariado->nombre) }}">
                        </div>

                        {{-- Correo Electrónico --}}
                        <div class="mb-4">
                            <label class="fw-semibold mb-2">Correo Electrónico</label>
                            <div class="border rounded p-3 bg-light">
                                {{ old('gmail', $voluntariado->gmail) }}
                            </div>
                            <input type="hidden" name="gmail" value="{{ old('gmail', $voluntariado->gmail) }}">
                        </div>

                        {{-- Teléfono --}}
                        <div class="mb-4">
                            <label class="fw-semibold mb-2">Teléfono</label>
                            <div class="border rounded p-3 bg-light">
                                {{ old('telefono', $voluntariado->telefono) }}
                            </div>
                            <input type="hidden" name="telefono" value="{{ old('telefono', $voluntariado->telefono) }}">
                        </div>

                        {{-- Tipo de Voluntariado (SELECT) --}}
                        <div class="mb-4">
                            <label class="fw-semibold mb-2">Tipo de Voluntariado</label>
                            <select name="tipo_voluntariado" 
                                    class="form-select form-select-lg bg-light"
                                    style="border: 1px solid #dee2e6;">
                                <option value="">Selecciona una opción</option>
                                <option value="Educativo" {{ old('tipo_voluntariado', $voluntariado->tipo_voluntariado) == 'Educativo' ? 'selected' : '' }}>Educativo</option>
                                <option value="Ambiental" {{ old('tipo_voluntariado', $voluntariado->tipo_voluntariado) == 'Ambiental' ? 'selected' : '' }}>Ambiental</option>
                                <option value="Social" {{ old('tipo_voluntariado', $voluntariado->tipo_voluntariado) == 'Social' ? 'selected' : '' }}>Social</option>
                                <option value="Salud" {{ old('tipo_voluntariado', $voluntariado->tipo_voluntariado) == 'Salud' ? 'selected' : '' }}>Salud</option>
                                <option value="Cultural" {{ old('tipo_voluntariado', $voluntariado->tipo_voluntariado) == 'Cultural' ? 'selected' : '' }}>Cultural</option>
                                
                            </select>
                        </div>

                        {{-- Mensaje --}}
                        <div class="mb-4">
                            <label class="fw-semibold mb-2">Mensaje</label>
                            <div class="border rounded p-3 bg-light">
                                {{ old('mensaje', $voluntariado->mensaje) }}
                            </div>
                            <input type="hidden" name="mensaje" value="{{ old('mensaje', $voluntariado->mensaje) }}">
                        </div>

                        {{-- Botones --}}
                        <div class="d-flex gap-2 mt-4">
                            <a href="{{ route('voluntariado.index') }}" class="btn btn-outline-secondary px-4">← Volver a Voluntariados</a>
                            <button type="submit" class="btn btn-primary px-4">Guardar Cambios</button>
                        </div>
                    </form>
                </div>

                <div class="card-footer bg-white text-muted py-3 border-top">
                    <small>Ce Yolo Kalli - Sistema de Administración de Voluntariados</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection