@extends('layouts.app')

@section('title', 'Inventario')

@section('styles')
    @vite('resources/css/inventarios/inventario.css')
@endsection

@section('content')
    <div class="container-padre">
       <div class="container">
           <h2>Gestión de Inventario</h2>
            {{-- Validación de errores si existen --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            @if(session('success'))
                <div class="alert alert-success">
                    <!-- Mostrar el mensaje de éxito de la sesión -->
                    {{ session('success') }}
                </div>
            @endif

            
            @InventarioCard([
                'link' => route('inventarios.producto.index'),
                'title' => 'Gestión de Productos',
                'description' => 'Lista de los productos registrados con sus detalles, agregar nuevos productos y subir stocks.'
                ])
            @endInventarioCard
            
            @InventarioCard([
                'link' => route('inventarios.registros.index'),
                'title' => 'Empleados y proveedores',
                'description' => 'Formulario para ingresar la información de un nuevo proveedor o empleado.'
            ])
            @endInventarioCard

            @InventarioCard([
                'link' => route('inventarios.devoluciones.index'),
                'title' => 'Devoluciones',
                'description' => 'accede a la vista para las devoluciones.'
            ])
            @endInventarioCard
       </div>
    </div>
@endsection