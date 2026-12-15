@extends('layouts.app')

@section('content')
<div class="text-center">
    <h1 class="display-5 fw-bold mb-3">Minibiblioteca</h1>
    <p class="lead mb-4">Catálogo de autores y libros de la biblioteca del barrio.</p>

    @auth
        @if(auth()->user()->role == 'admin')
            <a href="{{ route('admin.index') }}" class="btn btn-primary btn-lg">Ir al panel</a>
        @endif
    @else
        <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Iniciar sesión</a>
    @endauth
</div>
@endsection