@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1 class="display-4">Solicitudes</h1>
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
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
                    <td>{{ $solicitud->estado }}</td>
                    <td>
                        @if($solicitud->imagen_solicitud_path)
                            <img src="{{ asset('storage/' . $solicitud->imagen_solicitud_path) }}" alt="Imagen de la solicitud" width="100">
                        @else
                            N/A
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.solicitudes.show', $solicitud->id_solicitud) }}" class="btn btn-info btn-sm">Ver</a>
                        <form action="{{ route('admin.solicitudes.destroy', $solicitud->id_solicitud) }}" method="POST" style="display:inline-block;">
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
@endsection
