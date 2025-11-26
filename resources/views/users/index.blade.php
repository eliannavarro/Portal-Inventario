@extends('layouts.app')

@section('title', 'Gestión de Usuarios')

@section('styles')
    @vite('resources/css/users/users.css')
@endsection

@section('content')
<div class="container">
    <h2>Gestión de Usuarios</h2>

    <!-- Mostrar mensaje de éxito si se ha registrado correctamente una acción -->
    @if(session('success'))
        <div class="alert alert-success">
            <!-- Mostrar el mensaje de éxito de la sesión -->
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    
    <form class="filter-form" method="GET" action="{{ route('users.filtrar') }}">
        <div class="form-group">
            <input type="text" name="nombre" id="nombre_id" value="{{ request('nombre') }}" placeholder="Nombre...">
        </div>
        <div class="form-group">
            <input type="text" name="cedula" id="cedula_id" value="{{ request('cedula') }}" placeholder="Cedula...">
        </div>
        <div class="form-group">
            <input type="text" name="correo" id="correo_id" value="{{ request('correo') }}" placeholder="Correo...">
        </div>

        <button type="submit" class="btn btn-primary">Filtrar</button>
    </form>

    <!-- Contenedor de la tabla donde se muestra la lista de usuarios -->
    <div class="table-container">
        <table class="image-table">
            <thead>
                <tr>
                    <!-- Botón para redirigir a al vista para crear un nuevo usuario -->
                    <th>
                        <a href="{{ route('users.create') }}" class="btn btn-primary btn-index">
                            <!-- Icono que representa el agregar nuevo usuario -->
                            <span class="material-symbols-outlined">person_add</span>
                        </a>
                    </th>
                    <!-- Títulos de las columnas en la tabla -->
                    <th>Nombre</th>
                    <th>Cédula</th>
                    <th>Correo</th>
                    <th>Rol</th>
                    <th>Departamento</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <!-- Iterar sobre los usuarios y mostrar sus datos en filas -->
                @foreach($users as $user)
                    <tr>
                        <!-- N;umero de fila en la tabla -->
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->cedula }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->rol }}</td>
                        <td>{{ $user->departamento->nombre }}</td>
                        <td>
                            <div class="action-buttons">
                                <!-- Botón para editar el perfil del usuario -->
                                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-preview">
                                    <span class="material-symbols-outlined icon-table">edit</span>
                                </a>

                                <!-- Formulario para eliminar el usuario -->
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline">
                                    @csrf 
                                    @method('DELETE')
                                    <!-- Botón para confirmar y eliminar el usuario -->
                                    <button type="submit" class="btn btn-download" onclick="return confirm('¿Está seguro de eliminar este usuario?')">
                                        <span class="material-symbols-outlined icon-table">delete</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
