@extends('layouts.app')

@section('styles')
    @vite('resources/css/documentos/transporte/transporte.css')
@endsection

@section('title', 'Documentos de Transporte')

@section('content')
<div class="container">
    <h2>Documentos de Transporte</h2>

    <div class="table-container">
        <table class="requests-table">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Comentarios</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($documentos as $documento)
                    <tr>
                        <td>{{ $documento->nombre_archivo }}</td>
                        <td>{{ $documento->descripcion ? Str::limit($documento->descripcion, 20, '...') : "Sin comentarios" }}</td>
                        <td>{{ $documento->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('documentos.descargar', $documento->id) }}" class="material-symbolst"><span class="material-symbols-outlined">download</span></a>
                            <a href="{{ route('documentos.formulario', ['id' => $documento->id]) }}" class="material-symbolst"><span class="material-symbols-outlined">edit</span></a>                                                 
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
