<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    // Lista de géneros permitidos (formulario y validación)
    private array $generos = ['Novela', 'Ensayo', 'Poesía', 'Ciencia', 'Historia', 'Infantil'];

    // Muestra el listado
    public function index()
    {
        $libros = Libro::latest()->get();
        return view('libros.index', compact('libros'));
    }

    // Muestra el formulario
    public function create()
    {
        $generos = $this->generos;
        return view('libros.create', compact('generos'));
    }

    // Valida y guarda
    public function store(Request $request)
    {
        $datos = $request->validate([
            'titulo'     => 'required|string|max:255',
            'autor'      => 'required|string|max:255',
            'isbn'       => 'required|digits:13|unique:libros,isbn',
            'anio'       => 'required|integer|min:1000|max:' . date('Y'),
            'genero'     => 'required|in:' . implode(',', $this->generos),
            'ejemplares' => 'required|integer|min:1|max:1000',
            'estado'     => 'required|in:Disponible,Prestado',
        ], [
            'titulo.required'      => 'El título es obligatorio.',
            'titulo.max'           => 'El título no puede superar los 255 caracteres.',
            'autor.required'       => 'El autor es obligatorio.',
            'autor.max'            => 'El autor no puede superar los 255 caracteres.',
            'isbn.required'        => 'El ISBN es obligatorio.',
            'isbn.digits'          => 'El ISBN debe tener exactamente 13 dígitos (solo números).',
            'isbn.unique'          => 'Ya existe un libro con ese ISBN.',
            'anio.required'        => 'El año de publicación es obligatorio.',
            'anio.integer'         => 'El año debe ser un número entero.',
            'anio.min'             => 'El año no puede ser anterior a 1000.',
            'anio.max'             => 'El año no puede ser posterior a ' . date('Y') . '.',
            'genero.required'      => 'Debes elegir un género.',
            'genero.in'            => 'El género elegido no es válido.',
            'ejemplares.required'  => 'Indica el número de ejemplares.',
            'ejemplares.integer'   => 'Los ejemplares deben ser un número entero.',
            'ejemplares.min'       => 'Debe haber al menos 1 ejemplar.',
            'ejemplares.max'       => 'No puede haber más de 1000 ejemplares.',
            'estado.required'      => 'Debes elegir un estado.',
            'estado.in'            => 'El estado debe ser Disponible o Prestado.',
        ]);

        Libro::create($datos);

        return redirect()->route('libros.index')->with('exito', 'Libro añadido correctamente.');
    }
}