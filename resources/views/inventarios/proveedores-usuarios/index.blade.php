@extends('layouts.app')

@section('title', 'Inventario')

@section('styles')
    @vite('resources/css/inventarios/inventario.css')
@endsection

@section('content')
    <div class="container-padre">
        
        <div class="container">

           <div class="mt-4">
               <a href="{{ route('inventarios.index') }}" class="btn btn-secondary">Volver atrás</a>
           </div>

           <h2>Registrar un nuevo empleado o proveedor</h2>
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
                'link' => route('inventarios.empleado.index'),
                'title' => 'Gestión de empleados',
                'description' => 'Listado de empleados.'
            ])
            @endInventarioCard

            @InventarioCard([
                'link' => route('inventarios.proveedor.index'),
                'title' => 'Gestión de proveedores',
                'description' => 'Listado de proveedores.'
            ])
            @endInventarioCard
       </div>
    </div>
@endsection