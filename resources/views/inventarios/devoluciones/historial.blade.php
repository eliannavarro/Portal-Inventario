@extends('layouts.app')

@section('styles')
    @vite('resources/css/devoluciones/devoluciones.css')
@endsection

@section('content')

<div class="container">
    <h2>Historial de Devoluciones - Salida #{{ $salida->id }}</h2>

    <div class="table-container">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad Devuelta</th>
                    <th>Motivo</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($devoluciones as $devolucion)
                    <tr>
                        <td>{{ $devolucion->detalleSalida->producto->nombre }}</td>
                        <td>{{ $devolucion->cantidad }}</td>
                        <td>{{ $devolucion->motivo }}</td>
                        <td>
                            <span class="badge bg-{{ $devolucion->estado == 'devuelto' ? 'success' : 'danger' }}">
                                {{ ucfirst($devolucion->estado) }}
                            </span>
                        </td>
                        <td>{{ $devolucion->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">No hay devoluciones registradas para esta salida.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <a href="{{ route('inventarios.devoluciones.index') }}" class="btn btn-secondary">Volver</a>
</div>

@endsection
