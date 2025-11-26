@extends('layouts.app')

@section('title', 'Registro de empleado')

@section('styles')
    @vite(['resources/css/users/users.css'])
@endsection

@section('content')

<div class="container">
    <h2>Registro de empleado</h2>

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

    <form action="{{ route('inventarios.empleado.store') }}" method="POST">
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
            <label for="cedula">Ingrese la cédula:</label>
            <input type="text" class="form-control" name="cedula" id="cedula" value="{{ old('cedula') }}">
            <br>
        </div>
        @error('cedula')
            <div class="error">{{ $message }}</div>
        @enderror
    
        <div class="form-group">
            <label for="area">Ingrese el área:</label>
            <select class="form-select" id="area" name="area">
                <option value="">Seleccione el área del empleado:</option>
                <option value="operativo" {{ old('area') == 'operativo' ? 'selected' : '' }}>Operativo</option>
                <option value="administrativo" {{ old('area') == 'administrativo' ? 'selected' : '' }}>Administrativo</option>
            </select>
            <br>
        </div>
        @error('area')
            <div class="error">{{ $message }}</div>
        @enderror
    
        <!-- Botones de acción -->
        <div class="form-group">
            <button type="submit" class="btn btn-primary">Registrar empleado</button>
            <a href="{{ route('inventarios.empleado.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection