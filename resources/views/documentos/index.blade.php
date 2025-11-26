@extends('layouts.app')

@section('title', 'documento de Préstamo')

@section('styles')
    @vite('resources/css/solicitudes/solicitudes_lista.css')
@endsection

@section('content')
    @php

        $tipoDocumento = [
            'volante_pago' => 'Volante de pago',
            'certificado' => 'Certificado',
        ];
    @endphp

    <div class="container">
        <h2>TUS DOCUMENTOS</h2>

        <div class="table-container">
            <table class="requests-table">
                <thead>
                    <tr>
                        <th>Tipo</th>
                        <th>Comentarios</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($documentos as $documento)
                        <tr>
                            <td>{{ $tipoDocumento[$documento->tipo] ?? 'Categoría desconocida' }}</td>

                            <td>{{ $documento->descripcion ? Str::limit($documento->descripcion, 20, '...') : "Sin comentarios" }}</td>
                            
                            <td>{{ $documento->created_at->format('d/m/Y') }}</td>
                            <td>
                                <button class="btn btn-primary" onclick="openModal({{ $documento->id }})">
                                    Ver Detalles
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
                <h3 class="modal-h3">Detalles del documento</h3>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <div id="modalContent" class="modal-body">
                <!-- Modal content will be dynamically inserted here -->
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    function openModal(documentoId) {
        console.log(documentoId)
        const modalContent = document.getElementById('modalContent');
        const documentos = @json($documentos);
        const documento = documentos.find(s => s.id === documentoId);

        // console.log(documento);
        // console.log('----------------------------------');
        // console.log(documentos);
        if (documento) {
            // Definir mensajes personalizados
            const tipoMensaje = {
                'volante_pago':'Volante de pago',
                'certificado':'Certificado',
            };

            let content = `
                <p><strong>Tipo:</strong> ${tipoMensaje[documento.tipo] || 'Tipo desconocido'}</p>
                <p><strong>Comentario:</strong> ${documento.descripcion || 'Sin comentarios'}</p>
                <h4>Archivos:</h4>
            `;

            if (documento) {
                
                    content += `
                        <p class="file-text">
                            ${documento.nombre_archivo} -
                            <a href="${documento.ruta_archivo}" target="_blank" class="file-link">Descargar archivo</a>
                        </p>
                    `;
                ;
            } else {
                content += '<p>No hay archivos asociados a esta solicitud.</p>';
            }
            
            modalContent.innerHTML = content;
            document.getElementById('modalOverlay').style.display = 'flex';
        }
    }
    function closeModal() {
        document.getElementById('modalOverlay').style.display = 'none';
    }
</script>


@endsection
