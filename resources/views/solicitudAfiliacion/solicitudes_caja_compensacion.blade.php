@extends('layouts.app')

@section('styles')
    @vite('resources/css/solicitudes/solicitudes_caja_compensacion.css')
@endsection

@section('content')
<div class="container">
    <h2>INCLUSIÓN A LA CAJA DE COMPENSACIÓN</h2>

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

    <div class="requirements-section">
        <h3>REQUISITOS PARA LA AFILIACIÓN DE BENEFICIARIOS</h3>
        <div class="requirements-list">
            <!-- Requisitos categorizados -->
            <div class="requirement-category">
                <h4>Para hijos (Menores de 18 años)</h4>
                <ul>
                    <li>Registro Civil</li>
                    <li>Tarjeta Identidad</li>
                    <li>Certificado Escolar (12 años)</li>
                </ul>
            </div>
            <div class="requirement-category">
                <h4>Para hijos (Entre 18 y 25 años)</h4>
                <ul>
                    <li>Registro Civil</li>
                    <li>Cédula de Ciudadanía</li>
                    <li>Certificado de estudio</li>
                </ul>
            </div>
            <div class="requirement-category">
                <h4>Para cónyuge</h4>
                <ul>
                    <li>Acta de Matrimonio (Casados)</li>
                    <li>Acta de Convivencia Notariada (Unión Libre)</li>
                    <li>Declaración Juramentada</li>
                    <li>Cédula de la pareja</li>
                </ul>
            </div>
            <div class="requirement-category">
                <h4>Para padres (Mayores de 60 años)</h4>
                <ul>
                    <li>Registro Civil</li>
                    <li>Cédula de los padres</li>
                    <li>Certificado de EPS</li>
                    <li>Declaración Juramentada</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Formulario -->
    <form action="{{ route('solicitudes.store') }}" method="POST" enctype="multipart/form-data" class="form">
        @csrf

        <input type="hidden" name="tipo_solicitud" value="caja_compensacion">

        <!-- Categoría -->
        <div class="form-group">
            <label for="categoria">Seleccione una categoría</label>
            <select class="form-select" id="categoria" name="categoria" required>
                <option value="">Seleccione...</option>
                <option value="hijo_menor_18">Hijos (Menores de 18 años)</option>
                <option value="hijo_18_25">Hijos (Entre 18 y 25 años)</option>
                <option value="conyuge">Cónyuge</option>
                <option value="padres">Padres</option>
            </select>
        </div>

        <!-- Archivos dinámicos -->
        <div id="archivos-container" class="mb-3">
            <h4 class="h4-archivos" id="archivos-titulo" style="display: none;">Archivos Requeridos</h4>
            <div id="archivos-inputs">
                <!-- Aquí se generarán los inputs dinámicamente -->
            </div>
        </div>

        <!-- Botón de Enviar -->
        <div class="btn-container">
            <button type="submit" class="btn btn-primary" id="submit-btn" style="display: none;">Enviar
                Solicitud</button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
    <script>
        const categoriaArchivosCaja = {
            hijo_menor_18: [{
                    tipo: 'registro_civil',
                    label: 'Registro Civil del menor'
                },
                {
                    tipo: 'tarjeta_identidad',
                    label: 'Tarjeta de Identidad del menor'
                },
                {
                    tipo: 'certificado_escolar',
                    label: 'Certificado Escolar actualizado'
                }
            ],
            hijo_18_25: [{
                    tipo: 'registro_civil',
                    label: 'Registro Civil'
                },
                {
                    tipo: 'cedula_ciudadania',
                    label: 'Cédula de ciudadanía'
                },
                {
                    tipo: 'certificado_estudios',
                    label: 'Certificado de estudios'
                }
            ],
            conyuge: [{
                    tipo: 'acta_matrimonio',
                    label: 'Acta de Matrimonio'
                },
                {
                    tipo: 'acta_convivencia_notariada',
                    label: 'Acta de Convivencia Notariada'
                },
                {
                    tipo: 'declaracion_juramentada',
                    label: 'Declaración Juramentada'
                },
                {
                    tipo: 'cedula_ciudadania',
                    label: 'Cédula de ciudadanía del cónyuge'
                }
            ],
            padres: [{
                    tipo: 'registro_civil',
                    label: 'Registro Civil del solicitante'
                },
                {
                    tipo: 'cedula_ciudadania',
                    label: 'Cédula de ciudadanía de los padres'
                },
                {
                    tipo: 'certificado_eps_padres',
                    label: 'Certificado de afiliación EPS de los padres'
                },
                {
                    tipo: 'declaracion_juramentada',
                    label: 'Declaración Juramentada del solicitante'
                }
            ]
        };

        document.getElementById('categoria').addEventListener('change', function() {
            const categoria = this.value;
            const archivosInputs = document.getElementById('archivos-inputs');
            const archivosTitulo = document.getElementById('archivos-titulo');
            const submitBtn = document.getElementById('submit-btn');

            // Limpiar los inputs anteriores
            archivosInputs.innerHTML = '';

            // Verificamos si hay requisitos para la categoría seleccionada
            if (categoriaArchivosCaja[categoria]) {
                archivosTitulo.style.display = 'block'; // Mostrar el título
                // Iterar sobre los archivos de la categoría seleccionada
                categoriaArchivosCaja[categoria].forEach((archivo, index) => {
                    const inputGroup = document.createElement('div');
                    inputGroup.className = 'file-input-wrapper';

                    const input = document.createElement('input');
                    input.type = 'file';
                    input.name = `archivos[${archivo.tipo}]`;
                    input.id = `archivo-${index}`;
                    input.className = 'file-input';
                    input.required = true;

                    const label = document.createElement('label');
                    label.className = 'file-label';
                    label.setAttribute('for', `archivo-${index}`);
                    label.innerHTML =
                        `<span class="material-symbols-outlined">upload_file</span> ${archivo.label}`;


                        // Crear un span para mostrar el nombre del archivo
                    const fileNameSpan = document.createElement('span');
                    fileNameSpan.className = 'file-name';
                    fileNameSpan.textContent = 'No seleccionado';

                    // Escuchar el cambio del input para actualizar el nombre del archivo
                    input.addEventListener('change', function () {
                        fileNameSpan.textContent = this.files[0] ? this.files[0].name : 'No seleccionado';

                        // Lógica para el caso del cónyuge
                        if (categoria === 'conyuge') {
                            const actaMatrimonio = document.querySelector(`input[name="archivos[acta_matrimonio]"]`);
                            const actaConvivencia = document.querySelector(`input[name="archivos[acta_convivencia_notariada]"]`);

                                if (actaMatrimonio?.files.length > 0) {
                                    actaConvivencia.required = false; // Si se sube Acta de Matrimonio, Acta de Convivencia no es requerida
                                } else if (actaConvivencia?.files.length > 0) {
                                    actaMatrimonio.required = false; // Si se sube Acta de Convivencia, Acta de Matrimonio no es requerida
                                } else {
                                    // Si ninguno tiene archivos seleccionados, ambos vuelven a ser requeridos
                                    if (actaMatrimonio) actaMatrimonio.required = true;
                                    if (actaConvivencia) actaConvivencia.required = true;
                                }
                        }
                    });

                    inputGroup.appendChild(input);
                    inputGroup.appendChild(label);
                    inputGroup.appendChild(fileNameSpan);
                    archivosInputs.appendChild(inputGroup);
                });

                // Mostrar el botón de enviar
                submitBtn.style.display = 'block';
            } else {
                // Si no hay requisitos para la categoría seleccionada
                archivosTitulo.style.display = 'none'; // Ocultar el título
                submitBtn.style.display = 'none'; // Ocultar el botón de enviar
            }
        });
    </script>
@endsection
