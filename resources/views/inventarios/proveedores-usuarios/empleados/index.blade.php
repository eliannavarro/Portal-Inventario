@extends('layouts.app')

@section('title', 'Gestión de Usuarios')

@section('styles')
    @vite('resources/css/users/users.css')
@endsection

@section('content')
<div class="container">
    
    <div class="mt-4">
        <a href="{{ route('inventarios.registros.index') }}" class="btn btn-secondary">Volver atrás</a>
    </div>
    
    <h2>Gestión de empleados</h2>

    <!-- Mostrar mensaje de éxito si se ha registrado correctamente una acción -->
    @if(session('success'))
        <div class="alert alert-success">
            <!-- Mostrar el mensaje de éxito de la sesión -->
            {{ session('success') }}
        </div>
    @endif

    <!-- Contenedor de la tabla donde se muestra la lista de empleados -->
    <div class="table-container">
        <table class="image-table">
            <thead>
                <tr>
                    <!-- Botón para redirigir a al vista para crear un nuevo empleado -->
                    <th>
                        <a href="{{ route('inventarios.empleado.form') }}">
                            <!-- Icono que representa el agregar nuevo empleado -->
                            <span class="material-symbols-outlined">person_add</span>
                        </a>
                    </th>
                    <!-- Títulos de las columnas en la tabla -->
                    <th>Nombre</th>
                    <th>Cédula</th>
                    <th>Área</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <!-- Iterar sobre los empleados y mostrar sus datos en filas -->
                @foreach($empleados as $empleado)
                    <tr>
                        <!-- N;umero de fila en la tabla -->
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $empleado->nombre }}</td>
                        <td>{{ $empleado->cedula }}</td>
                        <td>{{ $empleado->area }}</td>
                        <td>
                            <div class="action-buttons">
                                <!-- Botón para editar el perfil del empleado -->
                                {{-- <a href="{{ route('empleados.edit', $user->id) }}" class="btn btn-preview">
                                    <span class="material-symbols-outlined icon-table">edit</span>
                                </a> --}}

                                <!-- Formulario para eliminar el empleado -->
                                <form action="{{ route('inventarios.empleado.destroy', $empleado->cedula) }}" method="POST" class="d-inline">
                                    @csrf 
                                    @method('DELETE')
                                    <!-- Botón para confirmar y eliminar el empleado -->
                                    <button type="submit" class="btn btn-download" onclick="return confirm('¿Está seguro de eliminar este empleado?')">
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
