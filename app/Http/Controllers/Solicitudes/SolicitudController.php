<?php
//Declaración del espacio de nombres para el controlador
namespace App\Http\Controllers\Solicitudes;

// Importación de modelos y clases necesarias
use App\Models\ArchivoSolicitud;            // Modelo para manejar archivos de solicitudes
use App\Models\SolicitudHistory;
use App\Models\User;            // Modelo para manejar usuarios
use App\Models\Solicitud;                   // Modelo para manejar solicitudes
use App\Notifications\NuevaNotificacion;
use Exception;
use Illuminate\Http\Request;                // Clase para manejar las solicitudes HTTPÑ
use Yaza\LaravelGoogleDriveStorage\Gdrive;  // Clase para manejar el almacenamiento en Google Drive
use Illuminate\Support\Facades\Storage;     // Facade para manejar el amacenamiento de archivos
use Illuminate\Support\Facades\Auth;        // Facade para manejar la autenticación de usuarios
use App\Http\Controllers\Controller;

/**
 * Class SolicitudController
 *
 * Controller to handle operations related to requests,
 * including creation, updating, deletion, and viewing of requests.
 */
class SolicitudController extends Controller
{

    /**
     * Display a listing of the user's requests.
     *
     * This method retrieves all requests associated with the authenticated user,
     * eager loads the associated files, and returns them to the view.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function index(Request $request)
    {
        $solicitudes = Solicitud::where('user_id', Auth::id())
            ->with('archivos')
            ->orderBy('created_at', 'desc')
            ->paginate(5);

        return view('solicitudes.index', compact('solicitudes'));
    }

    /**
     * Display a listing of all requests for admin users.
     *
     * This method retrieves all requests along with their associated files
     * and returns them to the admin view.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function indexAdmin(Request $request)
    {
        // Load all requests and their related files.
        $solicitudes = Solicitud::with('archivos')->get();

        // Pass the retrieved requests to the view using compact.
        return view('solicitudes.indexAdmin', compact('solicitudes'));
    }

    public function cargarComponente($categoria)
    {
        switch ($categoria) {
            case 'prestamo_corporativo_tic_primas':
                return view('components.formulario-pdf-users-tic');
            case 'prestamo_corporativo_rib':
                return view('components.formulario-pdf-users-rib');
        }
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'categoria' => 'required|string|in:hijo_menor_18,hijo_18_25,conyuge,padres,padres_mayores_60,prestamo_libranza,prestamo_corporativo_rib,prestamo_corporativo_tic_primas,prestamo_corporativo_rib_sueldo,prestamo_corporativo_tic_sueldo,auxilio_de_lentes,recursos_humanos,compras,tecnologia_soporte,finanzas_contabilidad',
            'tipo_solicitud' => 'required|string|in:prestamos,solicitud_prestamo,anticipo_arriendo_moto,anticipo_sueldo,anticipo_primas',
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

        return $solicitud->id;
    }

    /**
     * Este método recupera una solicitud por su ID, valida los datos entrantes,
     * actualiza los campos de la solicitud, maneja los archivos cargados y guarda el
     * cambios en la base de datos. También establece permisos públicos para los archivos cargados.
     * en Google Drive.
     *
     * @param \Illuminate\Http\Request $request
     * @param mixed $id
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        try {
            $solicitud = Solicitud::findOrFail($id);

            $request->validate([
                'comentarios' => 'nullable|string|max:400',
                'archivo' => 'nullable|file|mimes:pdf,docx,xlsx,jpeg,png|max:2048',
                'estado' => 'required|string|in:pendiente,aprobada,rechazada,incompleto',
            ]);
        
            $solicitud->estado = $request->estado;
            $solicitud->respondida_por = auth()->id();
            $archivos_id = [];

            if ($request->hasFile('archivo')) {
                $archivo = $request->file('archivo');
                $userFolder = auth()->user()->name;
                $fileName = $archivo->getClientOriginalName();
                $filePath = "$userFolder/$fileName";

                
                $driveResponse = Gdrive::put($filePath, $archivo);

                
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

                   
                    $fileUrl = "https://drive.google.com/uc?id=$fileId";
                    $fileDownload = "https://drive.google.com/uc?export=download&id=$fileId";
                } else {
                    $fileUrl = null;
                }

                $archivo = ArchivoSolicitud::create([
                    'subido_por' => 'administrador',
                    'solicitud_id' => $solicitud->id,
                    'nombre_archivo' => $fileName,
                    'ruta_descarga' => $fileDownload,
                    'ruta_archivo' => $fileUrl,
                    'tipo_archivo' => 'archivo_adjunto',
                ]);

                $archivos_id[] = $archivo->id;
            }

            // Gaurdar cambios en la solicitud
            $solicitud->save();
            
            SolicitudHistory::create([
                'user_id' => auth()->user()->id,
                'solicitud_id' => $solicitud->id,
                'archivos_id' => json_encode($archivos_id),
                'comentarios' => $request->comentarios,
                'estado' => $solicitud->estado,
            ]);


            // Notificar al usuario que creó la solicitud
            $user = User::find($solicitud->user_id);
            if ($user) {
                $admin = auth()->user();
                $user->notify(new NuevaNotificacion(
                'Actualización de solicitud de ' . $solicitud->tipo,
                'El estado de tu solicitud cambió a ' . $solicitud->estado . '. Respondida por: ' . $admin->name,
                route('solicitudes.index'),
                $solicitud->codigo
                ));
            }
                
            $solicitud->save();
            
            return response()->json(['message' => 'La solicitud ha sido actualizada exitosamente.'], 200);            
        } catch (Exception $e) {
            return response()->json(['message' => 'Error al actualizar la solicitud: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Filter requests based on various criteria.
     *
     * This method retrieves requests from the database based on the filters
     * provided in the incoming request. It allows filtering by username,
     * request type, category, and status. The filtered results are then passed
     * to a view for display.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function filtrar (Request $request)
    {
        $tipoSolicitud = NULL;
        $categoriaArchivosCaja = NULL;
        
        $query = Solicitud::query();

       
        if($request->filled('codigo')){
            $query->where('codigo', 'like', '%' . $request->codigo . '%');
        }

        if($request->filled('nombre')){
            // -> 'usuario' es una función en el modelo solicitud (es la relación con la tabla usuario)
            $query->whereHas('usuario', function($q) use ($request) {

                $q->where('name', 'like', '%' . $request->nombre . '%');
            });
        }

        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        if ($request->filled('categoria')) {
            $query->where('categoria', $request->categoria);
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        
        $solicitudes = $query->with(['usuario', 'archivos'])->get();

       
        return view('solicitudes.indexAdmin', [
            'solicitudes' => $solicitudes,
            'tipoSolicitud' => $tipoSolicitud,
            'categoriaArchivosCaja' => $categoriaArchivosCaja,
        ]);
    }

    public function SolicitudUserUpdate (Request $request, $id_solicitud){
        try {
            // Buscar la solicitud por ID
            $solicitud = Solicitud::findOrFail($id_solicitud);

            // Validar los datos de la solicitud
            $request->validate([
                'comentarios' => 'required|string|max:400',
                'archivos.*' => 'nullable|file|mimes:pdf,doc,docx,jpeg,png',
            ]);


            $archivos_id = [];
            if ($request->hasFile('archivos')) {
                foreach ($request['archivos'] as $archivo) {
                    // Subir el archivo a Google Drive
                    $mesActual = date('F');
                    $userFolder = auth()->user()->name; // Subcarpeta personalizada por usuario
                    $fileName = $archivo->getClientOriginalName();
                    $filePath = "$mesActual/$userFolder/$fileName";
    
                    // Subida del archivo
                    $driveResponse = Gdrive::put($filePath, $archivo);
    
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
    
                    $archivo = ArchivoSolicitud::create([
                        'subido_por' => "usuario",
                        'solicitud_id' => $id_solicitud,
                        'nombre_archivo' => $fileName,
                        'ruta_descarga' => $fileDownload,
                        'ruta_archivo' => $fileUrl,
                        'tipo_archivo' => 'archivo_adjunto',
                    ]);

                    $archivos_id[] = $archivo->id;
                }
            }

            // Crear un nuevo registro en el historial
            SolicitudHistory::create([
                'user_id' => auth()->user()->id,
                'solicitud_id' => $id_solicitud,
                'archivos_id' => json_encode($archivos_id),
                'comentarios' => $request->comentarios, // Guardar el comentario del usuario
                'estado' => $solicitud->estado,
            ]);

            return redirect()->route('solicitudes.index')->with('success','Solicitud actualizada correctamente');

        } catch (Exception $e) {
            return redirect()->route('solicitudes.index')->with('error','Error al actualizar la solicitud');
            // return response()->json(['message' => 'Error al actualizar la solicitud: ' . $e->getMessage()], 500);
        }
    }

    public function showSolicitudUpdate ($solicitud_codigo){

        $solicitud = Solicitud::firstWhere('codigo',$solicitud_codigo);

        if (!$solicitud){
            abort(404);
        }
        
        return view('solicitudes.actualizar',compact('solicitud'));
    }
 
    public function showSolicitudHistory ($solicitud_codigo){
        // Buscar la solicitud por su código
        $solicitud = Solicitud::firstWhere('codigo',$solicitud_codigo);
        if (!$solicitud){
            abort(404);
        }

        $id_solicitud = $solicitud->id;
        // Obtener el historial de la solicitud
        $historial = SolicitudHistory::where('solicitud_id', $id_solicitud)
            ->orderBy('created_at', 'asc')
            ->get();

        $historial->load(['usuario','solicitud']);

        foreach ($historial as $registro) {
            $idsArchivos = json_decode($registro->archivos_id, true);
            $registro->archivos = ArchivoSolicitud::whereIn('id', $idsArchivos ?? [])->get();
        }

        // Cargar la relación con el suuario que creó la solicitud
        $solicitud->load('usuario');

        //  Verificar permisos
        if(Auth::user()->rol != 'administrador'){
            if ($solicitud->user_id !== Auth::id()) {
                abort(403, 'No tienes permiso para ver esta solicitud.');
            }
        }

        //Pasar los datos a la vista
        return view('solicitudes.history',compact('historial','solicitud'));
    }
}
