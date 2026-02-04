@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Detalles del Técnico</h1>
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">{{ $tecnico->nombres }} {{ $tecnico->apellido_paterno }} {{ $tecnico->apellido_materno }}</h4>
        </div>
        <div class="card-body">
            <p><strong>Tipo Documento:</strong> {{ $tecnico->tipo_documento }}</p>
            <p><strong>Número Documento:</strong> {{ $tecnico->numero_documento }}</p>
            <p><strong>Nombres:</strong> {{ $tecnico->nombres }}</p>
            <p><strong>Apellido Paterno:</strong> {{ $tecnico->apellido_paterno }}</p>
            <p><strong>Apellido Materno:</strong> {{ $tecnico->apellido_materno }}</p>
            <p><strong>Provincia:</strong> {{ $tecnico->provincia }}</p>
            <p><strong>Teléfono:</strong> {{ $tecnico->telefono }}</p>
            <p><strong>Teléfono Familiar:</strong> {{ $tecnico->telefono_familiar }}</p>
            <p><strong>Email:</strong> {{ $tecnico->email }}</p>
            <p><strong>Dirección:</strong> {{ $tecnico->direccion }}</p>
            <p><strong>Fecha de Creación:</strong> {{ $tecnico->created_at->timezone(config('app.timezone'))->format('d/m/Y H:i:s') }}</p>
        </div>
        <div class="card-footer text-right">
            <a href="{{ route('tecnicos.index') }}" class="btn btn-secondary">Volver</a>
            <a href="{{ route('tecnicos.edit', $tecnico->id_tecnico) }}" class="btn btn-warning">Editar</a>
        </div>
    </div>
</div>
@endsection
