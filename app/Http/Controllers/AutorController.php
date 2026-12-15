<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class AutorController extends Controller {

    public function index(): View {
        $autores = Autor::orderBy('apellidos')->orderBy('nombre')->get();
        return view('autor.index', ['autores' => $autores]);
    }

    public function create(): View {
        return view('autor.create');
    }

    public function store(Request $request): RedirectResponse {
        $rules = [
            'nombre'           => ['required', 'max:100',
                                   Rule::unique('autor')->where(fn ($q) => $q->where('apellidos', $request->apellidos))],
            'apellidos'        => 'required|max:150',
            'nacionalidad'     => 'nullable|max:60',
            'fecha_nacimiento' => 'nullable|date|before:today',
        ];
        $messages = [
            'nombre.required'         => 'El nombre es obligatorio.',
            'nombre.max'              => 'El nombre no puede superar los 100 caracteres.',
            'nombre.unique'           => 'Ya existe un autor con ese nombre y apellidos.',
            'apellidos.required'      => 'Los apellidos son obligatorios.',
            'apellidos.max'           => 'Los apellidos no pueden superar los 150 caracteres.',
            'nacionalidad.max'        => 'La nacionalidad no puede superar los 60 caracteres.',
            'fecha_nacimiento.date'   => 'La fecha de nacimiento no es válida.',
            'fecha_nacimiento.before' => 'La fecha de nacimiento debe ser anterior a hoy.',
        ];
        $datos = $request->validate($rules, $messages);

        try {
            Autor::create($datos);
            return redirect()->route('autor.index')->with(['success' => 'El autor se ha creado correctamente.']);
        } catch(QueryException $e) {
            return back()->withInput()->withErrors(['error' => 'No se ha podido guardar el autor en la base de datos.']);
        } catch(Throwable $e) {
            return back()->withInput()->withErrors(['error' => 'Ha ocurrido un error inesperado al crear el autor.']);
        }
    }
}