<!-- resources/views/solicitudes/history.blade.php -->
@extends('layouts.app')

@section('title', 'Historial de solicitud')

@section('styles')
    @vite(['resources/css/solicitudes/history.css'])
@endsection

@section('content')

    @if(Auth()->user()->rol=='administrador')
        <div class="form-group mt-4">
            <a href="{{ route('solicitudes.admin.index') }}" class="btn btn-secondary">Volver atrás</a>
        </div>
    @else
        <div class="form-group mt-4">
            <a href="{{ route('solicitudes.index') }}" class="btn btn-secondary">Volver atrás</a>
        </div>
    @endif
    
    <div class="ticket-container">
        <div class="ticket-header">
            <h1 class="ticket-title">#{{$solicitud->codigo}} - {{ucfirst(str_replace('_', ' ', $solicitud->tipo))}}</h1>
            <div class="ticket-meta">
                <div class="meta-item">
                    <div class="meta-label">Estado Actual</div>
                        <span
                        class="status-badge request-status
                            @if ($solicitud->estado === 'pendiente') status-pending
                            @elseif($solicitud->estado === 'aprobada') status-approved
                            @elseif($solicitud->estado === 'rechazada') status-rejected
                            @elseif($solicitud->estado === 'incompleto') status-incomplete @endif">
                        {{ ucfirst($solicitud->estado) }}
                        </span>
                </div> 
                <div class="meta-item">
                    <div class="meta-label">Creado por</div>
                    {{$solicitud->usuario->name}}
                </div>
                <div class="meta-item">
                    <div class="meta-label">Fecha de Creación</div>
                    {{$solicitud->created_at}}
                </div>
                <div class="meta-item">
                    <div class="meta-label">Última Actualización</div>
                    {{$solicitud->updated_at}}
                </div>
            </div>
        </div>


        <!--Timeline -->

        <div class="timeline">
            @foreach ($historial as $index => $registro)
                <div class="timeline-item">
                    <div class="history-card">
                        <div class="history-card-header">
                            <div class="user-info">
                                <div class="user-avatar">
                                    <img src="{{ 
                                    ($registro->usuario->url_avatar)
                                    ? $registro->usuario->url_avatar 
                                    : asset('img/avatar_usu.png') }}" alt="Perfil de Usuario"
                                    class="user-profile" id="toggleProfileDropdown">
                                </div>
                                <div>
                                    <strong>{{$registro->usuario->name}} {{($registro->usuario->rol === 'administrador') ? '(Administrador)' : ''}}  </strong>
                                    <div class="timestamp">
                                        {{$registro->created_at}}
                                    </div>
                                </div>
                            </div>
                            {{-- <pre>{{ print_r($registro->toArray(), true) }}</pre> --}}
                            <span
                            class="status-badge request-status
                                @if ($registro->estado === 'pendiente') status-pending
                                @elseif($registro->estado === 'aprobada') status-approved
                                @elseif($registro->estado === 'rechazada') status-rejected
                                @elseif($registro->estado === 'incompleto') status-incomplete @endif">
                            {{ ucfirst($registro->estado) }}
                            </span>
                        </div>

                        <!-- Archivos Adjuntos -->
                        @if ($registro->archivos->isNotEmpty())
                            <div class="files-section">
                                <h4>Archivos Adjuntos</h4>
                                <div class="file-list">
                                    @foreach($registro->archivos as $archivo)
                                        <div class="file-item">
                                            <i class="fas fa-file"><span class="material-symbols-outlined">file_png</span></i>
                                            <a href="{{$archivo->ruta_descarga}}" class="link">
                                                <i class="fas fa-download">{{$archivo->nombre_archivo}}</i>
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if ($registro->comentarios)
                            <div class="comments-section">
                                <h4>Comentarios</h4>
                                <div class="comment">
                                    {{ucfirst($registro->comentarios)}}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection

@section('scripts')
    
@endsection