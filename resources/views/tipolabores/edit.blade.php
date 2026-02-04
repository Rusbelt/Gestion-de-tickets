@extends('layouts.app')

@section('title', 'Editar Tipo de Labor')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center">
        <h1>Editar Tipo de Labor</h1>
    </div>
    <form action="{{ route('tipolabores.update', $tipolabore->id) }}" method="POST" class="mt-3">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="descripcion">Descripción</label>
            <input type="text" name="descripcion" class="form-control" value="{{ $tipolabore->descripcion }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Actualizar</button>
    </form>
</div>
@endsection
