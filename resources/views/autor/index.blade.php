@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">Autores</h1>
    <a href="{{ route('autor.create') }}" class="btn btn-primary">Nuevo autor</a>
</div>

@if($autores->isEmpty())
    <div class="alert alert-info">Todavía no hay autores registrados.</div>
@else
    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>Apellidos</th>
                <th>Nombre</th>
                <th>Nacionalidad</th>
                <th>Fecha de nacimiento</th>
            </tr>
        </thead>
        <tbody>
            @foreach($autores as $autor)
                <tr>
                    <td>{{ $autor->apellidos }}</td>
                    <td>{{ $autor->nombre }}</td>
                    <td>{{ $autor->nacionalidad ?? '—' }}</td>
                    <td>{{ $autor->fecha_nacimiento?->format('d/m/Y') ?? '—' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
@endsection