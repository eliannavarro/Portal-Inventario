<?php
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Solicitudes\AfiliacionController;
use App\Http\Controllers\Solicitudes\AuxilioLentesController;
use App\Http\Controllers\Solicitudes\EspecificasController;
use App\Http\Controllers\Solicitudes\SolicitudController;
use App\Http\Controllers\Solicitudes\PrestamoController;

use App\Http\Controllers\Inventario\DevolucionController;
use App\Http\Controllers\Inventario\ProductoController;
use App\Http\Controllers\Inventario\EntradaController;
use App\Http\Controllers\Inventario\SalidaController;
use App\Http\Controllers\Inventario\InventarioController;
use App\Http\Controllers\Inventario\ReporteController;
use App\Http\Controllers\Inventario\EmpleadoController;
use App\Http\Controllers\Inventario\ProveedorController;

use App\Http\Controllers\FavoriteSectionController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Auth::routes();

Route::get('/logout', function () {
    return redirect()->route('login');
});


Route::middleware('auth')->group(function () {
    
    Route::get('/generar-pdf', [HomeController::class, 'generatePdf'])->name('pdf.generate');

    Route::get('/', function () {
        return view('index');
    })->name('index');

    Route::get("/users/filtrar", [UserController::class, "filtrar"])->name('users.filtrar');
    Route::resource('users', UserController::class);
    Route::get('/users', [UserController::class, 'index'])->middleware([\App\Http\Middleware\IsAdmin::class])->name('users.index');
    
    Route::get('/users/{id}/edit', [UserController::class, 'users.edit'])
        ->name('home')
        ->middleware('check.role.usuario');

    Route::post('/notificaciones/{id}/leida', function ($id) {
        $notification = auth()->user()->notifications()->find($id);

        if ($notification) {
            $notification->markAsRead(); // Marca la notificación como leída
        }
        return response()->json(['success' => true]);
    })->middleware('auth');

    //GRUPO DE RUTAS MANEJADAS POR PrestamoController
    Route::controller(PrestamoController::class)->group(function () {
        // ---------- INDEX PRESTAMOS USER ----------- //
        Route::get('solicitudes/prestamos', 'ShowPrestamoCard')->name('prestamo.show');
        Route::post('download/prestamo', 'DownloadPrestamo')->name('prestamo.download');

        // ---------- PRESTAMO COMBARRANQUILLA ----------- //
        route::get('/Prestamos/Formato-Combarranquilla', 'ShowPrestamoCombarranquilla')->name('prestamo.show.combarranquilla');
        route::post('/Prestamos/Formato-Combarranquilla', 'StorePrestamoCombarranquilla')->name('prestamo.store.combarranquilla');

        Route::get('/Prestamos/Formato/rib/primas', 'ShowPrestamo')->name('prestamo.show.rib-primas');
        Route::get('/Prestamos/Formato/rib/sueldo', 'ShowPrestamo')->name('prestamo.show.rib-sueldo');
        Route::get('/Prestamos/Formato/tic/primas', 'ShowPrestamo')->name('prestamo.show.tic-primas');
        Route::get('/Prestamos/Formato/tic/sueldo', 'ShowPrestamo')->name('prestamo.show.tic-sueldo');

        // index
        Route::get('/pdf/view/admin/{id}', 'indexAdmin')->name('formulario.tic.view.admins');

        // ----------TIC USERS----------- //
        Route::post('/Prestamos/Formato/tic/primas', 'RegistrarSolicitudUsuarios')->name('formulario.users.tic.store.primas');
        Route::post('/Prestamos/Formato/tic/sueldo', 'RegistrarSolicitudUsuarios')->name('formulario.users.tic.store.sueldo');
        Route::post('/Prestamos/Formato/rib/primas', 'RegistrarSolicitudUsuarios')->name('formulario.users.rib.store.primas');
        Route::post('/Prestamos/Formato/rib/sueldo', 'RegistrarSolicitudUsuarios')->name('formulario.users.rib.store.sueldo');

        // ----------TIC ADMINS----------- //
        Route::post('/pdf/view/tic/admins', 'RegistrarSolicitudAdmins')->name('formulario.admins.tic.store');

        // ----------RIB ADMINS----------- //
        Route::post('/pdf/view/rib/admins', 'RegistrarSolicitudAdmins')->name('formulario.admins.rib.store');
    });

    //GRUPO DE RUTAS MANEJADAS POR AuxiliolentesController
    Route::controller(AuxilioLentesController::class)->group(function () {
        Route::get('solicitudes/auxlentes', 'ShowForm')->name('auxLente.show');

        Route::post('solicitudes/auxlentes', 'store')->name('auxLente.store');
    });
    
    //GRUPO DE RUTAS MANEJADAS POR AfiliacionController
    Route::controller(AfiliacionController::class)->group(function () {
        Route::get('solicitudes/afiliacion', 'create')->name('solicitudes.create');
        
        route::get('/solicitudes/afiliacion-eps', 'showEPSForm')->name('solicitudes.show.eps');
        route::get('/solicitudes/afiliacion-caja-compensacion', 'showCajaForm')->name('solicitudes.show.caja');

        Route::post('solicitudes/afiliacion', 'store')->name('solicitudes.store');
    });
    
    //GRUPO DE RUTAS MANEJADAS POR AfiliacionController
    Route::controller(EspecificasController::class)->group(function () {
        Route::get('solicitudes/especificas', 'index')->name('especificas.index');

        Route::post('solicitudes/especificas', 'store')->name('especificas.store');
    });

    //GRUPO DE RUTAS MANEJADAS POR SolicitudController
    Route::controller(SolicitudController::class)->group(function () {
        //Rutas para prestamos
        Route::post('solicitudes/prestamos', 'store')->name('prestamo.store');

        Route::get('/cargar-componente/{categoria}', 'cargarComponente')->name('cargar.componente');

        //Rutas para manejar las solicitudes
        Route::get('solicitudes', 'index')->name('solicitudes.index');
        Route::get('solicitudes/listar', 'indexAdmin')->middleware([\App\Http\Middleware\IsAdmin::class])->name('solicitudes.admin.index');
        Route::get('solicitudes/listar/filtrar', 'filtrar')->name('solicitudes.filtrar');
        Route::put('/solicitudes/{id}', 'update')->name('solicitudes.update');

        Route::post('/solicitudes/actualizar/{id_solicitud}', 'SolicitudUserUpdate')->name('solicitudes.user.update');
        Route::get('soli/{solicitud_codigo}', 'showSolicitudUpdate')->name('solicitudes.user.update.show');
        Route::get('history/{solicitud_codigo}', 'showSolicitudHistory')->name('solicitudes.history.show');
    });

    //GRUPO DE RUTAS MANEJADAS POR DocumentoController
    Route::controller(DocumentoController::class)->group(function () {
        Route::get('/documents/', 'index')->name('documentos.index');

        // Ruta para mostrar el formulario de carga
        Route::get('/certificados/{route}/{id?}', 'index')->name('certificados.index');

        // ruta para la vista admin de transporte
        Route::get('/transporte/documentos/modificados',  'modificados')->name('documentos.modificados');
        Route::get('/transporte/{route}/{id?}', 'index')->name('transporte.index')->middleware([\App\Http\Middleware\IsAdmin::class]);
        Route::post('/transporte/store', 'store')->name('transporte.store')->middleware([\App\Http\Middleware\IsAdmin::class]);
       

        //Ruta para la vista User de transporte
        // Mostrar la vista de documentos de transporte para el usuario
        Route::get('/documentos/transportes/{id}',  'showTransportes')->name('transporte.usuario.index');
        // Descargar un documento
        Route::get('/descargar/{id?}',  'descargarDocumento')->name('documentos.descargar');
        // Mostrar formulario para subir documento modificado
        Route::get('/documentos/subir/{id?}',  'mostrarFormulario')->name( 'documentos.formulario');
        // Procesar el envío del documento modificado
        Route::post('/documentos/subir/{id?}',  'subirDocumento')->name('documentos.subir');

        // Ruta para almacenar el certificado
        Route::post('/certificados/store', 'store')->name('certificados.store');

        // Rutas para el volante
        Route::get('volantes/{route}/{id?}', 'index')->name('volante.index');
        Route::post('volantes/store', 'store')->name('volante.store');
    });

    // RUTAS PARA INVENTARIO
    Route::middleware([\App\Http\Middleware\IsAdmin::class])->group(function () {
        Route::controller(InventarioController::class)->group(function () {
            Route::get('/inventarios', 'index')->name('inventarios.index');
            // filtro
            Route::get('/inventarios/filtrar', 'filtrar')->name('inventarios.filtrar');
        });

        // Rutas para productos
        Route::controller(ProductoController::class)->group(function () {
            Route::get('/inventarios/productos/lista', 'indexProductos')->name('inventarios.producto.index');

            Route::get('/inventarios/crear', 'showCreateForm')->name('inventarios.create.show');
            Route::post('/inventarios/crear', 'store')->name('inventarios.store');
        });
        // RUTAS PARA ENTRADAS
        Route::controller(EntradaController::class)->group(function () {
            Route::get('/inventarios/entrada/', 'showEntrada')->name('inventarios.entrada.show');
            Route::get('/inventarios/entrada/', 'showEntradaForm')->name('inventarios.entrada.form');
            Route::post('/inventarios/entrada/', 'storeEntrada')->name('inventarios.entrada.store');

            Route::get('/inventarios/entradas/{entrada}/detalles', 'obtenerDetallesEntrada')->name('entradas.detalles');

            Route::get('/entradas/lista', 'entradasIndex')->name('inventarios.entrada.index');
        });

        // RUTAS PARA SALIDAS
        Route::controller(SalidaController::class)->group(function () {
            Route::get('/inventarios/salida', 'showSalida')->name('inventarios.salida.show');
            Route::get('/inventarios/salida/', 'showSalidaForm')->name('inventarios.salida.form');
            Route::post('/inventarios/salida/', 'storeSalida')->name('inventarios.salida.store');

            Route::get('/inventarios/salidas/{salida}/detalles', 'obtenerDetallesSalida')->name('salidas.detalles');

            Route::get('/salidas/lista', 'salidasIndex')->name('inventarios.salida.index');
        });

        // RUTAS PARA GENERAR LOS PDFS
        Route::controller(ReporteController::class)->group(function () {
            // PDF FORMATO ENTREGA RRHH
            Route::get('/inventarios/formato-entrega/{salida_codigo}', 'generarFormatoEntrega')->name('inventarios.formato_entrega.pdf');
            // PDF FORMATO ENTREGA PARA EQUIPOS TECNOLOGICOS
            Route::get('/inventarios/formato-entrega/tecnologia/{salida_codigo}', 'formatoEntrega')->name('inventarios.formato_entrega_tec.pdf');
            Route::get('/inventarios/nuevo-formato-tecnologia/{salida_codigo}', 'nuevoFormatoEntrega')->name('inventarios.formato_entrega_tec_inven.pdf');            // PDF PARA EL ACTA DE ENTREGA DEL DEPARTAMENTO COMPRAS
            
            Route::get('/inventarios/acta-entrega/compras/{salida_codigo}', 'formatoEntrega')->name('inventarios.acta_entrega_compras.pdf');
        });

        Route::get('/inventarios/registros', function () {
            return view('inventarios.proveedores-usuarios.index');
        })->name('inventarios.registros.index');

        // RUTAS PARA EMPLEADOS
        Route::controller(EmpleadoController::class)->group(function () {
            // Ruta para mostrar formulario de empleado
            Route::get('/inventarios/empleado', 'showForm')->name('inventarios.empleado.form');
            // Ruta para almacenar empleado
            Route::post('/inventarios/empleado', 'store')->name('inventarios.empleado.store');
            // Ruta para listar los empleados
            Route::get('/inventarios/empleado/list', 'index')->name('inventarios.empleado.index');
            // Ruta para eliminar empleado
            Route::delete('/inventarios/empleado/delete/{cedula}', 'destroy')->name('inventarios.empleado.destroy');
        });

        // RUTAS PARA PROVEEDORES
        Route::controller(ProveedorController::class)->group(function () {
            // Ruta para mostrar formulario de proveedor
            Route::get('/inventarios/proveedor', 'showForm')->name('inventarios.proveedor.form');
            // Ruta para almacenar proveedor
            Route::post('/inventarios/proveedor', 'store')->name('inventarios.proveedor.store');
            // Ruta para listar los proveedores
            Route::get('/inventarios/proveedor/list', 'index')->name('inventarios.proveedor.index');
            // Ruta para eliminar proveedor
            Route::delete('/inventarios/proveedor/delete/{id}', 'destroy')->name('inventarios.proveedor.destroy');

        });

        // DEVOLUCIONES 
        Route::controller(DevolucionController::class)->group(function () {
            Route::get('/inventario/devoluciones','index')->name('inventarios.devoluciones.index');
            Route::get('/inventario/devoluciones/create','create')->name('inventarios.devoluciones.create');
            Route::post('/inventario/devoluciones','store')->name('inventarios.devoluciones.store');
            Route::get('/inventarios/devoluciones/historial/{salida_id}','historial')->name('inventarios.devoluciones.historial');
        });
    });

    // FAVORITOS 
    Route::middleware(['auth'])->group(function () {
        Route::get('/users/{id}/favorites', [FavoriteSectionController::class, 'favorites'])->name('users.favorites');
        Route::post('/favorites', [FavoriteSectionController::class, 'store'])->name('favorites.store');
        Route::delete('/favorites/{id}', [FavoriteSectionController::class, 'destroy'])->name('favorites.destroy');

    });
});
