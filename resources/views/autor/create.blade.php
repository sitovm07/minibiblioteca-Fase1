@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">Nuevo autor</div>
    <div class="card-body">
        <form action="{{ route('autor.store') }}" method="post">
            @csrf

            <div class="row mb-3">
                <label for="nombre" class="col-md-4 col-form-label text-md-end">Nombre</label>
                <div class="col-md-6">
                    <input id="nombre" type="text" class="form-control @error('nombre') is-invalid @enderror" name="nombre" value="{{ old('nombre') }}" maxlength="100" autofocus>
                    @error('nombre')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <label for="apellidos" class="col-md-4 col-form-label text-md-end">Apellidos</label>
                <div class="col-md-6">
                    <input id="apellidos" type="text" class="form-control @error('apellidos') is-invalid @enderror" name="apellidos" value="{{ old('apellidos') }}" maxlength="150">
                    @error('apellidos')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <label for="nacionalidad" class="col-md-4 col-form-label text-md-end">Nacionalidad</label>
                <div class="col-md-6">
                    <input id="nacionalidad" type="text" class="form-control @error('nacionalidad') is-invalid @enderror" name="nacionalidad" value="{{ old('nacionalidad') }}" maxlength="60">
                    @error('nacionalidad')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <label for="fecha_nacimiento" class="col-md-4 col-form-label text-md-end">Fecha de nacimiento</label>
                <div class="col-md-6">
                    <input id="fecha_nacimiento" type="date" class="form-control @error('fecha_nacimiento') is-invalid @enderror" name="fecha_nacimiento" value="{{ old('fecha_nacimiento') }}">
                    @error('fecha_nacimiento')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>
            </div>

            <div class="row mb-0">
                <div class="col-md-6 offset-md-4">
                    <button type="submit" class="btn btn-primary">Guardar</button>
                    <a href="{{ route('autor.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection