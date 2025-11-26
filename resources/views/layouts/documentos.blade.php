@extends('layouts.app')

@section("title", "@yield('subir')")

@section('styles')
    @vite(['resources/css/documentos/documentos.css','resources/js/documentos.js'])
@endsection

@section('content')
<div class="container">
    <h2>Subir @yield('subir')</h2>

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

    <form action="@yield('route')" method="POST" enctype="multipart/form-data" class="loan-request-form">
        @csrf
        <div class="form-section">
            
            <div class="form-group">
                <label for="cedula" class="form-label">Ingrese la cédula del usuario que le cargará el @yield('subir2')</label>
                <input type="text", class="form-control" id="cedula" name="cedula" value="{{ ($user) ? $user->cedula : '' }}" placeholder="Cédula" required>
            </div>

            <div class="button-group">
                <button class="btn btn-primary" id="btnBuscarUser">
                    Buscar usuario
                </button>
            </div>
        </div>

        <div class="form-section">
            <div class="form-group">
                @if ($user->cedula)
                    <table class="requests-table">
                        <thead>
                            <tr>
                                <th>Cédula</th>
                                <th>Nombre</th>
                                <th>Email</th>
                            </tr>
                        </thead>
                        <tbody>
                                <tr>
                                    <td>{{ $user->cedula }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                </tr>
                        </tbody>
                    </table>

                @elseif ($user->notFound)
                    <div class="alert alert-danger">
                        No hay usuario seleccionado
                    </div>
                @endif
            </div>
        </div>
        {{-------------------------------------------------------}}
        
        <div class="form-section">
            <div class="form-group" id="comentario-section">
                <label for="comentario" class="form-label">Si tiene un comentario, escríbalo aquí</label>
                <input type="text", class="form-control" id="comentario" name="comentario" placeholder="Comentario" value="{{old('comentario')}}">
            </div>
            @if ($errors->has('comentario'))
                <div class="alert alert-danger">
                    El comentario no puede exceder los 400 caracteres
                </div>
            @endif
        </div>  
            <div class="form-section">
            <div class="file-upload-container">
                <h4 class="h4-archivos">Subir @yield('subir2')</h4>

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
                Subir @yield('subir2')
            </button>
        </div>
    </form>
</div>
@endsection
