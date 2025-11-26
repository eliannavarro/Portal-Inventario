@extends('layouts.app')

@section('title', 'Solicitud de Préstamo')

@section('styles')
    @vite(['resources/css/lentes/auxLentes.css', 'resources/css/actualizar/actualizar.css'])
@endsection

@section('content')
<div id="container-padre">

    <div class="container">
        <div class="form-group mt-4">
            <a href="{{ route('solicitudes.index') }}" class="btn btn-secondary">Volver atrás</a>
        </div>
        @if (isset($solicitud))
            <h2>Actualización de la solicitud de {{$solicitud->codigo}}</h2>
        @else
            <h2>No se encontró ninguna solicitud.</h2>
        @endif
        {{-- Notification Area --}}
        <div class="notification-section">
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif
        </div>  

        {{--valida que todo ocurra solo si existe una solicitud --}}
        @if (isset($solicitud))
            <form action="{{ route('solicitudes.user.update', $solicitud->id) }}" method="POST" enctype="multipart/form-data" class="loan-request-form">
                @csrf

                {{-- Ultimo mensaje del admin --}}
                {{-- <div class="form-section" id="admin-message">
                    <h4>Último mensaje del adminsitrador:</h4>
                    <div class="admin-message">
                        <p id="ultimoMensajeAdmin">{{ $solicitud->comentarios ?? 'No hay mensajes.' }}</p>
                    </div>
                </div> --}}

                {{-- Comentario del usuario --}}
                <div class="form-section">
                    <h4>Responder:</h4>
                    <textarea 
                        name="comentarios"
                        id="comentarios"
                        class="form-textarea"
                        placeholder="Escribe tu respuesta aquí..."
                        rows="4"
                    ></textarea>
                </div>

                {{-- File Upload Section --}}
                <div class="form-section">
                    <div class="file-upload-container">
                        <h4 class="h4-archivos">Agregue el archivo que quiere agregar a la solicitud</h4>

                        <div class="file-input-wrapper">
                            <input
                                type="file"
                                class="file-input"
                                name="archivos[]"
                                id="archivos"
                                multiple
                                accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                            >
                            <label for="archivos" class="file-label">
                                <span class="material-symbols-outlined">upload_file</span>
                                Seleccione archivo de formato
                            </label>
                        </div>

                        <span class="file-name" id="file-names">
                            No se ha seleccionado ningún archivo
                        </span>
                    </div>
                </div>

                {{-- Submit Button Section --}}
                <div class="button-group">
                    <button type="submit" class="btn btn-primary">
                        Actualizar solicitud
                    </button>
                </div>
            </form>
        @else 
            <p>No hay solicitudes disponibles para actualizar.</p>
        @endif
    </div>
</div>
@endsection