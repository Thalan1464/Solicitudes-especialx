@extends('layouts.app')

@section('title', 'Editar Solicitud Especial')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col">
            <h2>Editar Solicitud Especial</h2>
        </div>
        <div class="col text-end">
            <a href="{{ route('solicitudes_ex_especiales.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left-circle"></i> Volver
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li><i class="bi bi-exclamation-circle"></i> {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('solicitudes_ex_especiales.update', $solicitud->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">

                    <div class="col-md-3">
                        <label for="no_de_control" class="form-label">No. de Control</label>
                        <input type="text" name="no_de_control" id="no_de_control" 
                               class="form-control" value="{{ old('no_de_control', $solicitud->no_de_control) }}" required>
                    </div>

                    <div class="col-md-3">
                        <label for="materia" class="form-label">Materia</label>
                        <input type="text" name="materia" id="materia" 
                               class="form-control" value="{{ old('materia', $solicitud->materia) }}" required>
                    </div>

                    <div class="col-md-2">
                        <label for="periodo" class="form-label">Periodo</label>
                        <input type="text" name="periodo" id="periodo" 
                               class="form-control" value="{{ old('periodo', $solicitud->periodo) }}" required>
                    </div>

                    <div class="col-md-2">
                        <label for="plan_de_estudios" class="form-label">Plan de Estudios</label>
                        <input type="text" name="plan_de_estudios" id="plan_de_estudios" 
                               class="form-control" value="{{ old('plan_de_estudios', $solicitud->plan_de_estudios) }}" required>
                    </div>

                    <div class="col-md-2">
                        <label for="calificacion_especial" class="form-label">Calificación Especial</label>
                        <input type="text" name="calificacion_especial" id="calificacion_especial" 
                               class="form-control" value="{{ old('calificacion_especial', $solicitud->calificacion_especial) }}" required>
                    </div>

                    <div class="col-md-2">
                        <label for="tipo_evaluacion" class="form-label">Tipo Evaluación</label>
                        <input type="text" name="tipo_evaluacion" id="tipo_evaluacion" 
                               class="form-control" value="{{ old('tipo_evaluacion', $solicitud->tipo_evaluacion) }}" required>
                    </div>

                    <div class="col-md-3">
                        <label for="fecha_especial" class="form-label">Fecha Especial</label>
                        <input type="datetime-local" name="fecha_especial" id="fecha_especial" 
                               class="form-control" value="{{ old('fecha_especial', date('Y-m-d\TH:i', strtotime($solicitud->fecha_especial))) }}" required>
                    </div>

                    <div class="col-md-3">
                        <label for="numero_autorizacion" class="form-label">No. Autorización</label>
                        <input type="text" name="numero_autorizacion" id="numero_autorizacion" 
                               class="form-control" value="{{ old('numero_autorizacion', $solicitud->numero_autorizacion) }}" required>
                    </div>

                    <div class="col-md-2">
                        <label for="autodidacta" class="form-label">Autodidacta</label>
                        <select name="autodidacta" id="autodidacta" class="form-select" required>
                            <option value="">Seleccionar</option>
                            <option value="S" {{ old('autodidacta', $solicitud->autodidacta) == 'S' ? 'selected' : '' }}>Sí</option>
                            <option value="N" {{ old('autodidacta', $solicitud->autodidacta) == 'N' ? 'selected' : '' }}>No</option>
                        </select>
                    </div>

                </div>

                <div class="mt-4 text-end">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save"></i> Actualizar Solicitud
                    </button>
                    <a href="{{ route('solicitudes_ex_especiales.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Cancelar
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
