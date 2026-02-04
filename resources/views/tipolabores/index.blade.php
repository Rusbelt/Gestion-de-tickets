@extends('layouts.app')

@section('title', 'Tipos de Labor')

@section('content')

<div class="container mt-4">
<div class="d-flex justify-content-between align-items-center mb-3">

        <h1>Tipos de Labor</h1>
        
        <a href="{{ route('tipolabores.create') }}" class="btn btn-primary">Crear Nuevo Tipo de Labor</a>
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
            @foreach ($tipolabores as $tipolabore)
                <tr>
                    <td>{{ $tipolabore->id }}</td>
                    <td>{{ $tipolabore->descripcion }}</td>
                    <td>
                        
                        <a href="{{ route('tipolabores.edit', $tipolabore->id) }}" class="btn btn-warning">Editar</a>
                        
                        <form action="{{ route('tipolabores.destroy', $tipolabore->id) }}" method="POST" style="display:inline-block;">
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

