@extends('layouts.app')

@section('title', 'Solicitud de Préstamo')

@section('styles')
    @vite('resources/css/solicitudes/solicitudes_lista.css')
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
            'auxilio_de_lentes'     => 'Auxilio de lentes',
            'recursos_humanos'      => 'RRHH',
            'compras'               => 'Compras',
            'tecnologia_soporte'    => 'Tecnología y Soporte',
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
    <h2>TUS SOLICITUDES</h2>
    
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

    <div class="table-container">
        <table class="requests-table">
            <thead>
                <tr>
                    <th>Codigo</th>
                    <th>Tipo</th>
                    <th>Categoría</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                    <th>Respondió</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($solicitudes as $solicitud)
                    <tr>
                        <td>
                            <a href="{{ route('solicitudes.history.show', ['solicitud_codigo' => $solicitud->codigo]) }}">
                                <strong>{{ $solicitud->codigo }}</strong>
                            </a>
                        </td>
                        <td>{{ $tipoSolicitud[$solicitud->tipo] ?? 'Categoría desconocida' }}</td>
                        <td>{{ $categoriaArchivosCaja[$solicitud->categoria] ?? 'Categoría desconocida' }}</td>
                        <td>
                            <span
                            class="request-status
                            @if ($solicitud->estado === 'pendiente') status-pending
                            @elseif($solicitud->estado === 'aprobada') status-approved
                            @elseif($solicitud->estado === 'rechazada') status-rejected
                            @elseif($solicitud->estado === 'incompleto') status-incomplete @endif">
                            {{ ucfirst($solicitud->estado) }}
                            </span>
                        </td>
                        <td>{{ $solicitud->created_at->format('d/m/Y') }}</td>
                        <td>
                            @if ($solicitud->respondeBy)
                                {{ $solicitud->respondeBy->name }}
                            @else
                                Sin responder
                            @endif
                        </td>

                        <td id="botones">
                            <button class="btn btn-primary" onclick="openModal({{ $solicitud->id }})">
                                Detalles
                            </button>
                            @if ($solicitud->estado === 'pendiente' || $solicitud->estado === 'incompleto')
                                <button class="btn btn-primary" id="editar" onclick="window.location='soli/{{ $solicitud->codigo }}' ">
                                    <svg class="svg" viewBox="0 0 512 512">
                                        <path d="M410.3 231l11.3-11.3-33.9-33.9-62.1-62.1L291.7 89.8l-11.3 11.3-22.6 22.6L58.6 322.9c-10.4 10.4-18 23.3-22.2 37.4L1 480.7c-2.5 8.4-.2 17.5 6.1 23.7s15.3 8.5 23.7 6.1l120.3-35.4c14.1-4.2 27-11.8 37.4-22.2L387.7 253.7 410.3 231zM160 399.4l-9.1 22.7c-4 3.1-8.5 5.4-13.3 6.9L59.4 452l23-78.1c1.4-4.9 3.8-9.4 6.9-13.3l22.7-9.1v32c0 8.8 7.2 16 16 16h32zM362.7 18.7L348.3 33.2 325.7 55.8 314.3 67.1l33.9 33.9 62.1 62.1 33.9 33.9 11.3-11.3 22.6-22.6 14.5-14.5c25-25 25-65.5 0-90.5L453.3 18.7c-25-25-65.5-25-90.5 0zm-47.4 168l-144 144c-6.2 6.2-16.4 6.2-22.6 0s-6.2-16.4 0-22.6l144-144c6.2-6.2 16.4-6.2 22.6 0s6.2 16.4 0 22.6z"></path>
                                    </svg>
                                </button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <!-- Enlaces de paginación -->
    <div class="pagination-links">
        {{ $solicitudes->links('pagination::bootstrap-4') }}
    </div>
</div>

    <!-- Modal Overlay -->
    <div id="modalOverlay" class="modal-overlay">
        <div class="modal-container">
            <div class="modal-header">
                <h3 class="modal-h3">Detalles de la Solicitud</h3>
                <span id="modalCodigoHeader" class="modal-codigo"></span>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <div id="modalContent" class="modal-body">
                <p><strong>Tipo:</strong> <span id="solicitudTipo"></span></p>
                <p><strong>Categoría:</strong> <span id="solicitudCategoria"></span></p>
                <p><strong>Estado:</strong> <span id="solicitudEstado"></span></p>
                <h4>Archivos Adjuntos:</h4>
                <ul id="archivosAdjuntos"></ul>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
    // Delegado de eventos para manejar clics en botones "Detalles"
    document.body.addEventListener('click', function (event) {
        const button = event.target.closest('.detalles-btn'); // Buscar el botón "Detalles"
        if (button) {
            const solicitudId = button.getAttribute('data-solicitud-id'); // Obtener el ID de la solicitud
            openModal(solicitudId); // Abrir el modal con el ID
        }
    });
});

    // Pasar los datos de $tipoSolicitud y $categoriaArchivosCaja al script
    const categoriaArchivosCaja = @json($categoriaArchivosCaja);
    const tipoSolicitud = @json($tipoSolicitud);

    function openModal(solicitudId) {
    const solicitudes = @json($solicitudes);
    const categoriaArchivosCaja = @json($categoriaArchivosCaja);
    const tipoSolicitud = @json($tipoSolicitud);

    // Acceder al objeto paginado
    const solicitud = solicitudes.data.find(s => s.id === solicitudId); // Buscar la solicitud por ID

    if (!solicitud) {
        console.error('Solicitud no encontrada');
        return;
    }

    // Mostrar el código en el contenedor #modalCodigoHeader
    const modalCodigoHeader = document.getElementById('modalCodigoHeader');
    modalCodigoHeader.innerHTML = `<strong>${solicitud.codigo}</strong>`;

    // Mensajes personalizados
    const tipo = tipoSolicitud[solicitud.tipo] || 'Tipo desconocido';
    const categoria = categoriaArchivosCaja[solicitud.categoria] || 'Categoría desconocida';
    const estado = solicitud.estado.charAt(0).toUpperCase() + solicitud.estado.slice(1);

    // Insertar los datos en el modal
    document.getElementById('solicitudTipo').innerText = tipo;
    document.getElementById('solicitudCategoria').innerText = categoria;
    document.getElementById('solicitudEstado').innerText = estado;

    // Mostrar archivos adjuntos
    const archivosAdjuntos = document.getElementById('archivosAdjuntos');
    archivosAdjuntos.innerHTML = ''; // Limpiar contenido previo
    if (solicitud.archivos && solicitud.archivos.length > 0) {
        solicitud.archivos.forEach(archivo => {
            const li = document.createElement('li');
            li.innerHTML = `
                ${archivo.nombre_archivo}
                <a href="${archivo.ruta_descarga}" target="_blank" class="file-link">Descargar archivo</a>
            `;
            archivosAdjuntos.appendChild(li);
        });
    } else {
        const noFilesMessage = document.createElement('li');
        noFilesMessage.textContent = 'No hay archivos asociados a esta solicitud.';
        archivosAdjuntos.appendChild(noFilesMessage);
    }

    // Mostrar el modal
    document.getElementById('modalOverlay').style.display = 'flex';
}

    function closeModal() {
        document.getElementById('modalOverlay').style.display = 'none';
    }
</script>

@endsection
