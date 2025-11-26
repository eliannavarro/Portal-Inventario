@extends('layouts.app')

@section('title', 'Productos')

@section('styles')
    @vite('resources/css/inventarios/inventario.css')
@endsection

@section('content')
<div class="container">
    
    <div class="mt-4">
        <a href="{{ route('inventarios.index') }}" class="btn btn-secondary">Volver atrás</a>
    </div>

    <h2>Gestión de Inventarios</h2>
    
    <div class="filter-row">
        <form method="GET" action="{{ route('inventarios.filtrar') }}" class="filter-form">
            <input type="text" name="nombre" id="nombre_id" value="{{ request('nombre') }}" placeholder="Nombre...">
            <input type="text" name="marca" id="marca" value="{{ request('marca') }}" placeholder="Marca...">
            <input type="text" name="empresa" id="empresa" value="{{ request('empresa') }}" placeholder="Empresa...">
            <button type="submit" class="filter-btn">Filtrar</button>
        </form>
    </div>
        

        <h2>PRODUCTOS REGISTRADOS EN EL INVENTARIO</h2>

    @section('scripts')
        @vite('resources/js/inventarios/inventario.js')
    @endsection

    {{-- Mensaje de éxito --}}
    @if (session('success'))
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

    {{-- Boton para subir Stocks --}}
    <div class="botones" style="display: flex; justify-content: space-between;">
        <div class="stock">
            <a class="btn-custom-red" href="{{ route('inventarios.entrada.form')}}">
                <span class="material-symbols-outlined">
                    edit_square
                </span>
                Subir Stocks
            </a>

            <a class="btn-custom-red" id="historial" href="{{ route('inventarios.entrada.index')}}">
                <span class="material-symbols-outlined">
                    history
                </span>
                <span class="default-message">Historial Entradas</span>
                {{-- <span class="responsive-message">Historial</span> --}}
            </a>
        </div>

        <div class="entrega">
            <a class="btn-custom-gray" href="{{ route('inventarios.salida.form')}}">
                Entregar Productos
                <span class="material-symbols-outlined" style="margin-left: 5px">
                    delivery_truck_speed
                </span>
            </a>

            <a class="btn-custom-gray" id="historial" href="{{ route('inventarios.salida.index')}}">
                <span class="default-message">Historial Entregas</span>
                {{-- <span class="responsive-message">Historial</span> --}}
                <span class="material-symbols-outlined">
                    search_activity
                </span>
            </a>
        </div>
    
        <a class="btn-add-product" href="{{ route('inventarios.create.show')}}" style="margin-right: 55px;">
            <span class="material-symbols-outlined">
                add
            </span>
        </a>
    </div>
    
    <div class="table-container">
        <table class="image-table">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Empresa</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Marca</th>
                    <th>Categoría</th>
                    <th>Departamento</th>
                    <th>Stock</th>
                    <th>Indicador</th>
                    {{-- <th>Acciones</th> --}}
                </tr>
            </thead>
            <tbody>
                @foreach ($productos as $producto)
                    @php
                        $porcentaje_stock = ($producto->stock / max($producto->stock_min, 1)) * 100;
                        $porcentaje_stock = min(100, max(0, $porcentaje_stock)); // Asegurar que esté entre 0 y 100
                    @endphp
                    <tr>
                        <td>{{ $producto->codigo }}</td>
                        <td>{{ $producto->empresa }}</td>
                        <td>{{ $producto->nombre }}</td>
                        <td>{{ $producto->descripcion }}</td>
                        <td>{{ $producto->marca }}</td>
                        <td>{{ ucfirst(strtolower(str_replace('_', ' ', $producto->categoria))) }}</td>
                        <td>{{ $producto->departamento->nombre }}</td>
                        <td>{{ $producto->stock }}</td>
                        <td>
                            <div class="stock-indicator" data-stock="{{ $producto->stock }}"
                                data-stock-min="{{ $producto->stock_min }}">  <!-- Almacena el stock mínimo permitido del producto -->
                                <!-- SVG para representar el indicador circular -->
                                <svg viewBox="0 0 36 36" class="circular-chart">
                                    <!-- Fondo del círculo (gris), siempre visible -->
                                    <path class="circle-bg" d="M18 2.0845
                                               a 15.9155 15.9155 0 0 1 0 31.831
                                               a 15.9155 15.9155 0 0 1 0 -31.831" />
                                    <!-- Círculo que representa el stock actual, su tamaño y color se actualizan con JavaScript -->
                                    <path class="circle" stroke-dasharray="0, 100" d="M18 2.0845
                                               a 15.9155 15.9155 0 0 1 0 31.831
                                               a 15.9155 15.9155 0 0 1 0 -31.831"/>
                                </svg>
                                <!-- Elemento donde se mostrará el porcentaje de stock restante -->
                                <span class="stock-percentage"></span>
                            </div>
                        </td>
                        {{-- <td>
                            <a class="btn btn-primary"
                                href="{{ route('inventarios.entrada.form', ['codigo' => $producto->codigo]) }}">
                                <span class="material-symbols-outlined simbolo">
                                    edit_square
                                </span>
                            </a>
                        </td> --}}
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
