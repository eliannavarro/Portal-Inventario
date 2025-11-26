@extends('layouts.app')

@section('title', 'Mi Perfil')

@section('styles')
    @vite('resources/css/users/profile.css')
@endsection

@section('content')

@if (Auth::user()->url_avatar)
    {{-- @dd(Auth::user()->url_avatar) --}}
@endif
<div class="profile-container">
    <!-- Encabezado del perfil: avatar y nombre de usuario -->
    <div class="profile-header">
        <div class="profile-avatar">
            <!-- imagen del avatar del usuario -->
            @if (Auth::user()->url_avatar)
                <img src="{{ Auth::user()->url_avatar }}" alt="Foto de perfil">
            @else
                <img src="{{ asset('img/avatar_usu.png') }}" alt="Foto de perfil">
            @endif
            {{-- <img src="{{ asset('img/avatar_usu.png') }}" alt="Foto de perfil"> --}}
        </div>
        <div class="profile-info">
            <!-- Nombre del usuario autenticado -->
            <h2>{{ Auth::user()->name }}</h2>
            <!-- Nombre de usuario del usuario autenticado -->
            {{-- <p class="username">{{ Auth::user()->username }}</p> --}}
        </div>
        <div class="button-edit-container">
            <button onclick="window.location.href='{{ route('users.edit', $user->id) }}'" class="btn">
                <span class="material-symbols-outlined">edit</span>
            </button>
        </div>
    </div>

    <!-- Sección de mensajes de alerta de éxito -->
    @if(session('success'))
        <div class="alert alert-success">
            <!-- Muestra el mensaje de éxito si existe -->
            {{ session('success') }}
        </div>
    @endif

    <!-- Sección de mensajes de alerta de error -->
    @if(session('error'))
        <div class="alert alert-danger">
            <!-- Muestra el mensaje de error si existe -->
            {{ session('error') }}
        </div>
    @endif

    <!-- Detalles del perfil del suuario -->
    <div class="profile-details">
        <div class="detail-section">
            <h3>Información Personal</h3>
            <!-- Sección para mostrar el nombre del usuario -->
            <div class="detail-item">
                <span class="label">Nombre:</span>
                <span class="value">{{ Auth::user()->name }}</span>
            </div>
            <!-- Sección para mostrar la cédula del usuario -->
            <div class="detail-item">
                <span class="label">Cedula:</span>
                <span class="value">{{ Auth::user()->cedula }}</span>
            </div>
            <div class="detail-item">
                <label class="label" for="departamento">Departamento:</label>
                <span class="value">{{ Auth::user()->departamento->nombre }}</span>
            </div>
            <div class="detail-item">
                <span class="label">Correo:</span>
                <span class="value">{{ Auth::user()->email }}</span>
            </div>

            <div class="detail-item">
                <span class="label">Rol:</span>
                <span class="value">{{ Auth::user()->rol }}</span>
            </div>

            <div class="detail-item">
                <span class="label">Telefono:</span>
                <span class="value">{{ Auth::user()->telefono }}</span>
            </div>

            <div class="detail-item">
                <span class="label">Dirección:</span>
                <span class="value">{{ Auth::user()->direccion }}</span>
            </div>

            <div class="detail-item">
                <span class="label">Ciudad:</span>
                <span class="value">{{ Auth::user()->ciudad }}</span>
            </div>


            <!-- Sección para mostrar la fecha de registro del usuario -->
            <div class="detail-item">
                <span class="label">Fecha de registro:</span>
                <span class="value">{{ Auth::user()->created_at->format('d/m/Y') }}</span>
            </div>


        </div>
    </div>

    <!-- Modal de confirmación para eliminar cuenta -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <!-- titulo de modal -->
            <h3>Confirmar Eliminación</h3>
            <!-- Mensaje de advertencia sobre la acción irreversible -->
            <p>¿Está seguro que desea eliminar su cuenta? Esta acción no se puede deshacer.</p>
            <div class="modal-actions">
                <!-- Formulario para eliminar la cuenta, conun botón para confirmación -->
                <form action="{{ route('users.destroy', Auth::id()) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Sí, eliminar cuenta</button>
                </form>
                <!-- Botón para cerrar le modal y cancelar la eliminaión -->
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancelar</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Función para mostrar el modal de confirmación
    function confirmDelete() {
        document.getElementById('deleteModal').style.display = 'flex';
    }

    // Función para cerrar el modal
    function closeModal() {
        document.getElementById('deleteModal').style.display = 'none';
    }

    // Cerrar modal al hacer clic fuera de él
    window.onclick = function(event) {
        const modal = document.getElementById('deleteModal');
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    }
</script>
@endsection
