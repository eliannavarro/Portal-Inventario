@extends('layouts.app')

@section('titulo', 'Solicitudes de Empleados')

@section('styles')
    @vite(['resources/css/solicitudes/solicitudes_lista_admin.css', 'resources/css/layout.css'])
@endsection

@section('content')
    @php
        $categoriaArchivosCaja = [
            'hijo_menor_18' => 'Hijos(s) menor de 18 años',
            'hijo_18_25' => 'Hijo(s) entre 18 y 25 años',
            'conyuge' => 'Cónyuge',
            'padres' => 'Padres',
            'prestamo_libranza' => 'Préstamo por libranza',
            'prestamo_corporativo_rib' => 'Préstamo corporativo RIB',
            'prestamo_corporativo_tic_primas' => 'Préstamo corporativo TIC Prima',
            'prestamo_corporativo_rib_sueldo' => 'Préstamo corporativo RIB Sueldo',
            'prestamo_corporativo_tic_sueldo' => 'Préstamo corporativo TIC Sueldo',
            'auxilio_de_lentes' => 'Auxilio de lentes',
            'recursos_humanos' => 'RRHH',
            'compras' => 'Compras',
            'tecnologia_soporte' => 'Tecnología y Soporte',
            'finanzas_contabilidad' => 'Finanzas y Contabilidad',
        ];

        $tipoSolicitud = [
            'prestamo' => 'Préstamo',
            'eps' => 'Afiliación a EPS',
            'caja_compensacion' => 'Afiliación a caja de compensación',
            'auxilio_de_lentes' => 'Auxilio de lentes',
            'especifica' => 'Especifica',
            'vacaciones_y_permisos' => 'Vacaciones Permisos',
            'certificaciones_laborales' => 'Certificaciones Laborales',
            'actualizacion_datos_personales' => 'Actu. Datos Personales',
            'descargos_o_quejas_laborales' => 'Descargos/Quejas laborales',
            'solicitudes_contratacion_o_despido' => 'Solicitudes Contratacion/Despido',
            'mantenimiento_instalaciones' => 'Mantenimiento de Instalaciones',
            'solicitud_insumos_papeleria' => 'Solicitud Insumos Papeleria',
            'transporte_corporativo' => 'Transporte Corporativo',
            'seguridad_higiene' => 'Seguridad - Higiene',
            'infraestructura_mobiliario' => 'Infraestructura Mobiliario',
            'soporte_equipos_software' => 'Soporte Equipos Software',
            'accesos_plataformas_sistemas' => 'Acceso Plataformas Sistemas',
            'configuracion_correos_electronicos' => 'Configuración Correos Electronicos',
            'reporte_fallas_tecnicas' => 'Reporte Fallas Tecnicas',
            'solicitud_licencias_software' => 'Solicitud Licencias Software',
            'reembolsos_viaticos' => 'Reembolsos Viaticos',
            'pagos_facturacion' => 'Pagos Facturación',
            'solicitud_anticipos' => 'Solicitud Anticipos',
            'consultas_nomina_descuentos' => 'Consultas Nomina Descuentos',
            'reportes_gastos' => 'Reporte Gastos',
            'anticipo_arriendo_moto' => 'Anticipo Arriendo Moto',
            'solicitud_prestamo' => 'Solicitud Préstamo',
            'anticipo_sueldo' => 'Anticipo Sueldo',
            'anticipo_prima' => 'Anticipo Prima',
        ];
    @endphp

    <div class="container">
        <h2>SOLICITUDES DE EMPLEADOS</h2>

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
        
        <!-- Formulario de filtros -->
        <form class="filter-form" method="GET" action="{{ route('solicitudes.filtrar') }}">
            {{-- @csrf --}}
            <div class="media">
                <div class="form-group">
                    <input type="text" name="codigo" id="codigo" value="{{ request('codigo') }}"
                        placeholder="Codigo...">
                </div>
                <div class="form-group">
                    <input type="text" name="nombre" id="nombre" value="{{ request('nombre') }}"
                        placeholder="Nombre...">
                </div>

                <div class="form-group">
                    <select name="tipo" id="tipo">
                        <option value="">Tipo...</option>
                        @foreach ($tipoSolicitud as $key => $value)
                            <option value="{{ $key }}" {{ request('tipo') == $key ? 'selected' : '' }}>
                                {{ $value }} </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="media">
                <div class="form-group">
                    <select name="categoria" id="categoria">
                        <option value="">Categoría...</option>

                        @foreach ($categoriaArchivosCaja as $key => $value)
                            <option value="{{ $key }}" {{ request('categoria') == $key ? 'selected' : '' }}>
                                {{ $value }} </option>
                        @endforeach

                    </select>
                </div>

                <div class="form-group">
                    <select name="estado" id="estado">
                        <option value="">Estado...</option>
                        <option value="pendiente" {{ request('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente
                        </option>
                        <option value="aprobada" {{ request('estado') == 'aprobada' ? 'selected' : '' }}>Aprobada
                        </option>
                        <option value="rechazada" {{ request('estado') == 'rechazada' ? 'selected' : '' }}>Rechazada
                        </option>
                        <option value="incompleto" {{ request('estado') == 'incompleto' ? 'selected' : '' }}>Incompleto
                        </option>
                    </select>
                </div>
            </div>

            {{-- <div class="form-group"> --}}
            <button type="submit" class="btn btn-primary">Filtrar</button>
            {{-- </div> --}}
        </form>

        <div class="table-container">
            <table class="requests-table">
                <thead>
                    <tr>
                        <th>Codigo</th>
                        <th>Usuario</th>
                        <th>Tipo</th>
                        <th>Categoría</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($solicitudes as $solicitud)
                        <tr>
                            <td>
                                <a
                                    href="{{ route('solicitudes.history.show', ['solicitud_codigo' => $solicitud->codigo]) }}">
                                    <strong>{{ $solicitud->codigo }}</strong>
                                </a>
                            </td>
                            <td><label class="label-table-movil">Usuario: </label>{{ $solicitud->usuario->name }}</td>
                            <td><label class="label-table-movil">Tipo:
                                </label>{{ $tipoSolicitud[$solicitud->tipo] ?? 'Categoría desconocida' }}</td>
                            <td><label class="label-table-movil">Categoría:
                                </label>{{ $categoriaArchivosCaja[$solicitud->categoria] ?? 'Categoría desconocida' }}
                            </td>
                            <td><label class="label-table-movil">Estado: </label>
                                <span
                                    class="request-status
                                @if ($solicitud->estado === 'pendiente') status-pending
                                @elseif($solicitud->estado === 'aprobada') status-approved
                                @elseif($solicitud->estado === 'rechazada') status-rejected
                                @elseif($solicitud->estado === 'incompleto') status-incomplete @endif">
                                    {{ ucfirst($solicitud->estado) }}
                                </span>
                            </td>
                            <td><label class="label-table-movil">Fecha:
                                </label>{{ $solicitud->created_at->format('d/m/Y - H:i') }}</td>
                            <td>
                                <button class="btn btn-primary" onclick="openModal({{ $solicitud->id }})">
                                    Detalles
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Overlay -->
    <div id="modalOverlay" class="modal-overlay">
        <div class="modal-container">
            <div class="modal-header">
                <h3 class="modal-h3">Detalles de la Solicitud</h3>
                {{-- contenedor para el codigo --}}
                <span id="modalCodigoHeader" class="modal-codigo"></span>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <div id="modalContent" class="modal-body">
                <form id="updateSolicitudForm" method="POST" action="{{ route('solicitudes.update', ':id') }}"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Información General -->
                    <div class="modal-section">
                        <p><strong>Tipo:</strong> <span id="solicitudTipo"></span></p>
                        <p><strong>Categoría:</strong> <span id="solicitudCategoria"></span></p>
                        <p><strong>Estado actual:</strong> <span id="solicitudEstado"></span></p>
                    </div>

                    <!-- Archivos Adjuntos -->
                    <div class="modal-section">
                        <p><strong>Archivos Adjuntos:</strong></p>
                        <ul id="archivosAdjuntos" class="archivo-lista">
                            <li>
                                <span class="file-text">nombre_del_archivo.pdf </span>
                                <a href="#" class="file-link" target="_blank">Descargar</a>
                            </li>
                            <li>
                                <span class="file-text">documento.docx</span>
                                <a href="#" class="file-link" target="_blank">Descargar</a>
                            </li>
                        </ul>
                    </div>

                    <!-- Adjuntar Archivo -->
                    <div class="modal-section">
                        <p id="adjuntarArchivo"><strong>Adjuntar Archivo:</strong></p>
                        <input type="file" name="archivo" id="archivo" class="custom-file-input" />
                    </div>

                    <!-- Comentarios -->
                    <div class="modal-section">
                        <p><strong>Comentarios</strong></p>
                        <textarea id="comentarios" name="comentarios" rows="4" class="custom-textarea"
                            placeholder="Escriba aquí sus comentarios..."></textarea>
                    </div>


                    <!-- Botones de Acción -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-pending"
                            onclick="updateSolicitud('pendiente')">Pendiente</button>
                        <button type="button" class="btn btn-alert"
                            onclick="updateSolicitud('incompleto')">Incompleto</button>
                        <button type="button" class="btn btn-danger"
                            onclick="updateSolicitud('rechazada')">Rechazar</button>
                        <button type="button" class="btn btn-success"
                            onclick="updateSolicitud('aprobada')">Aprobar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script>
        function openModal(solicitudId) {
            const solicitudes = @json($solicitudes);
            const categoriaArchivosCaja = @json($categoriaArchivosCaja);
            const tipoSolicitud = @json($tipoSolicitud);
            const solicitud = solicitudes.find(s => s.id === solicitudId);

            if (solicitud) {
                // Mostrar el código en el contenedor #modalCodigoHeader
                const modalCodigoHeader = document.getElementById('modalCodigoHeader');
                modalCodigoHeader.innerHTML = `<strong>${solicitud.codigo}</strong>`;

                // Mensajes personalizados
                const tipo = tipoSolicitud[solicitud.tipo] || 'Tipo desconocido';
                const categoria = categoriaArchivosCaja[solicitud.categoria] || 'Categoría desconocida';
                const estado = solicitud.estado.charAt(0).toUpperCase() + solicitud.estado.slice(1);
                document.getElementById('solicitudTipo').innerText = tipo;
                document.getElementById('solicitudCategoria').innerText = categoria;
                document.getElementById('solicitudEstado').innerText = estado;

                document.getElementById('comentarios').value = solicitud.comentarios || '';


                const archivosAdjuntos = document.getElementById('archivosAdjuntos');
                archivosAdjuntos.innerHTML = '';

                if (solicitud.archivos && solicitud.archivos.length > 0) {
                    solicitud.archivos.forEach(archivo => {
                        const li = document.createElement('li');
                        li.innerHTML = `
                            ${archivo.nombre_archivo}
                            <a href="${archivo.ruta_descarga}" target="_blank" class="file-link">Descargar archivo</a>
                        `;
                        archivosAdjuntos.appendChild(li);
                        const parrafo = document.getElementById('adjuntarArchivo');
                        parrafo.innerHTML = `<strong>Adjuntar Archivo:</strong>`;
                    });
                } else {
                    const noFilesMessage = document.createElement('li');
                    noFilesMessage.textContent = 'No hay archivos asociados a esta solicitud.';
                    archivosAdjuntos.appendChild(noFilesMessage);
                }



                // Ruta dinámica para el formulario
                const form = document.getElementById('updateSolicitudForm');
                form.action = `/solicitudes/${solicitud.id}`;
                document.getElementById('modalOverlay').style.display = 'flex';
            }
        }

        function updateSolicitud(estado) {
            const form = document.getElementById('updateSolicitudForm');
            const formData = new FormData(form);

            // Agregar el estado al formData
            formData.append('estado', estado);

            fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                })
                .then(response => response.json())
                .then(data => {
                    alert(data.message);

                    // Actualizar el estado en la vista sin recargar la página
                    const solicitudId = form.action.split('/').pop();
                    const solicitud = @json($solicitudes).find(s => s.id == solicitudId);
                    if (solicitud) {
                        solicitud.estado = estado;
                        document.getElementById('solicitudEstado').innerText = estado.charAt(0).toUpperCase() + estado.slice(1);
                    }

                    closeModal();
                    location.reload();
                })
                .catch(error => console.error('Error:', error));
        }

        function closeModal() {
            document.getElementById('modalOverlay').style.display = 'none';
        }
    </script>
@endsection
