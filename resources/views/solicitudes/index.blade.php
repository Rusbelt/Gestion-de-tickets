@extends('layouts.app')

@section('content')
<style>
    .solicitado {
        background-color: rgba(255, 255, 0, 0.5); /* Amarillo transparente */
    }

    .en-proceso {
        background-color: rgba(0, 255, 0, 0.5); /* Verde transparente */
    }

    .finalizado {
        background-color: rgba(0, 255, 255, 0.5); /* Celeste transparente */
    }

    .cerrado {
        background-color: rgba(255, 165, 0, 0.5); /* Naranja transparente */
    }

    .estado-wrapper {
        display: flex;
        flex-direction: column;
        padding: 5px;
        border-radius: 5px;
    }

    .estado-text {
        margin-bottom: 5px;
        padding: 10px;
        border-radius: 5px;
    }
</style>

<div class="container mt-5">
    <div class="row mb-4">
        <div class="col">
            <h1 class="display-4">Solicitudes</h1>
        </div>
        <div class="col text-right">
            <a href="{{ route('solicitudes.create') }}" class="btn btn-primary">Crear Nueva Solicitud</a>
        </div>
    </div>

    <!-- Formulario de búsqueda -->
    <form method="GET" action="{{ route('solicitudes.index') }}" class="mb-4">
        <div class="form-row">
            <div class="form-group col-md-4">
                <input type="text" name="numero_ticket" class="form-control" placeholder="Buscar por Número de Ticket" value="{{ request('numero_ticket') }}">
            </div>
            <div class="form-group col-md-4">
                <input type="date" name="fecha_creacion" class="form-control" placeholder="Buscar por Fecha de Creación" value="{{ request('fecha_creacion') }}">
            </div>
            <div class="form-group col-md-4">
                <button type="submit" class="btn btn-primary">Buscar</button>
            </div>
        </div>
    </form>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <table class="table table-bordered table-hover">
        <thead class="thead-dark">
            <tr>
                <th>N°</th>
                <th>Tienda</th>
                <th>Prioridad</th>
                <th>Tipo Traslado</th>
                <th>Tipo Labor</th>
                <th>Número Ticket</th>
                <th>Estado</th>
                <th>Imagen</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($solicitudes as $index => $solicitud)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $solicitud->tienda->marca ?? 'N/A' }}</td>
                    <td>{{ $solicitud->prioridad->descripcion ?? 'N/A' }}</td>
                    <td>{{ $solicitud->tipoTraslado->descripcion ?? 'N/A' }}</td>
                    <td>{{ $solicitud->tipoLabores->descripcion ?? 'N/A' }}</td>
                    <td>{{ $solicitud->numero_ticket }}</td>
                    <td>
                        <div class="estado-wrapper {{ strtolower(str_replace(' ', '-', $solicitud->estado)) }}">
                            <span class="estado-text">{{ $solicitud->estado }}</span>
                            @if(Auth::user()->role == 'administrador')
                                <form action="{{ route('solicitudes.update', $solicitud->id_solicitud) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <select name="estado" class="form-control mt-2" onchange="this.form.submit()">
                                        <option value="SOLICITADO" {{ $solicitud->estado == 'SOLICITADO' ? 'selected' : '' }}>SOLICITADO</option>
                                        <option value="EN PROCESO" {{ $solicitud->estado == 'EN PROCESO' ? 'selected' : '' }}>EN PROCESO</option>
                                        <option value="FINALIZADO" {{ $solicitud->estado == 'FINALIZADO' ? 'selected' : '' }}>FINALIZADO</option>
                                        <option value="CERRADO" {{ $solicitud->estado == 'CERRADO' ? 'selected' : '' }}>CERRADO</option>
                                    </select>
                                </form>
                            @endif
                        </div>
                    </td>
                    <td>
                        @if($solicitud->imagen_solicitud_path)
                            <img src="{{ asset('storage/' . $solicitud->imagen_solicitud_path) }}" alt="Imagen de la solicitud" width="100">
                        @else
                            N/A
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('solicitudes.show', $solicitud->id_solicitud) }}" class="btn btn-info btn-sm">Ver</a>
                        @if(Auth::user()->role == 'administrador')
                        <form action="{{ route('solicitudes.destroy', $solicitud->id_solicitud) }}" method="POST" style="display:inline-block;">
                            @csrf  
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                        </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
