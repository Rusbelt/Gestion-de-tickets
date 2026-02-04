@extends('layouts.app')

@section('title', 'Tipos de Traslado')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Tipos de Traslado</h1>
        <a href="{{ route('tipo-traslados.create') }}" class="btn btn-primary">Crear Nuevo Traslado</a>
    </div>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($traslados as $traslado)
                <tr>
                    <td>{{ $traslado->id }}</td>
                    <td>{{ $traslado->descripcion }}</td>
                    <td>
                        <a href="{{ route('tipo-traslados.edit', $traslado->id) }}" class="btn btn-warning">Editar</a>
                        <form action="{{ route('tipo-traslados.destroy', $traslado->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
