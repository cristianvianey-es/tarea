@extends('layouts.app')

@section('titulo', 'Añadir libro')

@section('contenido')
    <h1>Añadir libro</h1>

    {{-- Resumen de todos los errores --}}
    @if ($errors->any())
        <div class="alerta-error">
            <strong>Corrige los siguientes errores:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('libros.store') }}" method="POST" novalidate>
        @csrf

        <label for="titulo">Título</label>
        <input type="text" id="titulo" name="titulo" value="{{ old('titulo') }}"
               class="@error('titulo') invalido @enderror">
        @error('titulo') <span class="error">{{ $message }}</span> @enderror

        <label for="autor">Autor</label>
        <input type="text" id="autor" name="autor" value="{{ old('autor') }}"
               class="@error('autor') invalido @enderror">
        @error('autor') <span class="error">{{ $message }}</span> @enderror

        <label for="isbn">ISBN (13 dígitos)</label>
        <input type="text" id="isbn" name="isbn" value="{{ old('isbn') }}" maxlength="13"
               class="@error('isbn') invalido @enderror">
        @error('isbn') <span class="error">{{ $message }}</span> @enderror

        <label for="anio">Año de publicación</label>
        <input type="number" id="anio" name="anio" value="{{ old('anio') }}"
               class="@error('anio') invalido @enderror">
        @error('anio') <span class="error">{{ $message }}</span> @enderror

        <label for="genero">Género</label>
        <select id="genero" name="genero" class="@error('genero') invalido @enderror">
            <option value="">-- Elige --</option>
            @foreach ($generos as $genero)
                <option value="{{ $genero }}" {{ old('genero') == $genero ? 'selected' : '' }}>
                    {{ $genero }}
                </option>
            @endforeach
        </select>
        @error('genero') <span class="error">{{ $message }}</span> @enderror

        <label for="ejemplares">Ejemplares</label>
        <input type="number" id="ejemplares" name="ejemplares" value="{{ old('ejemplares', 1) }}"
               class="@error('ejemplares') invalido @enderror">
        @error('ejemplares') <span class="error">{{ $message }}</span> @enderror

        <label for="estado">Estado</label>
        <select id="estado" name="estado" class="@error('estado') invalido @enderror">
            <option value="">-- Elige --</option>
            <option value="Disponible" {{ old('estado') == 'Disponible' ? 'selected' : '' }}>Disponible</option>
            <option value="Prestado"   {{ old('estado') == 'Prestado' ? 'selected' : '' }}>Prestado</option>
        </select>
        @error('estado') <span class="error">{{ $message }}</span> @enderror

        <button type="submit">Guardar</button>
        <a href="{{ route('libros.index') }}">Cancelar</a>
    </form>
@endsection