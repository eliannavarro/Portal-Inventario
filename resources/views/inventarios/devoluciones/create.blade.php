@extends('layouts.app')

@section('styles')
    @vite('resources/css/devoluciones/devoluciones.css')
@endsection

@section('content')

<div class="container">
    <h2>Registrar Devolución - Salida #{{ $salida->id }}</h2>

    <form method="POST" action="{{ route('inventarios.devoluciones.store') }}">
        @csrf

        <input type="hidden" name="salida_id" value="{{ $salida->id }}">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Disponible para devolver</th>
                        <th>Motivo</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @php $hayProductos = false; @endphp
                    @foreach ($salida->detalleSalidas as $detalle)
                        @php
                            $totalDevuelto = $detalle->devoluciones->where('estado', 'devuelto')->sum('cantidad');
                            $cantidadDisponible = max($detalle->cantidad - $totalDevuelto, 0);
                        @endphp
    
                        @if ($cantidadDisponible > 0)
                            @php $hayProductos = true; @endphp
                            <tr>
                                <td>{{ $detalle->producto->nombre }}</td>
                                <td>
                                    <input type="number" name="devoluciones[{{ $detalle->id }}][cantidad]" class="form-control"
                                        min="1" max="{{ $cantidadDisponible }}" required>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $cantidadDisponible }}</span>
                                </td>
                                <td>
                                    <input type="text" name="devoluciones[{{ $detalle->id }}][motivo]" class="form-control" required>
                                </td>
                                <td>
                                    <select name="devoluciones[{{ $detalle->id }}][estado]" class="form-control">
                                        <option value="devuelto">Devuelto</option>
                                        <option value="descartado">Descartado</option>
                                    </select>
                                </td>
                            </tr>
                        @endif
                    @endforeach
    
                    @if (!$hayProductos)
                        <tr>
                            <td colspan="5" class="text-center text-muted">No hay productos disponibles para devolución.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('inventarios.devoluciones.index') }}" class="btn btn-secondary">
                Cancelar
            </a>

            <div>
                <a href="{{ route('inventarios.devoluciones.historial', ['salida_id' => $salida->id]) }}" class="btn btn-info">
                    Ver Registro de Devoluciones
                </a>

                @if ($hayProductos)
                    <button type="submit" class="btn btn-success">Registrar Devoluciones</button>
                @endif
            </div>
        </div>

    </form>
</div>

@endsection
