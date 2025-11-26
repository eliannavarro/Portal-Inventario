@extends('layouts.app')

@section('title', 'Solicitud de Préstamo')

@section('styles')
    @vite(['resources/css/prestamos/prestamo.css', 'resources/js/toggleDescription.js'])
@endsection

@section('content')
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    
    <div class="container">
        @foreach ($prestamos as $prestamo)
            @php
                // asignar un indice del 1 al 5
                $index = $loop->index + 1; 
            @endphp
            @PrestamoCard([
                'title'         => $prestamo['title'],
                'description'   => $prestamo['description'],
                'logo'          => $prestamo['logo'],
                'index'         => $index,
                'formLink'      => $prestamo['formLink']
            ])
            @endPrestamoCard
        @endforeach
    </div>
@endsection