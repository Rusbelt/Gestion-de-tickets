@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1 class="display-4 mb-4">Detalle de la Orden de Trabajo</h1>
    <div class="card">
        <div class="card-header">
            Orden de Trabajo #{{ $ordenTrabajo->id }}
        </div>
        <div class="card-body">
            <h5 class="card-title">Tienda: {{ $ordenTrabajo->tienda ? $ordenTrabajo->tienda->marca : 'N/A' }}</h5>

            <p class="card-text"><strong>Tecnico asignado:</strong> {{ $ordenTrabajo->tecnico ? $ordenTrabajo->tecnico->nombres . ' ' . $ordenTrabajo->tecnico->apellido_paterno . ' ' . $ordenTrabajo->tecnico->apellido_materno : 'N/A' }}</p>
            <p class="card-text"><strong>Prioridad:</strong> {{ $ordenTrabajo->prioridad ? $ordenTrabajo->prioridad->descripcion : 'N/A' }}</p>
            <p class="card-text"><strong>Tipo de Traslado:</strong> {{ $ordenTrabajo->tipoTraslado ? $ordenTrabajo->tipoTraslado->descripcion : 'N/A' }}</p>
            <p class="card-text"><strong>Tipo de Labor:</strong> {{ $ordenTrabajo->tipolabor ? $ordenTrabajo->tipolabor->descripcion : 'N/A' }}</p>
            <p class="card-text"><strong>Número de Ticket:</strong> {{ $ordenTrabajo->numero_ticket }}</p>
            <p class="card-text"><strong>Estado:</strong> {{ $ordenTrabajo->estado }}</p>
            <p class="card-text"><strong>Fecha de Creación:</strong> {{ $ordenTrabajo->created_at ? $ordenTrabajo->created_at->format('d-m-Y') : 'N/A' }}</p>
            <div class="mb-3">
                <strong>Imagen:</strong><br>
                @if($ordenTrabajo->imagen_solicitud_path)
                    <img src="{{ asset('storage/' . $ordenTrabajo->imagen_solicitud_path) }}" alt="Imagen de la solicitud" width="300">
                    @if(Auth::user()->role == 'administrador')
                        <a href="{{ asset('storage/' . $ordenTrabajo->imagen_solicitud_path) }}" download class="btn btn-primary mt-2">Descargar Imagen</a>
                    @endif
                @else
                    N/A
                @endif
            </div>
            <a href="{{ route('orden_trabajo.index') }}" class="btn btn-secondary">Volver a la lista</a>
        </div>
    </div>
</div>
@endsection
