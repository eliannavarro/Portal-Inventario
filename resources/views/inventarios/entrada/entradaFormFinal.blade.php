@extends('layouts.app')

@section('title', 'Entrada de productos')

@section('styles')
    @vite(['resources/css/users/users.css', 'resources/css/inventarios/salidas.css'])
@endsection

@section('content')

<div class="container">
    <h2>Entrada de productos</h2>

    {{-- Mensaje de éxito --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

        {{-- @dd($producto) --}}
    <form action="{{route('inventarios.entrada.store')}}" method="POST">
        @csrf
      
        <div class="form-group">
            <label for="empresa">Empresa a la que entró:</label>
            <select class="form-select" id="empresa" name="empresa" required>
                <option value="">Seleccione la empresa a la que entró</option>
                <option value="RIB" {{ old('empresa') == 'RIB' ? 'selected' : '' }}>RIB</option>
                <option value="TIC" {{ old('empresa') == 'TIC' ? 'selected' : '' }}>TIC</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="departamento_id">Departamento al que entran:</label>
            <input type="text" class="form-control" id="departamento_id" name="departamento_id" 
                value="{{ old('departamento_id', Auth::user()->departamento->nombre) }}" disabled>
        </div>
        
        {{-- <div class="form-group">
            <label for="proveedor_id">Departamento:</label>
            <select class="form-select" id="departamento_id" name="departamento_id" required>
                <option value="">Seleccione un departamento</option>
                @foreach ($departamentos as $departamento)
                    <option value="{{$departamento->id}}" {{ old('departamento_id') == $departamento->id ? 'selected' : '' }}>
                        {{$departamento->nombre}}
                    </option>
                @endforeach
            </select>
        </div> --}}
        
        <div class="form-group">
            <label for="proveedor_id">Proveedor:</label>
            <select class="form-select" id="proveedor_id" name="proveedor_id" required>
                <option value="">Seleccione un proveedor</option>
                @foreach ($proveedores as $proveedor)
                    <option value="{{$proveedor->id}}" {{ old('proveedor_id') == $proveedor->id ? 'selected' : '' }}>
                        {{ ucfirst($proveedor->nombre) }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div class="form-group">
            <label for="fecha_entrada">Fecha de entrada:</label>
            <input type="date" class="form-control" id="fecha_entrada" name="fecha_entrada" 
                value="{{ old('fecha_entrada') }}" placeholder="Fecha de entrada">
        </div>

        <div class="form-group">
            <label for="productos">Productos que entraron:</label>
            <div class="table-responsive">
                <table class="productos-table" id="tabla-productos">
                    <thead>
                        <tr>
                            <th>Producto</th>   
                            <th>Cantidad</th>
                            <th>Observación</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Aquí se agregarán dinámicamente las filas -->
                    </tbody>
                </table>
            </div>

                <button type="button" class="btn btn-primary btn-agregar" id="btnAbrirModal">
                    <span>+</span> Agregar Producto
                </button>
        </div>

        <!-- Botones de acción -->
        <div class="form-group">
            <button type="submit" class="btn btn-primary">Ingresar productos</button>
            <a href="{{ route('inventarios.producto.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>

    <!-- Modal para agregar productos -->
    <div id="modalAgregarProducto" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Agregar Producto</h5>
                <button type="button" class="modal-close" id="btnCerrarModal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="formAgregarProducto">
                    <div class="form-group">
                        <label for="productoSearch">Producto:</label>
                        <div class="select-container">
                            <input type="text" class="form-control" id="productoSearch" placeholder="Buscar producto..." autocomplete="off">
                            <div id="productoDropdown" class="select-dropdown"></div>
                            <input type="hidden" id="producto_id" name="producto_id">
                        </div>
                        <div id="emptySelectMessage" class="empty-select-message">
                            No hay productos disponibles para ingresar. (Verifique si seleccionó la empresa correcta o el stock de los productos que busca)
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="cantidad">Cantidad:</label>
                        <input type="number" class="form-control" id="cantidad" min="1" required>
                    </div>
                    <div class="form-group">
                        <label for="observacion">Observación:(opcional)</label>
                        <textarea class="form-control" id="observacion" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="btnCancelarModal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btnGuardarProducto">Guardar</button>
            </div>
        </div>
    </div>
</div>
@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Referencias al modal
        const modal = document.getElementById('modalAgregarProducto');
        const btnAbrirModal = document.getElementById('btnAbrirModal');
        const btnCerrarModal = document.getElementById('btnCerrarModal');
        const btnCancelarModal = document.getElementById('btnCancelarModal');
        const productoSearch = document.getElementById('productoSearch');
        const productoDropdown = document.getElementById('productoDropdown');
        const productoIdInput = document.getElementById('producto_id');
        const emptySelectMessage = document.getElementById('emptySelectMessage');
        const empresaSelect = document.getElementById('empresa');
        
        // Array para almacenar los IDs de productos ya agregados
        let productosAgregados = [];
        
        // Datos de productos
        const productos = [
            @foreach ($productos as $prod)
                {
                    id: "{{$prod->id}}",
                    nombre: "{{$prod->nombre}}",
                    empresa: "{{$prod->empresa}}"
                },
            @endforeach
        ];

        // Deshabilitar botón de agregar producto por defecto
        // btnAbrirModal.disabled = true;
        
        // // Escuchar cambios en el select de empresa
        // empresaSelect.addEventListener('change', function() {
        //     // Habilitar botón solo si hay una empresa seleccionada
        //     btnAbrirModal.disabled = this.value === '';
        // });


        // Funciones para abrir y cerrar el modal
        function abrirModal() {
            const empresaSeleccionada = empresaSelect.value;
            
            // Verificar si hay una empresa seleccionada
            if (empresaSeleccionada === '') {
                alert('Por favor, seleccione una empresa primero');
                return;
            }
            
            actualizarProductosDisponibles(empresaSeleccionada);
            productoSearch.value = '';
            productoIdInput.value = '';
            modal.style.display = 'block';
        }
        
        function cerrarModal() {
            modal.style.display = 'none';
            document.getElementById('formAgregarProducto').reset();
            productoDropdown.style.display = 'none';
        }
        
        // Función para actualizar los productos disponibles en el dropdown
        function actualizarProductosDisponibles(empresaSeleccionada) {
            // Limpiar el dropdown
            productoDropdown.innerHTML = '';
            
            // Filtrar productos que no han sido agregados y que coincidan con la empresa seleccionada
            const productosDisponibles = productos.filter(producto => 
                !productosAgregados.includes(producto.id) && producto.empresa === empresaSeleccionada
            );
            
            // Mostrar mensaje si no hay productos disponibles
            if (productosDisponibles.length === 0) {
                emptySelectMessage.style.display = 'block';
                productoSearch.style.display = 'none';
            } else {
                emptySelectMessage.style.display = 'none';
                productoSearch.style.display = 'block';
                
                // Agregar productos al dropdown
                productosDisponibles.forEach(producto => {
                    const item = document.createElement('div');
                    item.className = 'select-dropdown-item';
                    item.textContent = producto.nombre;
                    item.dataset.id = producto.id;
                    item.dataset.nombre = producto.nombre;
                    
                    item.addEventListener('click', function() {
                        productoSearch.value = producto.nombre;
                        productoIdInput.value = producto.id;
                        productoDropdown.style.display = 'none';
                    });
                    
                    productoDropdown.appendChild(item);
                });
            }
        }
        
        // Evento para búsqueda en el input
        productoSearch.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            
            // Mostrar el dropdown cuando el usuario comienza a escribir
            productoDropdown.style.display = 'block';
            
            // Filtrar los items del dropdown
            const items = productoDropdown.querySelectorAll('.select-dropdown-item');
            let hayResultados = false;
            
            items.forEach(item => {
                const nombre = item.textContent.toLowerCase();
                if (nombre.includes(searchTerm)) {
                    item.classList.remove('hidden');
                    hayResultados = true;
                } else {
                    item.classList.add('hidden');
                }
            });
            
            // Si no hay resultados, ocultar el dropdown
            if (!hayResultados) {
                productoDropdown.style.display = 'none';
            }
        });
        
        // Ocultar dropdown al hacer clic fuera
        document.addEventListener('click', function(e) {
            if (e.target !== productoSearch && e.target !== productoDropdown) {
                productoDropdown.style.display = 'none';
            }
        });
        
        // Mostrar dropdown al hacer foco en el input
        productoSearch.addEventListener('focus', function() {
            if (productoDropdown.children.length > 0) {
                productoDropdown.style.display = 'block';
            }
        });
        
        // Eventos para abrir y cerrar el modal
        btnAbrirModal.addEventListener('click', abrirModal);
        btnCerrarModal.addEventListener('click', cerrarModal);
        btnCancelarModal.addEventListener('click', cerrarModal);


        // Cerrar modal al hacer clic fuera de él
        window.addEventListener('click', function(event) {
            if (event.target === modal) {
                cerrarModal();
            }
        });
        
        // Contador para IDs únicos
        let contador = 0;
        
        // Agregar producto a la tabla
        document.getElementById('btnGuardarProducto').addEventListener('click', function() {
            const productoId = productoIdInput.value;
            const cantidad = document.getElementById('cantidad').value;
            const observacion = document.getElementById('observacion').value;
            
            if (productoId && cantidad) {
                contador++;
                
                // Guardar el ID del producto agregado
                productosAgregados.push(productoId);
                
                // Encontrar el nombre del producto
                const producto = productos.find(p => p.id === productoId);
                const productoNombre = producto ? producto.nombre : 'Producto';
                
                // Crear nueva fila en la tabla
                const tbody = document.querySelector('#tabla-productos tbody');
                const tr = document.createElement('tr');
                tr.id = `fila-${contador}`;
                tr.dataset.productoId = productoId;
                
                tr.innerHTML = `
                    <td>
                        ${productoNombre}
                        <input type="hidden" name="productos[${contador}][id]" value="${productoId}">
                    </td>
                    <td>
                        ${cantidad}
                        <input type="hidden" name="productos[${contador}][cantidad]" value="${cantidad}">
                    </td>
                    <td>
                        ${observacion || 'N/A'}
                        <input type="hidden" name="productos[${contador}][observacion]" value="${observacion}">
                    </td>
                    <td>
                        <button type="button" class="btn-eliminar" data-id="${contador}">
                            Eliminar
                        </button>
                    </td>
                `;
                
                tbody.appendChild(tr);
                
                // Cerrar modal y resetear formulario
                cerrarModal();
            }
        });
        
        // Eliminar producto de la tabla (delegación de eventos)
        document.querySelector('#tabla-productos').addEventListener('click', function(e) {
            if (e.target.classList.contains('btn-eliminar')) {
                const id = e.target.dataset.id;
                const fila = document.getElementById(`fila-${id}`);
                const productoId = fila.dataset.productoId;
                
                // Eliminar el ID del producto de la lista de agregados
                productosAgregados = productosAgregados.filter(id => id !== productoId);
                
                // Eliminar la fila
                fila.remove();
            }
        });
    });
</script>
@endsection

@endsection