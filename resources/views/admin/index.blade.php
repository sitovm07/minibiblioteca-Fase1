@extends('layouts.app')

@section('content')
<h1 class="mb-4">Panel de administración</h1>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card text-center h-100">
            <div class="card-body">
                <h2 class="card-title display-4 fw-bold">{{ $totalAutores }}</h2>
                <p class="card-text">Autores</p>
                <a href="{{ route('autor.index') }}" class="btn btn-outline-primary">Ver autores</a>
                <a href="{{ route('autor.create') }}" class="btn btn-primary">Nuevo autor</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card text-center h-100">
            <div class="card-body">
                <h2 class="card-title display-4 fw-bold">{{ $totalLibros }}</h2>
                <p class="card-text">Libros</p>
                <a href="{{ route('libro.index') }}" class="btn btn-outline-primary">Ver libros</a>
                <a href="{{ route('libro.create') }}" class="btn btn-primary">Nuevo libro</a>
            </div>
        </div>
    </div>
</div>
@endsection