<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use App\Models\Libro;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class LibroController extends Controller {

    public function index(): View {
        $libros = Libro::with('autor')->orderBy('titulo')->get();
        return view('libro.index', ['libros' => $libros]);
    }

    public function create(): View {
        $autores = Autor::orderBy('apellidos')->orderBy('nombre')->get();
        return view('libro.create', ['autores' => $autores]);
    }

    public function store(Request $request): RedirectResponse {
        $rules = [
            'autor_id'         => 'required|exists:autor,id',
            'titulo'           => 'required|max:200',
            'isbn'             => ['required', 'regex:/^(\d{10}|\d{13})$/', 'unique:libro,isbn'],
            'anio_publicacion' => 'required|integer|between:1000,' . date('Y'),
            'paginas'          => 'nullable|integer|min:1|max:65535',
            'sinopsis'         => 'nullable|max:2000',
        ];
        $messages = [
            'autor_id.required'         => 'Debes elegir un autor.',
            'autor_id.exists'           => 'El autor elegido no existe.',
            'titulo.required'           => 'El título es obligatorio.',
            'titulo.max'                => 'El título no puede superar los 200 caracteres.',
            'isbn.required'             => 'El ISBN es obligatorio.',
            'isbn.regex'                => 'El ISBN debe tener 10 o 13 dígitos, sin guiones.',
            'isbn.unique'               => 'Ya existe un libro con ese ISBN.',
            'anio_publicacion.required' => 'El año de publicación es obligatorio.',
            'anio_publicacion.integer'  => 'El año de publicación debe ser un número.',
            'anio_publicacion.between'  => 'El año de publicación debe estar entre 1000 y ' . date('Y') . '.',
            'paginas.integer'           => 'El número de páginas debe ser un número entero.',
            'paginas.min'               => 'El libro debe tener al menos 1 página.',
            'paginas.max'               => 'El número de páginas es demasiado grande.',
            'sinopsis.max'              => 'La sinopsis no puede superar los 2000 caracteres.',
        ];
        $datos = $request->validate($rules, $messages);

        try {
            Libro::create($datos);
            return redirect()->route('libro.index')->with(['success' => 'El libro se ha creado correctamente.']);
        } catch(QueryException $e) {
            return back()->withInput()->withErrors(['error' => 'No se ha podido guardar el libro en la base de datos.']);
        } catch(Throwable $e) {
            return back()->withInput()->withErrors(['error' => 'Ha ocurrido un error inesperado al crear el libro.']);
        }
    }
}