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

class AuxilioLentesController extends Controller
{
    /**
     * Show the form for requesting lens assistance
     *
     * This method is responsible for returning the view that contains the
     * assistance form for glasses. It allows users to fill out the necessary
     * information to request assistance for glasses.
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function ShowForm()
    {
        return view('auxilioLentes.auxLentes');
    }

    public function store(Request $request)
    {
        $request->validate([
            'archivos.*' => 'required|file|mimes:pdf,doc,docx,jpeg,png',
            'comentarios' => 'nullable|string|max:400',
        ]);

        // Crear la solicitud
        $solicitud = Solicitud::create([
            'user_id' => auth()->id(),
            'tipo' => 'auxilio_de_lentes',
            'categoria' => 'auxilio_de_lentes',
        ]);

        $solicitud_id = $solicitud->id;
        $archivos_id = [];
    
        // Procesar archivos solo si se enviaron
        if ($request->hasFile('archivos')) {
            foreach ($request->file('archivos') as $archivo) {
                // Subir el archivo a Google Drive
                $mesActual = date('F');
                $userFolder = auth()->user()->name;
                $fileName = $archivo->getClientOriginalName();
                $filePath = "Solicitudes/AuxilioLentes/$mesActual/$userFolder/$fileName";
    
                try {
                    Gdrive::put($filePath, $archivo);
                } catch (Exception $e) {
                    return back()->with('error', 'Ocurrió un error subiendo la solicitud, intente en unos momentos');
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
