@extends('layouts.app')

@section('title', 'Subir Documento Modificado')

@section('styles')
    @vite('resources\css\documentos\transporte\subir_transporte.css')
@endsection

@section('content')
    <div class="container">
        {{-- Mostrar mensaje de éxito si existe --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <h2>Subir Documento Modificado</h2>
        <p><strong>Documento Original:</strong> {{ $documento->nombre_archivo }}</p>

        <form action="{{ route('documentos.subir', $documento->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="archivo_modificado" class="form-label">Seleccione el archivo modificado:</label>
                <input type="file" class="form-control" name="archivo_modificado" required>
            </div>

            <div class="mb-3">
                <label for="comentario" class="form-label">Comentario (opcional):</label>
                <textarea class="form-control" name="comentario" rows="3"></textarea>
            </div>

            <button type="submit" class="btn btn-success">Enviar Documento</button>
            <a href="{{ route('transporte.usuario.index', ['id' => $documento->user_id]) }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
@endsection
