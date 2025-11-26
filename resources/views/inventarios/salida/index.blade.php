@extends('layouts.app')

@section('title', 'Salidas de productos del inventario')

@section('styles')
    @vite(['resources/css/inventarios/inventario.css', 'resources/css/inventarios/modal/modal.css'])
@endsection

@section('scripts')
    @vite([
    'resources/js/inventarios/inventario.js',
    'resources/js/inventarios/modal/modalSalida.js',
    ])

@endsection

@section('content')
<div class="container">
    <div class="form-group mt-4">
        <a href="{{ route('inventarios.producto.index') }}" class="btn btn-secondary">Volver atrás</a>
    </div>

    <h2>SALIDAS DE PRODUCTOS DEL INVENTARIO</h2>

    {{-- Mensaje de éxito --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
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

    <div class="table-container">
        <table class="image-table">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Empresa</th>
                    <th>Departamento</th>
                    <th>Responsable</th>
                    <th>Empleado</th>
                    @if ($rutaPdf == 1) 
                        <th>Dotación</th>
                    @endif
                    <th>Fecha de salida</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($salidas as $salida)
                    <tr>
                        <td>{{ explode('-', $salida->codigo)[2] ?? '' }}</td>
                        <td>{{ $salida->empresa }}</td>
                        <td>{{ $salida->departamento?->nombre }}</td>
                        <td>{{ $salida->user?->name }}</td>
                        <td>{{ $salida->empleado?->nombre }}</td>
                        @if ($rutaPdf == 1) 
                            <td>{{ $salida->dotacion }}</td>
                        @endif 
                        <td>{{ $salida->fecha_salida }}</td>
                        
                        <td>

                       <div class="actions">
    <a class="btn" href="{{ route($rutaPdf, $salida->codigo) }}">
        <span class="material-symbols-outlined simbolo">
            print
        </span>
    </a>
    
      <!-- MOSTRAR SEGUNDO BOTÓN SOLO PARA USUARIO CON ID ESPECÍFICO -->
        @if(auth()->id() == 2) {{-- Cambia 1 por el ID del usuario de sistemas --}}
        <a class="btn" href="{{ route('inventarios.formato_entrega_tec_inven.pdf', $salida->codigo) }}">
            <span class="material-symbols-outlined simbolo">
                description
            </span>
        </a>
        @endif

    <button class="btn-detalles" data-codigo="{{ $salida->codigo }}">
        <span class="material-symbols-outlined simbolo">
            visibility
        </span>
        Ver detalles
    </button>
</div>

                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>


{{-- Modal de Detalles --}}
<div id="modalDetalles" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalTitle">Detalles de salida</h3>
            <span id="closeModal" class="modal-close">&times;</span>
        </div>
        <div class="modal-body">
            {{-- El contenido se cargará dinámicamente mediante JavaScript --}}
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" id="closeModalFooter">Cerrar</button>
        </div>
    </div>
</div>



@endsection
