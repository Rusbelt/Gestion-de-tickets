@extends('layouts.app')

@section('title', 'Detalles del Tipo de Labor')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center">
        <h1>Detalles del Tipo de Labor</h1>
    </div>
    <table class="table mt-3">
        <tr>
            <th>ID:</th>
            <td>{{ $tipolabore->id }}</td>
        </tr>
        <tr>
            <th>Descripción:</th>
            <td>{{ $tipolabore->descripcion }}</td>
        </tr>
    </table>
    <a href="{{ route('tipolabores.index') }}" class="btn btn-primary">Volver</a>
</div>
@endsection
