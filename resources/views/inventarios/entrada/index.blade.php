@extends('layouts.app')

@section('title', 'Entradas de productos del inventario')

@section('styles')
    @vite(['resources/css/inventarios/inventario.css', 'resources/css/inventarios/modal/modal.css'])
@endsection

@section('scripts')
    @vite([
    'resources/js/inventarios/inventario.js',
    'resources/js/inventarios/modal/modalEntrada.js',
    ])
@endsection

@section('content')
<div class="container">
    <div class="form-group mt-4">
        <a href="{{ route('inventarios.producto.index') }}" class="btn btn-secondary">Volver atrás</a>
    </div>

    <h2>ENTRADAS DE PRODUCTOS DEL INVENTARIO</h2>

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
                    <th>Proveedor</th>
                    <th>Fecha de entrada</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($entradas as $entrada)
                {{-- @dd($entradas) --}}
                {{-- @dd($entrada) --}}
                    <tr>
                        <td>{{ $entrada->id }}</td>
                        <td>{{ $entrada->empresa }}</td>
                        <td>{{ $entrada->departamento?->nombre }}</td>
                        <td>{{ $entrada->user?->name }}</td>
                        <td>{{ $entrada->proveedor?->nombre }}</td>
                        <td>{{ $entrada->fecha_entrada }}</td>
                        
                        <td>
                            <div class="actions">
                                <button class="btn-detalles" data-id="{{ $entrada->id }}">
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
            <h3 id="modalTitle">Detalles de entrada</h3>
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