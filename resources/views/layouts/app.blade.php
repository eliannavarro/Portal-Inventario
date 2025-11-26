<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('titulo', config('app.name', 'Laravel'))</title>


    <link rel="icon" href="{{ asset('img/FLATICON_RIB.svg') }}" type="image/svg+xml">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />

    {{-- @vite(['resources/sass/app.scss', 'resources/js/app.js']) --}}
    {{-- @vite(['resources/css/layout.css', 'resources/js/app.js','resources/js/sidebar.js','resources/js/notification.js']) --}}
    @vite(['resources/css/layout.css', 'resources/css/notifications.css', 'resources/js/app.js', 'resources/js/sidebar.js', 'resources/js/notification.js'])

    @yield('styles')

</head>

<body class="flex flex-col min-h-screen">
    <!-- Barra Superior -->
    <header class="header">
        <div class="header-left flex items-center w-full md:w-auto justify-between px-3">
            <div class="flex items-center">
                <button id="menu-toggle" class="menu-btn md:hidden">☰</button>
            </div>
        </div>
        <div class="header-right hidden md:flex items-center">
            {{-- imagen --}}
            <div class="md:hidden">
                <a href="{{ route('index') }}">
                    <img src="{{ asset('img/RIB_LOGO_HEADER.png') }}" alt="Logo"
                        class="logo-empresa max-h-10 max-w-full img-responsive">
                </a>
            </div>


            {{-- Notifications sections --}}
            <nav>
                @if (auth()->user()->unreadNotifications->count() > 0)
                    <span class="material-symbols-outlined" id="notification-btn">
                        notifications_unread
                    </span>
                @else
                    <span class="material-symbols-outlined" id="notification-btn">
                        notifications
                    </span>
                @endif


                <div class="notification-container " id="notification-btn-container">
                    <div class="notification-selection">

                        <div class="option active-option" id="unread">NO LEÍDAS</div>

                        <div class="option" id="read">LEÍDAS</div>

                    </div>

                    <div class="notification-list" id="notification-container">

                        @forelse (auth()->user()->unreadNotifications as $notification)
                            <div id="notification_container" data-id="{{ $notification->id }}"
                                data-url="{{ $notification->data['url'] }}"
                                class="notification-item @php
$message = $notification->data['message'];
                                $title = $notification->data['title'];
                                $estado = str_replace("El estado de tu solicitud cambió a ", "", $message);
                                $tipo = str_replace("Se te ha adjuntado un nuevo ", "", $title); @endphp
                            @if ($estado === 'pendiente') notification-pending
                            @elseif($estado === 'aprobada') notification-approved
                            @elseif($estado === 'rechazada') notification-rejected
                            @elseif($estado === 'incompleto') notification-incomplete 
                            @elseif ($tipo == 'certificado' || $tipo == 'volante_pago') documento @endif">

                                <x-notification title="{{ $notification->data['title'] }}"
                                    message="{{ $notification->data['message'] }}"
                                    time="{{ $notification->created_at->format('j F Y H:i:s') }}" />
                            </div>


                        @empty
                            <div class="notifications-empty">
                                <p>No hay notificaciones nuevas.</p>
                            </div>
                        @endforelse
                    </div>


                    {{-- Sección para notificaciones leídas --}}

                    <div class="notification-list unshow" id="read-notifications-container">

                        @forelse (auth()->user()->readNotifications->sortByDesc('read_at') as $notification)
                            <div id="notification_container" data-id="{{ $notification->id }}"
                                data-url="{{ $notification->data['url'] }}"
                                class="notification-item read @php
$message = $notification->data['message'];
                                $title = $notification->data['title'];
                                $estado = str_replace("El estado de tu solicitud cambió a ", "", $message);
                                $tipo = str_replace("Se te ha adjuntado un nuevo ", "", $title); @endphp
                            @if ($estado === 'pendiente') notification-pending
                            @elseif($estado === 'aprobada') notification-approved
                            @elseif($estado === 'rechazada') notification-rejected
                            @elseif($estado === 'incompleto') notification-incomplete
                            @elseif ($tipo === 'certificado' || $tipo === 'volante_pago') documento @endif">


                                <x-notification title="{{ $title }}"
                                    message="{{ $notification->data['message'] }}"
                                    time="{{ $notification->created_at->format('j F Y H:i:s') }}" />
                            </div>

                        @empty
                            <div class="notifications-empty">
                                <p>No tienes notificaciones leídas.</p>
                            </div>
                        @endforelse
                    </div>

                </div>
            </nav>




            <img src="{{ Auth::user()->url_avatar ? Auth::user()->url_avatar : asset('img/avatar_usu.png') }}"
                alt="Perfil de Usuario" class="user-profile" class="user-icon:hover" id="toggleProfileDropdown">
            <!-- Menú desplegable para perfil -->
            <div class="dropdown-menu d-none" id="profile-dropdown">
                <a href="{{ route('users.show', Auth::id()) }}" id="view-profile">
                    {{-- TODO: NO SE VISUALIZAN LOS SUMBOLOS --}}
                    <span class="material-symbols-outlined">person</span>
                    <span class="menu-text">Ver Pérfil</span>
                </a>
                <a href="{{ route('users.favorites', Auth::id()) }}" id="view-favorites">
                    <span class="material-symbols-outlined">favorite</span>
                    <span class="menu-text">Seleccionar Favoritos</span>
                </a>

                <a href="#" id="logout-link">
                    {{-- TODO: NO SE VISUALIZAN LOS SUMBOLOS --}}
                    <span class="material-symbols-outlined">power_settings_new</span>
                    <span class="menu-text">Cerrar Sesión</span>
                </a>

            </div>
        </div>
    </header>

    @auth

        <!-- Contenedor Principal -->
        <div class="main-container flex flex-col md:flex-row flex-grow">
            <!-- Barra Lateral -->
            <nav class="sidebar" id="sidebar">
                <ul class="space-y-2">
                    <li>
                        <a href= "{{ route('index') }}" class = "{{ request()->routeIs('index') ? 'active' : '' }}">
                            <span class="material-symbols-outlined">home</span>
                            <span class="menu-text">Inicio</span>
                        </a>
                    </li>
                    @if (Auth::user()->rol === 'administrador')
                        <li>
                            <a href="{{ route('users.index') }}"
                                class = "{{ request()->routeIs('users.index') ? 'active' : '' }}">
                                <span class="material-symbols-outlined">group</span>
                                <span class="menu-text">Usuarios</span>
                            </a>
                        </li>


                        <li>
                            <a href="{{ route('volante.index', 'upload') }}"
                                class = "{{ request()->routeIs('volante.index') ? 'active' : '' }}">
                                <span class="material-symbols-outlined">description</span>
                                <span class="menu-text">Subir volantes de pago</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('certificados.index', 'upload') }}"
                                class = "{{ request()->routeIs('certificados.index') ? 'active' : '' }}">
                                <span class="material-symbols-outlined">description</span>
                                <span class="menu-text">Subir certificados</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('solicitudes.admin.index') }}"
                                class = "{{ request()->routeIs('solicitudes.admin.index') ? 'active' : '' }}">
                                <span class="material-symbols-outlined">other_admission</span>
                                <span class="menu-text">Solicitudes Empleados</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('inventarios.index') }}"
                                class="{{ request()->routeIs('inventarios.index') ? 'active' : '' }}">
                                <span class="material-symbols-outlined">inventory_2</span>
                                <span class="menu-text">Inventarios</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('pdf.generate') }}"
                                class="{{ request()->routeIs('pdf.generate') ? 'active' : '' }}">
                                <span class="material-symbols-outlined">inventory_2</span>
                                <span class="menu-text">Inventarios</span>
                            </a>
                        </li>


                        @if (Auth::user()->departamento_id == 4)
                            <li>
                                <a href="{{ route('transporte.index', 'upload') }}"
                                    class = "{{ request()->routeIs('transporte.index') ? 'active' : '' }}">
                                    <span class="material-symbols-outlined">upload_file</span>
                                    <span class="menu-text">Transporte</span>
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('documentos.modificados') }}"
                                    class="{{ request()->routeIs('documentos.modificados') ? 'active' : '' }}">
                                    <span class="material-symbols-outlined">upload_file</span>
                                    <span class="menu-text">Transporte Modificados</span>
                                </a>
                            </li>
                        @endif
                    @else
                        <li>
                            <a href="{{ route('prestamo.show') }}"
                                class = "{{ request()->routeIs('prestamo.show') ? 'active' : '' }}">
                                <span class="material-symbols-outlined">local_atm</span>
                                <span class="menu-text">Préstamos</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('documentos.index') }}"
                                class = "{{ request()->routeIs('documentos.index') ? 'active' : '' }}">
                                <span class="material-symbols-outlined">universal_currency</span>
                                <span class="menu-text">Tus documentos</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('auxLente.show') }}"
                                class = "{{ request()->routeIs('auxLente.show') ? 'active' : '' }}">
                                <span class="material-symbols-outlined">eyeglasses</span>
                                <span class="menu-text">Auxilio de lentes</span>
                            </a>
                        </li>


                        <li>
                            <a href="{{ route('solicitudes.create') }}"
                                class="{{ request()->routeIs('solicitudes.create') ? 'active' : '' }}">
                                <span class="material-symbols-outlined">assignment_add</span>
                                <span class="menu-text">Solicitud de afiliación</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('especificas.index') }}"
                                class="{{ request()->routeIs('especificas.index') ? 'active' : '' }}">
                                <span class="material-symbols-outlined"> rate_review </span>
                                <span class="menu-text">Solicitudes Especificas</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('solicitudes.index') }}"
                                class = "{{ request()->routeIs('solicitudes.index') ? 'active' : '' }}">
                                <span class="material-symbols-outlined">other_admission</span>
                                <span class="menu-text">Solicitudes</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('transporte.usuario.index', ['id' => Auth::user()->cedula]) }}"
                                class="{{ request()->routeIs('transporte.usuario.index') ? 'active' : '' }}">
                                <span class="material-symbols-outlined">upload_file</span>
                                <span class="menu-text">Transporte Usuario</span>
                            </a>
                        </li>
                    @endif
                </ul>
            </nav>

            <!-- Contenido Principal -->
            <div class="content flex-grow p-4 fade-in" id="container-layout">
                @yield('content')
            </div>
        </div>

    @endauth
    <!-- Contenido principal -->

    <!-- Footer -->
    <footer class="bg-gray-800 text-white text-center p-2 flex-shrink-0">
        <p>@RIB LOGISTICAS S.A.S - TODOS LOS DERECHOS RESERVADOS</p>
    </footer>


    <!-- Scripts -->
    @yield('scripts')

    {{-- CERRAR SESIÓN --}}
    <script>
        window.logoutConfig = {
            url: "{{ route('logout') }}",
            csrfToken: "{{ csrf_token() }}"
        };
    </script>

</body>

</html>
