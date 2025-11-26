@extends('layouts.app')

@section('title', 'Solicitud de Préstamo')

@section('styles')
    @vite('resources/css/lentes/auxLentes.css')
@endsection

@section('content')
    <div class="container">
        <h2>Solicitud de auxilio de lentes</h2>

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

        <form action="{{ route('auxLente.store') }}" method="POST" enctype="multipart/form-data" class="loan-request-form">
            @csrf
            <input type="hidden" name="tipo_solicitud" value="auxilio_de_lentes">


            {{-- Aux Category Section --}}
            <input type="hidden" name="categoria" value="auxilio_de_lentes">
            

            {{-- File Upload Section --}}
            <div class="form-section">
                <div class="file-upload-container">
                    <h4 class="h4-archivos">Archivo Requerido</h4>

                    <div class="file-input-wrapper">
                        <input
                            type="file"
                            class="file-input"
                            name="archivos[]"
                            id="archivos"
                            multiple
                            accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                            required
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
                    Enviar Solicitud
                </button>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const fileInput = document.getElementById('archivos');
            const fileNamesDisplay = document.getElementById('file-names');

            fileInput.addEventListener('change', function() {
                const fileNames = Array.from(this.files)
                    .map(file => file.name)
                    .join(', ');

                fileNamesDisplay.textContent = fileNames
                    ? fileNames
                    : 'No se ha seleccionado ningún archivo';
            });
        });
    </script>
@endsection
