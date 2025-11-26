@extends('layouts.app')

@section('title', 'Registro de empleado')

@section('styles')
    @vite(['resources/css/users/users.css'])
@endsection

@section('content')

<div class="container">
    <h2>Registro de proveedor</h2>

    {{-- Mensaje de éxito --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('inventarios.proveedor.store') }}" method="POST">
        @csrf
    
        <div class="form-group">
            <label for="nombre">Ingrese el nombre:</label>
            <input type="text" class="form-control" name="nombre" id="nombre" value="{{ old('nombre') }}">
            <br>
        </div>
        @error('nombre')
            <div class="error">{{ $message }}</div>
        @enderror
    
        <div class="form-group">
            <label for="servicio">Ingrese el servicio prestado:</label>
            <input type="text" class="form-control" name="servicio_prestado" id="servicio" value="{{ old('servicio_prestado') }}">
            <br>
        </div>
        @error('servicio')
            <div class="error">{{ $message }}</div>
        @enderror

        <div class="form-group">
            <label for="direccion">Ingrese la dirección:</label>
            <input type="text" class="form-control" name="direccion" id="direccion" value="{{ old('direccion') }}">
            <br>
        </div>
        @error('direccion')
            <div class="error">{{ $message }}</div>
        @enderror
    
        <div class="form-group">
            <label for="cod_pais">Ingrese el código del país:</label>
            <input type="text" class="form-control" name="cod_pais" id="cod_pais" value="{{ old('cod_pais') }}">
            <br>
        </div>
        @error('cod_pais')
            <div class="error">{{ $message }}</div>
        @enderror

        <div class="form-group">
            <label for="telefono">Ingrese el teléfono:</label>
            <input type="text" class="form-control" name="telefono" id="telefono" value="{{ old('telefono') }}">
            <br>
        </div>
        @error('telefono')
            <div class="error">{{ $message }}</div>
        @enderror
    
        <div class="form-group">
            <label for="correo">Ingrese el correo:</label>
            <input type="text" class="form-control" name="correo" id="correo" value="{{ old('correo') }}">
            <br>
        </div>
        @error('correo')
            <div class="error">{{ $message }}</div>
        @enderror

        <div class="form-group">
            <label for="representante">Ingrese el representante:</label>
            <input type="text" class="form-control" name="representante" id="representante" value="{{ old('representante') }}">
            <br>
        </div>
        @error('representante')
            <div class="error">{{ $message }}</div>
        @enderror
    
    
        <!-- Botones de acción -->
        <div class="form-group">
            <button type="submit" class="btn btn-primary">Registrar proveedor</button>
            <a href="{{ route('inventarios.proveedor.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection