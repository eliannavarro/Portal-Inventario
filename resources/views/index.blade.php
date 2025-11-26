@extends('layouts.app')

@section('titulo', 'Portal Corporativo')

@section('styles')
    @vite('resources/css/indexMain.css')
@endsection

@section('content')
    <div class="card-container-home {{ count(auth()->user()->favoriteSections) === 0 || count(auth()->user()->favoriteSections) === 1 ? 'single-card' : '' }}">
        @forelse (auth()->user()->favoriteSections as $favorite)
            <div class="card-home">
                <h3>{{ $favorite->section_name }}</h3>
                <p>Accede rápidamente a esta sección.</p>
                <a href="{{ url($favorite->section_url) }}" class="button">Ver más</a>
            </div>
        @empty
        <div class="card-home">
            <h3>SECCIONES FAVORITAS</h3>
            <p>Crea un acceso rápido de las secciones que más usas.</p>
            <a href="{{ route('users.favorites', Auth::id()) }}" class="button">Ir</a>
        </div>
        @endforelse
    </div>
@endsection
