@extends('layouts.app')

@section('title', 'Crear Usuario')

@section('styles')
    @vite('resources/css/users/users.css')
@endsection


@section('content')
<div class="container">
    <h2>Crear Nuevo Usuario</h2>

    <!-- Validación de erroes si existen (por ejemplo, errores de validación en los campo ) -->
    @if($errors->any())
        <div class="alert alert-danger">
            <!-- Lista los errores, si los hay -->
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Formulario para crear un usuario, manda los campos hacia la función 'store' en el controlador user -->
    <form action="{{ route('users.store') }}" method="POST">
        <!-- Token CSRF para proteger el formulario contra ataques -->
        @csrf

        <!-- Campo para ingresar el nombre del usuario -->
        <div class="form-group">
            <label for="name">Nombre:</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" placeholder="Nombre" required>
        </div>

        <div class="form-group">
            <label for="cedula">Cédula:</label>
            <input type="number" class="form-control" id="cedula" name="cedula" value="{{ old('cedula') }}" placeholder="Cédula" required>
        </div>

        <div class="form-group">
            <label for="email">Correo Electrónico:</label>
            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="Correo" required>
        </div>

        <div class="form-group">
            <label for="rol">Rol:</label>
            <select class="form-select" id="rol" name="rol" required>
                <!-- Opción para 'Usuario', seleccionada si el valor coincide con el campo 'rol' -->
                <option value="usuario" {{ old('rol') == 'usuario' ? 'selected' : '' }}>Usuario</option>
                <!-- Opción para 'Administrador', seleccionada si el valor coincide con el campo 'rol' -->
                <option value="administrador" {{ old('rol') == 'administrador' ? 'selected' : '' }}>Administrador</option>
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

        <div class="form-group">
            <label for="telefono">Telefono:</label>
            <input type="number" class="form-control" id="telefono" name="telefono" value="{{ old('telefono') }}" placeholder="Telefono" required>
        </div>

        <!-- Campos para el formulario -->
        <div class="form-group">
            <label for="direccion">Dirección:</label>
            <input type="text" class="form-control" id="direccion" name="direccion" value="{{ old('direccion') }}" placeholder="Dirección">
        </div>

        <div class="form-group">
            <label for="ciudad">Ciudad:</label>
            <input type="text" class="form-control" id="ciudad" name="ciudad" value="{{ old('ciudad') }}" placeholder="Ciudad">
        </div>

        <div class="form-group">
            <label for="password">Contraseña:</label>
            <input type="password" class="form-control" id="password" name="password" placeholder="Contraseña">
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirmar Contraseña:</label>
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
        </div>

        <!-- Botones de acción -->
        <div class="form-group mt-4">
            <button type="submit" class="btn btn-primary">Guardar Usuario</button>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

@section('scripts')

@endsection
@endsection
