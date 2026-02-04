@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Detalles de la Tienda</h1>
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">{{ $tienda->marca }}</h4>
        </div>
        <div class="card-body">
            <p><strong>Código:</strong> {{ $tienda->codigo }}</p>
            <p><strong>Descripción:</strong> {{ $tienda->descripcion }}</p>
            <p><strong>Dirección:</strong> {{ $tienda->direccion }}</p>
            <p><strong>Provincia:</strong> {{ $tienda->provincia }}</p>
            <p><strong>Distrito:</strong> {{ $tienda->distrito }}</p>
            <p><strong>Fecha de Creación:</strong> {{ $tienda->created_at->timezone(config('app.timezone'))->format('d/m/Y H:i:s') }}</p>
        </div>
        <div class="card-footer text-right">
            <a href="{{ route('tiendas.index') }}" class="btn btn-secondary">Volver</a>
            <a href="{{ route('tiendas.edit', $tienda->id) }}" class="btn btn-warning">Editar</a>
        </div>
    </div>
</div>
@endsection
