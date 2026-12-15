@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center">
            <h1 class="display-5 fw-bold mb-3">Minibiblioteca</h1>
            <p class="lead mb-4">Catálogo de autores y libros de la biblioteca del barrio.</p>

            @auth
                <a href="{{ route('home') }}" class="btn btn-primary btn-lg">Ir al panel</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary btn-lg me-2">Iniciar sesión</a>
            @endauth
        </div>
    </div>
</div>
@endsection