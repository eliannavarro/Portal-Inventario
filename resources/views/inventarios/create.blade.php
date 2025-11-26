@extends('layouts.app')

@section('title', 'Registrar nuevo producto')

@section('styles')
    @vite('resources/css/users/users.css')
@endsection

@section('content')
<div class="container">
    
    <h2>INGRESAR PRODUCTOS</h2>

    {{-- Mensaje de éxito --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    {{-- Mensajes de error generales --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{route('inventarios.store')}}" method="POST">
        @csrf

        {{-- Campos del formulario --}}
        <div class="form-group">
            <label for="empresa">Empresa</label>
            <select class="form-select" id="empresa" name="empresa" required>
                <option value="">Seleccione una empresa</option>
                <option value="RIB" {{ old('empresa') == 'RIB' ? 'selected' : '' }}>RIB</option>
                <option value="TIC" {{ old('empresa') == 'TIC' ? 'selected' : '' }}>TIC</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="nombre">Nombre</label>
            <input type="text" name="nombre" id="nombre" class="form-control" placeholder="Nombre del producto..." 
                value="{{ old('nombre') }}" required>
        </div>
        
        <div class="form-group">
            <label for="descripcion">Descripción</label>
            <input type="text" name="descripcion" id="descripcion" class="form-control" placeholder="Descripción breve del producto" 
                value="{{ old('descripcion') }}" required>
        </div>
        
        <div class="form-group">
            <label for="marca">Marca</label>
            <input type="text" name="marca" id="marca" class="form-control" placeholder="Marca del producto" 
                value="{{ old('marca') }}" required>
        </div>
        
        <div class="form-group">
            <label for="stock_min">Cantidad óptima del producto</label>
            <input type="text" name="stock_min" id="stock_min" class="form-control" placeholder="Cantidad óptima del producto" 
                value="{{ old('stock_min') }}" required>
        </div>
        
        <div class="form-group">
            <label for="categoria">Categoría</label>
            <select class="form-select" name="categoria" id="categoria" required>
                <option value="">Seleccione una categoría</option>
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria }}" {{ old('categoria') == $categoria ? 'selected' : '' }}>
                        {{ ucfirst(strtolower(str_replace('_', ' ', $categoria))) }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div class="form-group">
            <label for="departamento_id">Departamento</label>
            <select class="form-select" name="departamento_id" id="departamento_id" required>
                <option value="">Seleccione un departamento</option>
                @foreach ($departamentos as $departamento)
                    <option value="{{ $departamento->id }}" {{ old('departamento_id') == $departamento->id ? 'selected' : '' }}>
                        {{ $departamento->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="acciones mt-4">
            <button type="submit" class="btn btn-primary">Registrar</button>
            <a href="{{ route('inventarios.producto.index') }}" class="btn btn-secondary">Atras</a>
        </div>
    </form>
</div>
@endsection