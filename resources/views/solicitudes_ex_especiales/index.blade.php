@extends('layouts.app')

@section('title', 'Solicitudes Especiales')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col">
            <h2>Solicitudes Especiales</h2>
        </div>
        <div class="col text-end">
            <a href="{{ route('solicitudes_ex_especiales.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nueva Solicitud
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <div class="card mb-3">
                    <div class="card-body">
                        <form action="{{ route('solicitudes_ex_especiales.index') }}" method="GET">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <input type="text"
                                           name="no_de_control"
                                           class="form-control"
                                           placeholder="No. de Control"
                                           value="{{ request('no_de_control') }}">
                                </div>
                                <div class="col-md-3">
                                    <input type="text"
                                           name="materia"
                                           class="form-control"
                                           placeholder="Materia"
                                           value="{{ request('materia') }}">
                                </div>
                                <div class="col-md-4">
                                    <input type="text"
                                           name="numero_autorizacion"
                                           class="form-control"
                                           placeholder="No. Autorización"
                                           value="{{ request('numero_autorizacion') }}">
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="bi bi-search"></i> Buscar
                                    </button>
                                </div>
                            </div>

                            @if(request()->hasAny(['no_de_control', 'materia', 'numero_autorizacion']))
                                <div class="mt-2">
                                    <a href="{{ route('solicitudes_ex_especiales.index') }}" class="btn btn-sm btn-secondary">
                                        <i class="bi bi-x"></i> Limpiar filtros
                                    </a>
                                </div>
                            @endif
                        </form>
                    </div>
                </div>

                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>No. Control</th>
                            <th>Materia</th>
                            <th>Periodo</th>
                            <th>Plan</th>
                            <th>Calificación</th>
                            <th>Tipo Evaluación</th>
                            <th>Fecha Especial</th>
                            <th>No. Autorización</th>
                            <th>Autodidacta</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($solicitudes as $solicitud)
                            <tr>
                                <td>{{ $solicitud->id }}</td>
                                <td>{{ $solicitud->no_de_control }}</td>
                                <td>{{ $solicitud->materia }}</td>
                                <td>{{ $solicitud->periodo }}</td>
                                <td>{{ $solicitud->plan_de_estudios }}</td>
                                <td>{{ $solicitud->calificacion_especial }}</td>
                                <td>{{ $solicitud->tipo_evaluacion }}</td>
                                <td>{{ $solicitud->fecha_especial }}</td>
                                <td>{{ $solicitud->numero_autorizacion }}</td>
                                <td>{{ $solicitud->autodidacta }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('solicitudes_ex_especiales.show', $solicitud->id) }}"
                                           class="btn btn-sm btn-info"
                                           title="Ver detalle">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('solicitudes_ex_especiales.edit', $solicitud->id) }}"
                                           class="btn btn-sm btn-warning"
                                           title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('solicitudes_ex_especiales.destroy', $solicitud->id) }}"
                                              method="POST"
                                              class="d-inline delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    title="Eliminar">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center">No hay registros</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-3">
                    {{ $solicitudes->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

