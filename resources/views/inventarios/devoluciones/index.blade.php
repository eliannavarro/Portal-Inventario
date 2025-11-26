@extends('layouts.app')

@section('title', 'Devoluciones')

@section('styles')
    @vite('resources/css/devoluciones/devoluciones.css')
@endsection

@section('content')
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<div class="container">
    
    <div class="mt-4">
        <a href="{{ route('inventarios.index') }}" class="btn btn-secondary">Volver atrás</a>
    </div>

    <h2>Devoluciones</h2>

    <form class="filter-form" method="GET" action="{{ route('inventarios.devoluciones.index') }}">
        <div class="form-group">
            <input type="text" name="salida_id" class="form-control" placeholder="Buscar por ID de Salida" value="{{ request('salida_id') }}">
        </div>
        <div class="form-group">
            <input type="date" name="fecha_salida" class="form-control" value="{{ request('fecha_salida') }}">
        </div>
        <div class="form-group">
            <input type="text" name="empleado" class="form-control" placeholder="Buscar por Empleado" value="{{ request('empleado') }}">
        </div>
        
        <button type="submit" class="btn btn-primary">Buscar</button>
    </form>

    <h2>Salidas</h2>

    @if ($salidas->isNotEmpty())
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>ID Salida</th>
                    <th>Fecha</th>
                    <th>Departamento</th>
                    <th>Empleado</th> <!-- Nueva columna -->
                    <th>Productos</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($salidas as $salida)
                    <tr>
                        <td>{{ $salida->id }}</td>
                        <td>{{ $salida->fecha_salida }}</td>
                        <td>{{ $salida->departamento->nombre }}</td>
                        <td>{{ $salida->empleado->nombre ?? 'No asignado' }}</td> <!-- Mostrar el nombre del empleado -->
                        <td>
                            <ul>
                                @foreach ($salida->detalleSalidas as $detalle)
                                    <li>{{ $detalle->producto->nombre }} ({{ $detalle->cantidad }})</li>
                                @endforeach
                            </ul>
                        </td>
                        <td>
                            <a href="{{ route('inventarios.devoluciones.create', ['salida_id' => $salida->id]) }}" class="btn btn-sm btn-primary">
                                <span class="material-icons">assignment_return</span>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
        <p class="mt-3">No hay resultados.</p>
    @endif
</div>

@endsection
