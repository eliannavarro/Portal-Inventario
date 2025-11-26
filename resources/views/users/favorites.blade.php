@extends('layouts.app')

@section('titulo', 'Seleccionar Favoritos')

@section('styles')
    @vite('resources/css/favorites.css')
@endsection

@section('content')
<div class="favorites-container">
    <h2>Selecciona tus secciones favoritas</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('favorites.store') }}" method="POST">
        @csrf
        <label for="section_name">Elige una sección:</label>
        <select name="section_name" class="favorite-select" required>
            @foreach($sections as $name => $url)
                <option value="{{ $name }}">{{ $name }}</option>
            @endforeach
        </select>

        <button type="submit" class="btn btn-primary mt-2">Guardar</button>
    </form>

    @if($favorites->isEmpty())
        <p>No has seleccionado favoritos aún.</p>
    @else
        <ul>
            @foreach($favorites as $favorite)
                <li class="favorite-card">
                    <a href="{{ $favorite->section_url }}">{{ $favorite->section_name }}</a>
                    <form action="{{ route('favorites.destroy', $favorite->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="delete-favorite">Eliminar</button>
                    </form>
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection
