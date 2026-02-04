@extends('layouts.app')

@section('title', 'Editar Prioridad')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header bg-primary text-white">Editar Prioridad</div>
        <div class="card-body">
            <form action="{{ route('prioridades.update', $prioridad->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label for="descripcion">Descripción</label>
                        <input type="text" name="descripcion" class="form-control" id="descripcion" value="{{ $prioridad->descripcion }}" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-success">Actualizar</button>
                <a href="{{ route('prioridades.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
@endsection
