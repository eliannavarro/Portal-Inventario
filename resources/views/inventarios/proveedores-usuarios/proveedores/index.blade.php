@extends('layouts.app')

@section('title', 'Gestión de Usuarios')

@section('styles')
    @vite('resources/css/users/users.css')
@endsection

@section('content')

<div class="container">
    <div>
        <a href="{{ route('inventarios.registros.index') }}" class="btn btn-secondary">Volver atrás</a>
    </div>

    <h2>Gestión de proveedores</h2>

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
                    <!-- Botón para redirigir a la vista para crear un nuevo proveedor -->
                    <th>
                        <a href="{{ route('inventarios.proveedor.form') }}" class="btn btn-primary btn-index">
                            <!-- Icono que representa agregar un nuevo proveedor -->
                            <span class="material-symbols-outlined">person_add</span>
                        </a>
                    </th>
                    <!-- Títulos de las columnas en la tabla -->
                    <th>Nombre</th>
                    <th>Servicio Prestado</th>
                    <th>Dirección</th>
                    <th>Código País</th>
                    <th>Teléfono</th>
                    <th>Correo</th>
                    <th>Representante</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <!-- Iterar sobre los proveedores y mostrar sus datos en filas -->
                @foreach($proveedores as $proveedor)
                    <tr>
                        <!-- Número de fila en la tabla -->
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $proveedor->nombre }}</td>
                        <td>{{ $proveedor->servicio_prestado }}</td>
                        <td>{{ $proveedor->direccion }}</td>
                        <td>{{ $proveedor->cod_pais }}</td>
                        <td>{{ $proveedor->telefono }}</td>
                        <td>{{ $proveedor->correo }}</td>
                        <td>{{ $proveedor->representante }}</td>
                        <td>
                            <div class="action-buttons">
                                <!-- Botón para editar el perfil del proveedor -->
                                {{-- <a href="{{ route('inventarios.proveedor.edit', $proveedor->id) }}" class="btn btn-preview">
                                    <span class="material-symbols-outlined icon-table">edit</span>
                                </a> --}}
    
                                <!-- Formulario para eliminar el proveedor -->
                                <form action="{{ route('inventarios.proveedor.destroy', $proveedor->id) }}" method="POST" class="d-inline">
                                    @csrf 
                                    @method('DELETE')
                                    <!-- Botón para confirmar y eliminar el proveedor -->
                                    <button type="submit" class="btn btn-download" onclick="return confirm('¿Está seguro de eliminar este proveedor?')">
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
