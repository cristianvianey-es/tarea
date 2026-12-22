{{-- Prueba del ciclo de actualizacion: git add, commit y push --}}
@extends('layouts.app')
{{-- Vista del catálogo: lista los libros guardados (modificación de prueba del traspaso) --}}

@section('titulo', 'Catálogo de libros')

@section('contenido')
    <h1>Catálogo de la biblioteca</h1>

    @if (session('exito'))
        <div class="exito">{{ session('exito') }}</div>
    @endif

    <a href="{{ route('libros.create') }}" class="boton">+ Añadir libro</a>

    <table>
        <thead>
            <tr>
                <th>ID</th><th>Título</th><th>Autor</th><th>ISBN</th>
                <th>Año</th><th>Género</th><th>Ejemplares</th><th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($libros as $libro)
                <tr>
                    <td>{{ $libro->id }}</td>
                    <td>{{ $libro->titulo }}</td>
                    <td>{{ $libro->autor }}</td>
                    <td>{{ $libro->isbn }}</td>
                    <td>{{ $libro->anio }}</td>
                    <td>{{ $libro->genero }}</td>
                    <td>{{ $libro->ejemplares }}</td>
                    <td>{{ $libro->estado }}</td>
                </tr>
            @empty
                <tr><td colspan="8">No hay libros todavía.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection