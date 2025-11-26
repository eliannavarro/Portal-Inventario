@extends('layouts.app')

@section('title', 'Editar Usuario')

@section('styles')
    @vite('resources/css/users/edit.css')
@endsection

@section('content')
<div class="user-edit-container">
    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @if (Auth::user()->rol=='administrador')
            <div class="avatar-upload">
                <div class="avatar-preview">
                
                    <img src="{{ $user->url_avatar
                        ?  $user->url_avatar
                        : asset('img/avatar_usu.png') }}"
                        alt="Foto de perfil"
                        id="imagenPrevisualizacion"
                        class="profile-avatar">
                    <div class="avatar-upload-overlay">
                        <label for="foto_perfil" class="upload-icon">
                            <i class="fas fa-camera"></i>
                            <span>Cambiar Foto</span>
                        </label>
                        <input type="file"
                                id="foto_perfil"
                                name="foto_perfil"
                                accept="image/*"
                                class="file-input">
                    </div>
                </div>
                <div>
                    <h2>{{ $user->name }}</h2>
                </div>
            </div>
        @elseif (Auth::user()->rol=='usuario')
            <div class="avatar-upload">
                <div class="avatar-preview">
                    <img src="{{ $user->url_avatar
                        ?  $user->url_avatar
                        : asset('img/avatar_usu.png') }}"
                        alt="Foto de perfil"
                        id="imagenPrevisualizacion"
                        class="profile-avatar">

                    <div class="avatar-upload-overlay">
                        <label for="foto_perfil" class="upload-icon">
                            <i class="fas fa-camera"></i>
                            <span>Cambiar Foto</span>
                        </label>
                        <input type="file"
                                id="foto_perfil"
                                name="foto_perfil"
                                accept="image/*"
                                class="file-input">
                    </div>

                </div>
                <div>
                    <h2>{{ $user->name }}</h2>
                </div>
            </div>
        @endif


        <div class="user-details">
            <h3>Información personal</h3>
            @if (Auth::user()->rol == 'administrador')
                <div class="form-group">
                    <label for="name">Nombre:</label>
                    <input type="text"
                            class="form-control"
                            id="name"
                            name="name"
                            value="{{ old('name', $user->name) }}"
                            >
                </div>
             
                <div class="form-group">
                    <label for="cedula">Cédula:</label>
                    <input type="number"
                            class="form-control"
                            id="cedula"
                            name="cedula"
                            value="{{ old('cedula', $user->cedula) }}"
                            >
                </div>

                
                <div class="form-group">
                    <label for="proveedor_id">Departamento:</label>
                    <select class="form-select" id="departamento_id" name="departamento_id" required>
                        <option value="{{$user->departamento->id}}" {{ old('departamento_id') == $user->departamento->id ? 'selected' : '' }}>
                            {{$user->departamento->nombre}}
                        </option>
                        @foreach ($departamentos as $departamento)
                            <option value="{{$departamento->id}}" {{ old('departamento_id') == $departamento->id ? 'selected' : '' }}>
                                {{$departamento->nombre}}
                            </option>
                        @endforeach
                    </select>
                </div>

            @elseif (Auth::user()->rol=='usuario')
                <div class="form-group">
                    <label for="name">Nombre:</label>
                    <input type="text"
                            class="form-control"
                            id="name"
                            name="name"
                            value="{{ old('name', $user->name) }}"
                            disabled>
                </div>

                <div class="form-group">
                    <label for="cedula">Cédula:</label>
                    <input type="number"
                            class="form-control"
                            id="cedula"
                            name="cedula"
                            value="{{ old('cedula', $user->cedula) }}"
                            disabled>
                </div>
                
                <div class="form-group">
                    <label for="departamento">Departamento:</label>
                    <input type="departamento" class="form-control" id="departamento" name="departamento" value="{{ old('departamento', $user->departamento->nombre) }}" disabled>
                </div>
            @endif

            <div class="form-group">
                <label for="email">Correo Electrónico:</label>
                <input type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        required>
            </div>

            @if (Auth::user()->rol == 'administrador')
                <div class="form-group">
                    <label for="rol">Rol:</label>
                    <select class="form-control" id="rol" name="rol" required>
                        <option value="usuario" {{ old('rol', $user->rol) == 'usuario' ? 'selected' : '' }}>Usuario</option>
                        <option value="administrador" {{ old('rol', $user->rol) == 'administrador' ? 'selected' : '' }}>Administrador</option>
                    </select>
                </div>
            @endif

            <div class="form-group">
                <label for="telefono">Telefono:</label>
                <input type="number"
                        class="form-control"
                        id="telefono"
                        name="telefono"
                        value="{{ old('telefono', $user->telefono) }}"
                        required>
            </div>

            <div class="form-group">
                <label for="direccion">Dirección:</label>
                <input type="text"
                        class="form-control"
                        id="direccion"
                        name="direccion"
                        value="{{ old('direccion', $user->direccion) }}"
                        required>
            </div>

            <div class="form-group">
                <label for="ciudad">Ciudad:</label>
                <input type="text"
                        class="form-control"
                        id="ciudad"
                        name="ciudad"
                        value="{{ old('ciudad', $user->ciudad) }}"
                        required>
            </div>

            <div class="form-group">
                <label for="password">Nueva Contraseña:</label>
                <input type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        placeholder="Dejar en blanco para mantener la actual">
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirmar Nueva Contraseña:</label>
                <input type="password"
                        class="form-control"
                        id="password_confirmation"
                        name="password_confirmation">
            </div>
        </div>

        <div class="action-buttons">
            <button type="button" onclick="window.history.back()" class="btn btn-secondary">Volver</button>
            <button type="submit" class="btn btn-primary">Actualizar Perfil</button>

        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('foto_perfil').addEventListener('change', function(event) {
        console.log('cambio');
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('imagenPrevisualizacion').src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
