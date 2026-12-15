@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">Nuevo libro</div>
    <div class="card-body">
        @if($autores->isEmpty())
            <div class="alert alert-warning mb-0">
                No hay autores registrados. Para dar de alta un libro, primero
                <a href="{{ route('autor.create') }}" class="alert-link">crea un autor</a>.
            </div>
        @else
            <form action="{{ route('libro.store') }}" method="post">
                @csrf

                <div class="row mb-3">
                    <label for="autor_id" class="col-md-4 col-form-label text-md-end">Autor</label>
                    <div class="col-md-6">
                        <select id="autor_id" name="autor_id" class="form-select @error('autor_id') is-invalid @enderror">
                            <option value="">-- Elige un autor --</option>
                            @foreach($autores as $autor)
                                <option value="{{ $autor->id }}" @selected(old('autor_id') == $autor->id)>
                                    {{ $autor->apellidos }}, {{ $autor->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('autor_id')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="titulo" class="col-md-4 col-form-label text-md-end">Título</label>
                    <div class="col-md-6">
                        <input id="titulo" type="text" class="form-control @error('titulo') is-invalid @enderror" name="titulo" value="{{ old('titulo') }}" maxlength="200">
                        @error('titulo')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="isbn" class="col-md-4 col-form-label text-md-end">ISBN</label>
                    <div class="col-md-6">
                        <input id="isbn" type="text" class="form-control @error('isbn') is-invalid @enderror" name="isbn" value="{{ old('isbn') }}" maxlength="13" placeholder="10 o 13 dígitos, sin guiones">
                        @error('isbn')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="anio_publicacion" class="col-md-4 col-form-label text-md-end">Año de publicación</label>
                    <div class="col-md-6">
                        <input id="anio_publicacion" type="number" class="form-control @error('anio_publicacion') is-invalid @enderror" name="anio_publicacion" value="{{ old('anio_publicacion') }}">
                        @error('anio_publicacion')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="paginas" class="col-md-4 col-form-label text-md-end">Páginas</label>
                    <div class="col-md-6">
                        <input id="paginas" type="number" class="form-control @error('paginas') is-invalid @enderror" name="paginas" value="{{ old('paginas') }}">
                        @error('paginas')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="sinopsis" class="col-md-4 col-form-label text-md-end">Sinopsis</label>
                    <div class="col-md-6">
                        <textarea id="sinopsis" name="sinopsis" rows="4" class="form-control @error('sinopsis') is-invalid @enderror">{{ old('sinopsis') }}</textarea>
                        @error('sinopsis')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>
                </div>

                <div class="row mb-0">
                    <div class="col-md-6 offset-md-4">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <a href="{{ route('libro.index') }}" class="btn btn-secondary">Cancelar</a>
                    </div>
                </div>
            </form>
        @endif
    </div>
</div>
@endsection