<?php

namespace App\Http\Controllers\Solicitudes;

use App\Models\ArchivoSolicitud;
use App\Models\Solicitud;
use App\Models\SolicitudHistory;
use Exception;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Storage;
use Yaza\LaravelGoogleDriveStorage\Gdrive;

class EspecificasController extends Controller
{
    public function index(){
        return view('especificas.index');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'categoria' => 'required|string|in:recursos_humanos,compras,tecnologia_soporte,finanzas_contabilidad',
            'tipo_solicitud' => 'required|string|in:vacaciones_y_permisos,certificaciones_laborales,actualizacion_datos_personales,descargos_o_quejas_laborales,solicitudes_contratacion_o_despido,mantenimiento_instalaciones,solicitud_insumos_papeleria,transporte_corporativo,seguridad_higiene,infraestructura_mobiliario,soporte_equipos_software,accesos_plataformas_sistemas,configuracion_correos_electronicos,reporte_fallas_tecnicas,solicitud_licencias_software,reembolsos_viaticos,pagos_facturacion,solicitud_anticipos,consultas_nomina_descuentos,reportes_gastos',
            'archivos.*' => 'nullable|file|mimes:pdf,doc,docx,jpeg,png',
            'comentarios' => 'nullable|string|max:400',
        ]);

        // Crear la solicitud
        $solicitud = Solicitud::create([
            'user_id' => auth()->id(),
            'tipo' => $validatedData['tipo_solicitud'],
            'categoria' => $validatedData['categoria'],
        ]);

        $solicitud_id = $solicitud->id;
        $archivos_id = [];
    
        // Procesar archivos solo si se enviaron
        if ($request->hasFile('archivos')) {
            foreach ($request->file('archivos') as $archivo) {
                // Subir el archivo a Google Drive
                $mesActual = date('F');
                $userFolder = auth()->user()->name; // Subcarpeta personalizada por usuario
                $fileName = $archivo->getClientOriginalName();
                $filePath = "$mesActual/$userFolder/$fileName";
    
                try {
                    Gdrive::put($filePath, $archivo);
                } catch (Exception $e) {
                    dd('Error al subir archivo a Google Drive:', ['mensaje' => $e->getMessage()]);
                }
    
                // Establecer permisos públicos
                $disk = Storage::disk('google');
                $fileMetaData = $disk->getAdapter()->getService()->files->listFiles([
                    'q' => "name='$fileName'"
                ]);
    
                if (!empty($fileMetaData->getFiles())) {
                    $fileId = $fileMetaData->getFiles()[0]->getId();
                    $permissions = new \Google\Service\Drive\Permission([
                        'type' => 'anyone',
                        'role' => 'reader',
                    ]);
                    $disk->getAdapter()->getService()->permissions->create($fileId, $permissions);
    
                    // Obtener URL pública
                    $fileUrl = "https://drive.google.com/uc?id=$fileId";
                    $fileDownload = "https://drive.google.com/uc?export=download&id=$fileId";
                } else {
                    $fileUrl = null;
                    $fileDownload = null;
                }
    
                // Guardar en la base de datos
                $archivoGuardado = ArchivoSolicitud::create([
                    'subido_por' => "usuario",
                    'solicitud_id' => $solicitud_id,
                    'nombre_archivo' => $fileName,
                    'ruta_descarga' => $fileDownload,
                    'ruta_archivo' => $fileUrl,
                    'tipo_archivo' => 'archivo_adjunto',
                ]);
    
                $archivos_id[] = $archivoGuardado->id;
            }
        }
    
        // Crear un nuevo registro en el historial
        SolicitudHistory::create([
            'user_id' => auth()->user()->id,
            'solicitud_id' => $solicitud->id,
            'archivos_id' => json_encode($archivos_id),
            'comentarios' => $request->comentarios,
            'estado' => 'pendiente',
        ]);

        return redirect()->back()->with('success', 'Solicitud enviada exitosamente.');
    }
}
