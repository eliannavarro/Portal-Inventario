@extends('layouts.app')

@section('styles')
    @vite('resources\css\documentos\transporte\transporte.css')
@endsection

@section('content')
<div class="table-container">
    <h2>Documentos Modificados</h2>
    <table class="requests-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Documento</th>
                <th>Usuario</th>
                <th>Fecha de Envío</th>
                <th>Comentario</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($documentos as $doc)
            <tr>
                <td>{{ $doc->id }}</td>
                <td>{{ $doc->nombre_archivo ?? 'No disponible' }}</td>
                <td>{{ $doc->usuario->cedula ?? 'No disponible' }}</td>
                <td>{{ $doc->updated_at }}</td>
                <td>{{ $doc->descripcion ?? 'No disponible' }}</td> 
                <td>
                    <a href="{{ route('documentos.descargar', $doc->id) }}" class="material-symbols-outlined-mod">
                        <span class="material-symbols-outlined">download</span> 
                    </a>
                </td>                
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
