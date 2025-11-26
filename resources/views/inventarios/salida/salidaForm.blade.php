@extends('layouts.app')

@section('title', 'Salida de productos')

@section('styles')
    @vite(['resources/css/users/users.css', 'resources/css/inventarios/salidas.css'])
@endsection

@section('content')

<div class="container">
    <h2>Salida de productos</h2>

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
    <form action="{{route('inventarios.salida.store')}}" method="POST">
        @csrf
      
        <div class="form-group">
            <label for="empresa">Empresa de la que salió:</label>
            <select class="form-select" id="empresa" name="empresa" required>
                <option value="">Seleccione la empresa de la que saldrá</option>
                <option value="RIB" {{ old('empresa') == 'RIB' ? 'selected' : '' }}>RIB</option>
                <option value="TIC" {{ old('empresa') == 'TIC' ? 'selected' : '' }}>TIC</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="departamento">Departamento que hace la entrega:</label>
            <input type="text" class="form-control" id="departamento" name="departamento" value="{{ old('departamento', Auth::user()->departamento->nombre) }}" disabled>
        </div>
        
        <div class="form-group">
            <label for="empleado_id">Empleado a quien se le entregó:</label>
            <select class="form-select" id="empleado_id" name="empleado_id" required>
                <option value="">Seleccione un empleado</option>
                @foreach ($empleados as $empleado)
                    <option value="{{$empleado->id}}" {{ old('empleado_id') == $empleado->id ? 'selected' : '' }}>
                        {{ ucfirst($empleado->nombre) }} ({{ ucfirst($empleado->area) }})
                    </option>
                @endforeach
            </select>
        </div>
        
        @if(Auth::user()->departamento_id == 1)
            <div class="form-group entrega">
                <label for="">Entrega:</label>
        
                <div class="check">
                    <label for="dotacion">Dotación</label>
                    <input class="form-check-input" type="checkbox" name="entrega[]" value="dotacion" id="dotacion"
                        {{ is_array(old('entrega')) && in_array('dotacion', old('entrega')) ? 'checked' : '' }}>
                </div>
        
                <div class="check">
                    <label for="epp">E.P.P</label>
                    <input class="form-check-input" type="checkbox" name="entrega[]" value="E.P.P" id="epp"
                        {{ is_array(old('entrega')) && in_array('E.P.P', old('entrega')) ? 'checked' : '' }}>
                </div>
            </div>
        
            <div class="form-group">
                <label for="cantidad">Elija dotación:</label>
                <div class="dotacion-container">
                    <div class="dotacion-option">
                        <input type="radio" name="dotacion" id="dotacion1" value="1" 
                            {{ old('dotacion') == '1' ? 'checked' : '' }}>
                        <label for="dotacion1">Dotación 1</label>
                    </div>
        
                    <div class="dotacion-option">
                        <input type="radio" name="dotacion" id="dotacion2" value="2" 
                            {{ old('dotacion') == '2' ? 'checked' : '' }}>
                        <label for="dotacion2">Dotación 2</label>
                    </div>
        
                    <div class="dotacion-option">
                        <input type="radio" name="dotacion" id="dotacion3" value="3" 
                            {{ old('dotacion') == '3' ? 'checked' : '' }}>
                        <label for="dotacion3">Dotación 3</label>
                    </div>
                </div>
            </div>
        @endif
        
        <div class="form-group">
            <label for="fecha_salida">Fecha de salida:</label>
            <input type="date" class="form-control" id="fecha_salida" name="fecha_salida" 
                value="{{ old('fecha_salida') }}" placeholder="Fecha de salida">
        </div>

        <div class="form-group">
            <label for="productos">Productos a entregar:</label>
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
            <button type="submit" class="btn btn-primary">Entregar productos</button>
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
                            No hay productos disponibles para agregar.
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
        
        // Array para almacenar los IDs de productos ya agregados
        let productosAgregados = [];
        
        // Datos de productos
        const productos = [
            @foreach ($productos as $prod)
                {
                    id: "{{$prod->id}}",
                    nombre: "{{$prod->nombre}}",
                    stock: "{{$prod->stock}}"
                },
            @endforeach
        ];
        
        // Funciones para abrir y cerrar el modal
        function abrirModal() {
            actualizarProductosDisponibles();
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
        function actualizarProductosDisponibles() {
            // Limpiar el dropdown
            productoDropdown.innerHTML = '';
            
            // Filtrar productos que no han sido agregados
            const productosDisponibles = productos.filter(producto => 
                !productosAgregados.includes(producto.id)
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
                    item.textContent = `${producto.nombre}  (${producto.stock})`;
                    item.dataset.id = producto.id;
                    item.dataset.nombre = producto.nombre;
                    
                    item.addEventListener('click', function() {
                        productoSearch.value = `${producto.nombre}  (${producto.stock})`;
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


         // Agregar código para el select de empleados con búsqueda
    const empleadoSelect = document.getElementById('empleado_id');
    
    // Crear elementos para el dropdown personalizado
    const empleadoContainer = document.createElement('div');
    empleadoContainer.className = 'select-container';
    
    const empleadoSearch = document.createElement('input');
    empleadoSearch.type = 'text';
    empleadoSearch.className = 'form-control';
    empleadoSearch.placeholder = 'Buscar empleado...';
    empleadoSearch.autocomplete = 'off';
    
    const empleadoDropdown = document.createElement('div');
    empleadoDropdown.className = 'select-dropdown';
    
    const empleadoIdInput = document.createElement('input');
    empleadoIdInput.type = 'hidden';
    empleadoIdInput.name = 'empleado_id';
    empleadoIdInput.required = true;
    
    // Reemplazar el select original con los nuevos elementos
    empleadoSelect.parentNode.insertBefore(empleadoContainer, empleadoSelect);
    empleadoContainer.appendChild(empleadoSearch);
    empleadoContainer.appendChild(empleadoDropdown);
    empleadoContainer.appendChild(empleadoIdInput);
    
    // Obtener los datos de empleados del select original
    const empleados = [];
    Array.from(empleadoSelect.options).forEach(option => {
        if (option.value) {
            empleados.push({
                id: option.value,
                nombre: option.textContent.trim()
            });
        }
    });
    
    // Eliminar el select original
    empleadoSelect.remove();
    
    // Llenar el dropdown con los empleados
    function llenarDropdownEmpleados() {
        empleadoDropdown.innerHTML = '';
        
        empleados.forEach(empleado => {
            const item = document.createElement('div');
            item.className = 'select-dropdown-item';
            item.textContent = empleado.nombre;
            item.dataset.id = empleado.id;
            
            item.addEventListener('click', function() {
                empleadoSearch.value = empleado.nombre;
                empleadoIdInput.value = empleado.id;
                empleadoDropdown.style.display = 'none';
            });
            
            empleadoDropdown.appendChild(item);
        });
    }
    
    // Llenar el dropdown inicialmente
    llenarDropdownEmpleados();
    
    // Filtrar empleados mientras se escribe
    empleadoSearch.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        
        // Mostrar el dropdown cuando el usuario comienza a escribir
        empleadoDropdown.style.display = 'block';
        
        // Filtrar los items del dropdown
        const items = empleadoDropdown.querySelectorAll('.select-dropdown-item');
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
            empleadoDropdown.style.display = 'none';
        }
    });
    
    // Mostrar dropdown al hacer foco en el input
    empleadoSearch.addEventListener('focus', function() {
        empleadoDropdown.style.display = 'block';
    });
    
    // Ocultar dropdown al hacer clic fuera
    document.addEventListener('click', function(e) {
        if (e.target !== empleadoSearch && e.target !== empleadoDropdown) {
            empleadoDropdown.style.display = 'none';
        }
    });
    });
</script>
@endsection

@endsection