@extends('layouts.app')

@section('title', 'Prioridades')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">

        <h1>Prioridades</h1>

        <a href="{{ route('prioridades.create') }}" class="btn btn-primary">Crear Nueva Prioridad</a>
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
            @foreach ($prioridades as $prioridad)
            <tr>
                <td>{{ $prioridad->id }}</td>
                <td>{{ $prioridad->descripcion }}</td>
                <td>
                    <a href="{{ route('prioridades.edit', $prioridad->id) }}" class="btn btn-warning">Editar</a>
                    <form action="{{ route('prioridades.destroy', $prioridad->id) }}" method="POST" class="d-inline">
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