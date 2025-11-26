<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use App\Notifications\NuevaNotificacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yaza\LaravelGoogleDriveStorage\Gdrive;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class DocumentoController extends Controller
{
    /**
     * Display the index page for documents, volantes, or certificados.
     *
     * This method checks the current route and retrieves the appropriate data
     * based on whether the user is accessing the documentos, volantes, or
     * certificados sections. It returns the corresponding view with the data.
     *
     * @param mixed $route
     * @param mixed $id
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    function index($route, $id = null)
    {

        /*
        |--------------------------------------------------------------------------
        | Handle documentos Route
        |--------------------------------------------------------------------------
        |
        | Check if the current route is for documentos. If so, retrieve the
        | documentos associated with the authenticated user and return the
        | documentos index view.
        |
        */
        if (request()->routeIs('documentos.index')) {
            $userId = Auth::user()->cedula;
            $documentos = Documento::where('user_id', $userId)
                ->where('tipo', '!=', 'transporte') // Excluir documentos de tipo "transporte"
                ->get();
            return view('documentos.index', compact('documentos'));
        }

        /*
        |--------------------------------------------------------------------------
        | Handle Volante Route
        |--------------------------------------------------------------------------
        |
        | Check if the current route is for volantes. If so, determine if the
        | request is to upload a new volante or to download one from the list.
        | Retrieve the user based on the provided ID and return the volantes
        | view.
        |
        */
        if (request()->routeIs('volante.index')) {
            // valida dentro de las rutas de volantes si es para subir un volante o descargar uno de la lista
            $user = User::where('cedula', $id)
                ->where('rol', 'usuario')
                ->first();

            if (!$user) {
                $user = new User();
                $user->cedula = null;
                $user->notFound = true;
            }
            return view('documentos.volantes', compact('user'));
        } else if (request()->routeIs('transporte.index')) {
            // valida dentro de las rutas de volantes si es para subir un volante o descargar uno de la lista
            $user = User::where('cedula', $id)
                ->where('rol', 'usuario')
                ->first();

            if (!$user) {
                $user = new User();
                $user->cedula = null;
                $user->notFound = true;
            }
            return view('documentos.transportes', compact('user'));
        } else {
            /*
            |--------------------------------------------------------------------------
            | Handle Certificados Route
            |--------------------------------------------------------------------------
            |
            | If the route is not for volantes, assume it is for certificados.
            | Retrieve the user based on the provided ID and return the
            | certificados view.
            |
            */
            $user = User::where('cedula', $id)
                ->where('rol', 'usuario')
                ->first();

            if (!$user) {
                $user = new User();
                $user->cedula = null;
                $user->notFound = true;
            }
            return view('documentos.certificados', compact('user'));
        }

    }

    /**
     * Store a newly uploaded document in Google Drive and create a record in the database.
     *
     * This method validates the incoming request, checks if the user exists,
     * uploads the files to Google Drive, sets public permissions, and saves
     * the document information in the database.
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    function store(Request $request)
    {

        /*
        |--------------------------------------------------------------------------
        | Validate Incoming Request
        |--------------------------------------------------------------------------
        |
        | Ensure that the request contains a valid cedula and files to upload.
        | The cedula must be an integer, and the files must be of specific
        | types (pdf, doc, docx, jpeg, png).
        |
        */
        $validatedData = $request->validate([
            'cedula' => 'required|integer',
            'archivos.*' => 'required|file|mimes:pdf,doc,docx,jpeg,png',
            'comentario' => 'nullable|max:400'
        ]);

        /*
        |--------------------------------------------------------------------------
        | Check User Existence
        |--------------------------------------------------------------------------
        |
        | Validate that the provided cedula corresponds to an existing user.
        | If the user does not exist, redirect back with an error message.
        |
        */
        if (!User::firstWhere('cedula', $validatedData['cedula'])) {
            return redirect()->back()->with('error', 'El usuario no existe.');
        }

        /*
        |--------------------------------------------------------------------------
        | Process Each Uploaded File
        |--------------------------------------------------------------------------
        |
        | Loop through each uploaded file, upload it to Google Drive, set
        | public permissions, and create a record in the database for each
        | uploaded document.
        |
        */
        foreach ($validatedData['archivos'] as $tipoArchivo => $archivo) {
            // Subir el archivo a Google Drive
            $userFolder = auth()->user()->name;
            $fileName = $archivo->getClientOriginalName();
            $filePath = "$userFolder/$fileName";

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
            } else {
                $fileUrl = null;
            }

            /*
            |--------------------------------------------------------------------------
            | Determine Document Type
            |--------------------------------------------------------------------------
            |
            | Set the document type based on the current route. This will help
            | categorize the uploaded document correctly in the database.
            |
            */

            $tipo = '';
            // (request()->routeIs('volante.store')) ? $tipo='volante_pago' : $tipo='certificado';

            if (request()->routeIs('volante.store')) {
                $tipo = 'volante_pago';
            } else if (request()->routeIs('transporte.store')) {
                $tipo = 'transporte';
            } else {
                $tipo = 'certificado';
            }


            // Crear el registro de la subida del volante
            Documento::create([
                'user_id' => $validatedData['cedula'],
                'tipo' => $tipo,
                'descripcion' => $validatedData['comentario'],
                'nombre_archivo' => $fileName,
                'ruta_archivo' => $fileUrl,
            ]);
        }

        $user = User::firstWhere('cedula', $validatedData['cedula']);

        if ($user) {
            $user->notify(new NuevaNotificacion('Se te ha adjuntado un nuevo ' . $tipo, 'Revisa tu documento ', route('documentos.index')));
        }


        /*
        |--------------------------------------------------------------------------
        | Redirect with Success Message
        |--------------------------------------------------------------------------
        |
        | After processing all files, redirect back with a success message
        | indicating that the files were uploaded successfully.
        |
        */
        return redirect()->back()->with('success', 'Archivo cargado exitosamente.');
    }

    public function showTransportes($id)
    {
        $user = User::where('cedula', $id)->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Usuario no encontrado.');
        }

        // Verificar si el usuario autenticado es admin o no
        if (Auth::user()->rol === 'administrador') {
            // Si es administrador, mostrar solo los documentos en estado "modificado"
            $documentos = Documento::where('user_id', $id)
                ->where('tipo', 'transporte')
                ->where('estado', 'modificado')
                ->get();
        } else {
            // Si es usuario normal, mostrar solo los documentos en estado "pendiente"
            $documentos = Documento::where('user_id', $id)
                ->where('tipo', 'transporte')
                ->where('estado', 'pendiente')
                ->get();
        }

        return view('documentos.transportes_usuario', compact('user', 'documentos'));
    }


    public function descargarDocumento($id)
    {
        $documento = Documento::findOrFail($id);

        // Verificar si la URL es válida
        if (!$documento->ruta_archivo) {
            return redirect()->back()->with('error', 'El archivo no está disponible.');
        }

        // Obtener contenido del archivo
        $contenido = file_get_contents($documento->ruta_archivo);

        // Retornar respuesta con headers para descarga
        return response($contenido)
            ->header('Content-Type', 'application/octet-stream')
            ->header('Content-Disposition', 'attachment; filename="' . $documento->nombre_archivo . '"');
    }

    public function subirDocumento(Request $request, $id)
    {

        // Obtener el documento original
        $documento = Documento::findOrFail($id);

        // Obtener el archivo
        $archivo = $request->file('archivo_modificado');
        $nombreArchivo = time() . '_' . $archivo->getClientOriginalName();

        // Subir a Google Drive
        $rutaArchivo = Storage::disk('google')->putFileAs('', $archivo, $nombreArchivo);
        $urlArchivo = Storage::disk('google')->url($rutaArchivo);

        // Actualizar el mismo registro en la base de datos
        $documento->nombre_archivo = $nombreArchivo;
        $documento->ruta_archivo = $urlArchivo;
        $documento->descripcion = $request->input('comentario'); // Se usa el valor del formulario
        $documento->estado = 'modificado'; // Cambia el estado a "modificado"

        // Guardar cambios
        $documento->save();

        // Redirigir a la vista de transporte del usuario
        return redirect()->route('transporte.usuario.index', ['id' => $documento->user_id])
            ->with('success', 'Documento actualizado correctamente.');
    }

    public function mostrarFormulario($id)
    {
        $documento = Documento::findOrFail($id);
        return view('documentos.subir_documento', compact('documento'));
    }

    public function modificados()
    {
        $documentos = Documento::where('estado', 'modificado')->with('usuario')->get();
        return view('documentos.modificados', compact('documentos'));
    }
    

}