@extends('layouts.app')

@section('title', 'Solicitud Especifica')

@section('styles')
    @vite('resources/css/especificas/especifica.css')
@endsection

@section('content')
@php
    $tiposPorCategoria = [
        'recursos_humanos' => [
            "vacaciones_y_permisos",
            "certificaciones_laborales",
            "actualizacion_datos_personales",
            "descargos_o_quejas_laborales",
            "solicitudes_contratacion_o_despido"
        ],
        'compras' => [
            "mantenimiento_instalaciones",
            "solicitud_insumos_papeleria",
            "transporte_corporativo",
            "seguridad_higiene",
            "infraestructura_mobiliario"
        ],
        'tecnologia_soporte' => [
            "soporte_equipos_software",
            "accesos_plataformas_sistemas",
            "configuracion_correos_electronicos",
            "reporte_fallas_tecnicas",
            "solicitud_licencias_software"
        ],
        'finanzas_contabilidad' => [
            "reembolsos_viaticos",
            "pagos_facturacion",
            "solicitud_anticipos",
            "consultas_nomina_descuentos",
            "reportes_gastos"
        ]
    ];
@endphp

<div id="container-padre">
    <div class="container">
        <h2>Solicitudes Especificas</h2>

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

        <form action="{{ route('especificas.store') }}" method="POST" enctype="multipart/form-data" class="loan-request-form">
            @csrf

            <!-- Categoría -->
            <div class="form-group">
                <label for="categoria">Seleccione una categoría</label>
                <select class="form-select" id="categoria" name="categoria" required>
                    <option value="">Seleccione...</option>
                    <option value="recursos_humanos">Recursos Humanos</option>
                    <option value="compras">Compras</option>
                    <option value="tecnologia_soporte">Soporte y Tecnología</option>
                    <option value="finanzas_contabilidad">Finanzas y Contabilidad</option>
                </select>
            </div>

            <!-- Tipos -->
            <div class="form-group" id="tipos-section" style="display: none;">
                <h4 for="tipo_solicitud">Seleccione el tipo</h4>
                <select class="form-select" id="tipo_solicitud" name="tipo_solicitud" required>
                    <option value="">Seleccione un tipo...</option>
                </select>
            </div>

            <div class="form-group" id="mensaje">
                <h4 for="comentarios">Escriba su solicitud</h4>

                <textarea 
                    name="comentarios"
                    id="comentarios"
                    class="comentarios"
                    placeholder="Escribe tu respuesta aquí..."
                    rows="4"
                    required
                ></textarea>
            </div>

            <div class="button-group">
                <button type="submit" class="btn btn-primary">
                    Enviar Solicitud
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Convertir el array PHP a un objeto JavaScript
const tiposPorCategoria = {!! json_encode($tiposPorCategoria) !!};

// Obtener los elementos necesarios
const categoriaSelect = document.getElementById('categoria');
const tiposSection = document.getElementById('tipos-section');
const tipoSelect = document.getElementById('tipo_solicitud');

document.getElementById('categoria').addEventListener('change', function () {
    console.log('Categoría seleccionada:', this.value); // Verificar en la consola
    // Obtener la categoría seleccionada
    const categoriaSeleccionada = this.value;

    // Limpiar el select de los tipos
    tipoSelect.innerHTML = '<option value="">Seleccione un tipo...</option>';

    // Mostrar u ocultar la sección de tipos según la categoría seleccionada
    if (categoriaSeleccionada) {
        tiposSection.style.display = 'block'; // Mostrar la sección de tipos

        // Si se seleccionó una categoría válida, llenar el select con los tipos correspondientes
        if (categoriaSeleccionada && tiposPorCategoria[categoriaSeleccionada]) {
            console.log('Tipos para la categoría:', tiposPorCategoria[categoriaSeleccionada]);
            tiposPorCategoria[categoriaSeleccionada].forEach(tipo => {
                const option = document.createElement('option');
                option.value = tipo;
                option.textContent = tipo.replace(/_/g, ' '); // mostrar con espacios
                tipoSelect.appendChild(option);
            });
        }
    } else {
        tiposSection.style.display = 'none';
    }
});
</script>
@endsection