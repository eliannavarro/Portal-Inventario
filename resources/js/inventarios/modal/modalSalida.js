document.addEventListener('DOMContentLoaded', function() {
    // Obtener elementos del DOM
    const modalOverlay = document.getElementById('modalDetalles');
    const closeBtn = document.getElementById('closeModal');
    const closeModalFooterBtn = document.getElementById('closeModalFooter');
    const detallesBtns = document.querySelectorAll('.btn-detalles');
    const modalBody = document.querySelector('.modal-body');
    
    // Función para abrir el modal y cargar datos
    function openModal(salida_codigo) {
        // Mostrar el modal con indicador de carga
        modalOverlay.style.display = 'flex';
        document.body.style.overflow = 'hidden'; // Evitar scroll en el body
        
        document.getElementById('modalTitle').textContent = 'Cargando detalles...';
        modalBody.innerHTML = '<div class="text-center p-5"><div class="spinner-border" role="status"><span class="visually-hidden">Cargando...</span></div></div>';
        
        // Realizar petición AJAX para obtener datos de la salida
        fetch(`/inventarios/salidas/${salida_codigo}/detalles`)
            .then(response => { 
                if (!response.ok) {
                    return response.json().then(err => {
                        throw new Error(err.error || 'Error al cargar los detalles');
                    });
                }
                return response.json();
            })
            .then(data => {
                // Actualizar título del modal
                document.getElementById('modalTitle').textContent = `Detalles de la salida #${data.salida.id}`;
                
                // Verificar que exista el objeto salida
                if (!data.salida) {
                    throw new Error('Datos de salida no disponibles');
                }
                
                const salida = data.salida;

                // Construir HTML para los detalles con comprobaciones de nulos
                let html = `
                    <div class="detalles-grid">
                        <div class="detalle-item">
                            <span class="detalle-label">Código de la salida:</span>
                            <div class="detalle-valor">${salida.codigo || 'N/A'}</div>
                        </div>
                        <div class="detalle-item">
                            <span class="detalle-label">Fecha de salida:</span>
                            <div class="detalle-valor">${salida.fecha_salida || 'No registrada'}</div>
                        </div>
                        <div class="detalle-item">
                            <span class="detalle-label">Empresa:</span>
                            <div class="detalle-valor">${salida.empresa || 'No registrada'}</div>
                        </div>
                        <div class="detalle-item">
                            <span class="detalle-label">Departamento:</span>
                            <div class="detalle-valor">${salida.departamento ? salida.departamento.nombre : 'No asignado'}</div>
                        </div>
                        <div class="detalle-item">
                            <span class="detalle-label">Responsable:</span>
                            <div class="detalle-valor">${salida.user ? salida.user.name : 'No asignado'}</div>
                        </div>
                        <div class="detalle-item">
                            <span class="detalle-label">Entregado a:</span>
                            <div class="detalle-valor">${salida.empleado ? salida.empleado.name : '?'}</div>
                        </div>
                        <div class="detalle-item">
                            <span class="detalle-label">Entrega:</span>
                            <div class="detalle-valor">${salida.entrega ? JSON.parse(salida.entrega).join(", ") : "N/A"}</div>
                        </div>
                        <div class="detalle-item">
                            <span class="detalle-label">Dotación:</span>
                            <div class="detalle-valor">${salida.dotacion ? salida.dotacion : 'N/A'}</div>
                        </div>
                    </div>`;
                
                // Añadir sección de productos solo si hay productos
                if (data.productos && data.productos.length > 0) {
                    
                    html += `
                        <h4>Productos incluidos en esta salida:</h4>
                        <table class="productos-tabla">
                            <thead>
                                <tr>
                                    <th>Código</th>
                                    <th>Producto</th>
                                    <th>Marca</th>
                                    <th>Cantidad</th>
                                    <th>Categoría</th>
                                    <th>Departamento</th>
                                    <th>Obervación</th>
                                </tr>
                            </thead>
                            <tbody>`;
                    
                    // Agregar filas de productos
                    data.productos.forEach(producto => {
                        console.log(data.productos);
                        // const cantidad = parseFloat(producto.cantidad) || 0;
                        
                        html += `
                            <tr>
                                <td>${producto.codigo || 'N/A'}</td>
                                <td>${producto.producto || 'Sin nombre'}</td>
                                <td>${producto.marca}</td>
                                <td>${producto.cantidad}</td>
                                <td>${producto.categoria.replaceAll("_", " ")}</td>
                                <td>${producto.departamento}</td>
                                <td>${producto.observacion}</td>
                            </tr>
                        `;
                    });
                    
                } else {
                    html += `
                        <div class="alert alert-info mt-3">
                            No hay productos registrados para esta salida.
                        </div>`;
                }
                
                // Añadir sección de observaciones
                // html += `
                //     <div style="margin-top: 20px;">
                //         <span class="detalle-label">Observaciones:</span>
                //         <div class="detalle-valor" style="min-height: 60px;">
                //             ${salida.observaciones || 'Sin observaciones'}
                //         </div>
                //     </div>
                // `;
                
                // Actualizar el contenido del modal
                modalBody.innerHTML = html;
            })
            .catch(error => {
                console.error('Error:', error);
                modalBody.innerHTML = `
                    <div class="alert alert-danger">
                        <p><strong>Ha ocurrido un error al cargar los detalles.</strong></p>
                        <p>Mensaje: ${error.message || 'Error desconocido'}</p>
                        <p>Por favor, intente nuevamente o contacte al administrador del sistema.</p>
                    </div>
                    <div class="mt-3">
                        <button class="btn btn-primary" onclick="window.location.reload()">Recargar página</button>
                    </div>
                `;
            });
    }
    
    // Función para cerrar el modal
    function closeModal() {
        modalOverlay.style.display = 'none';
        document.body.style.overflow = 'auto'; // Restaurar scroll en el body
    }
    
    // Asignar eventos a los botones de detalles
    detallesBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const salidaCodigo = this.getAttribute('data-codigo');
            openModal(salidaCodigo);
        });
    });
    
    // Asignar evento al botón de cerrar
    closeBtn.addEventListener('click', closeModal);
    if (closeModalFooterBtn) {
        closeModalFooterBtn.addEventListener('click', closeModal);
    }
    
    // Cerrar modal al hacer clic fuera del contenido
    modalOverlay.addEventListener('click', function(e) {
        if (e.target === modalOverlay) {
            closeModal();
        }
    });
    
    // Cerrar modal con la tecla ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modalOverlay.style.display === 'flex') {
            closeModal();
        }
    });

});