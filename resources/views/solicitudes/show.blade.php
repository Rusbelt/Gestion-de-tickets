@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <th class="display-4 mb-4"></th>
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4>Detalle de Solicitud #{{ $solicitud->tienda ? $solicitud->tienda->marca : 'N/A' }}</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <th>Tienda:</th>
                            <td>{{ $solicitud->tienda ? $solicitud->tienda->marca : 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Prioridad:</th>
                            <td>{{ $solicitud->prioridad ? $solicitud->prioridad->descripcion : 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Tipo de Traslado:</th>
                            <td>{{ $solicitud->tipoTraslado ? $solicitud->tipoTraslado->descripcion : 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Tipo de Labor:</th>
                            <td>{{ $solicitud->tipoLabores ? $solicitud->tipoLabores->descripcion : 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Número de Ticket:</th>
                            <td>{{ $solicitud->numero_ticket }}</td>
                        </tr>
                        <tr>
                            <th>Estado:</th>
                            <td>{{ $solicitud->estado }}</td>
                        </tr>
                        <tr>
                            <th>Fecha de Creación:</th>
                            <td>{{ $solicitud->created_at ? $solicitud->created_at->format('d-m-Y') : 'N/A' }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6 text-center">
                    <div class="mb-3">
                        <strong>Imagen:</strong><br>
                        @if($solicitud->imagen_solicitud_path)
                            <img src="{{ asset('storage/' . $solicitud->imagen_solicitud_path) }}" alt="Imagen de la solicitud" class="img-fluid rounded mb-3" style="max-width: 100%;">
                            @if(Auth::user()->role == 'administrador')
                                <a href="{{ asset('storage/' . $solicitud->imagen_solicitud_path) }}" class="btn btn-primary btn-block" download>Descargar Imagen</a>
                            @endif
                        @else
                            <p class="text-muted">N/A</p>
                        @endif
                    </div>
                </div>
            </div>
            <div class="text-right">
                <a href="{{ route('solicitudes.index') }}" class="btn btn-secondary">Volver a la lista</a>
            </div>
        </div>
    </div>
</div>
@endsection
