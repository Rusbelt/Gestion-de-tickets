@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1 class="display-4 mb-4">Órdenes de Trabajo</h1>
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4>Lista de Órdenes de Trabajo</h4>
        </div>
        <div class="card-body">
            <a href="{{ route('orden_trabajo.create') }}" class="btn btn-primary mb-3">Crear Nueva Orden de Trabajo</a>
            <table class="table table-bordered table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>ID</th>
                        <th>Solicitud</th>
                        <th>Tienda</th>
                        <th>Prioridad</th>
                        <th>Tipo Traslado</th>
                        <th>Técnico Asignado </th>
                        <th>Número Ticket</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ordenesTrabajo as $orden)
                        <tr>
                            <td>{{ $orden->id_orden_trabajo }}</td>
                            <td>{{ $orden->solicitud->numero_ticket ?? 'N/A' }}</td>
                            <td>{{ $orden->tienda->marca ?? 'N/A' }}</td>
                            <td>{{ $orden->prioridad->descripcion ?? 'N/A' }}</td>
                            <td>{{ $orden->tipoTraslado->descripcion ?? 'N/A' }}</td>
                            <td>{{ $orden->tecnico ? $orden->tecnico->nombres . ' ' . $orden->tecnico->apellido_paterno . ' ' . $orden->tecnico->apellido_materno : 'N/A' }}</td>
                            <td>{{ $orden->numero_ticket }}</td>
                            <td>{{ $orden->estado }}</td>
                            <td>
                                <a href="{{ route('orden_trabajo.show', $orden->id_orden_trabajo) }}" class="btn btn-info btn-sm">Ver</a>
                                <a href="{{ route('orden_trabajo.edit', $orden->id_orden_trabajo) }}" class="btn btn-warning btn-sm">Editar</a>
                                <form action="{{ route('orden_trabajo.destroy', $orden->id_orden_trabajo) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
