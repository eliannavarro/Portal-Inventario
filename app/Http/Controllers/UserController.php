<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Storage;
use Yaza\LaravelGoogleDriveStorage\Gdrive;


use App\Notifications\NuevaNotificacion;

class UserController extends Controller
{
    /**
     * Retorna la vista para ver los usuarios existentes.
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function index()
    {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    /**
     * Retorna un formulario para crear un nuevo usuario
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function create()
    {
        $departamentos = Departamento::all();

        return view('users.create', compact('departamentos'));
    }

    /**
     * Crear un nuevo usuario y lo guarda en la base de datos correspondiente
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Verifica que solo los usuarios con rol 'administrador' puedan crear nuevos usuarios.
        if (Auth::user()->rol !== 'administrador') {
            // Si el usuario no es administrador, redirige a la lista de usuarios con un mensaje de error.
            return redirect()->route('users.index')
                ->with('error', 'No tienes permiso para realizar esta acción.');
        }

        // Valida los datos enviados en la solicitud según las reglas definidas.
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'password' => 'required|string|min:6|confirmed',
            'cedula' => 'required|numeric|unique:users,cedula|digits_between:5,10',
            'rol' => 'required|in:usuario,administrador',
            'telefono' => 'nullable|numeric|digits:10',
            'direccion' => 'nullable|string|max:255',
            'ciudad' => 'nullable|string|max:255',
            'departamento_id' => 'required|exists:departamentos,id',
        ]);



        // Crea un nuevo usuario en la base de datos con los datos proporcionados en la solicitud.
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'cedula' => $request->cedula,
            'rol' => $request->rol,
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
            'ciudad' => $request->ciudad,
            'url_avatar' => $request->url_avatar,
            'departamento_id' => $request->departamento_id,
        ]);


        // redirecciona al index (donde se muestran todos los usuarios) junto un mensaje de que se creó exitosamente
        return redirect()->route('users.index')
            ->with('success', 'Usuario creado exitosamente');
    }

    /**
     * Retorna la vista para editar un usuario, junto los datos de user enviado por compact
     * (compact manda datos a una vista)
     * @param \App\Models\User $user
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function edit(User $user)
    {
        if(Auth::user()->rol=='usuario'){
            $user = Auth::user();
        }

        $user->load('departamento');

        $departamentos = Departamento::all();
        
        return view('users.edit', compact('user', 'departamentos'));

    }

    public function update(Request $request, User $user)
    {
        // Verifica si el usuario autenticado tiene permiso para realizar la acción
        if (Auth::user()->rol !== 'administrador'  && Auth::user()->cedula !== $user->cedula) {
            return redirect()->route('users.index')
                ->with('error', 'No tienes permiso para realizar esta acción.');
        }

        // Reglas de validación
        $rules = [
            'name' => 'nullable|string|regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/',
            'cedula' => 'nullable|numeric|',
            'departamento_id' => 'nullable|numeric|exists:departamentos,id',
            'telefono' => 'nullable|digits:10',
            'email' => 'nullable|email',
            'direccion' => 'nullable|string|max:255',
            'ciudad' => 'nullable|string|max:255',
            'foto_perfil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];

        // Añade la regla para la contraseña si se incluye en la solicitud
        if ($request->filled('password')) {
            $rules['password'] = 'required|string|min:6|confirmed';
        }

        // Valida los datos de la solicitud
        $validatedData = $request->validate($rules);

        // Manejo de la imagen (si se subió)
        $fileUrl = $user->url_avatar; // Mantiene la URL existente si no se sube una nueva imagen

        if ($request->hasFile('foto_perfil')) {
            $imagen = $request->file('foto_perfil');
            $nombreImagen = $imagen->getClientOriginalName();

            $carpeta = 'imagenes/' . $user->name;
            $filePath = "$carpeta/$nombreImagen";

            if (Storage::disk('google')->exists($carpeta)) {
                $last_avatar = Storage::disk('google')->allFiles($carpeta);
                Storage::disk('google')->delete($last_avatar);
            }

            // Subir la imagen a Google Drive
            Gdrive::put($filePath, $imagen);

            // Obtener metadatos del archivo subido
            $disk = Storage::disk('google');
            $fileMetaData = $disk->getAdapter()->getService()->files->listFiles([
                'q' => "name='$nombreImagen'"
            ]);

            if (!empty($fileMetaData->getFiles())) {
                $fileId = $fileMetaData->getFiles()[0]->getId();

                // Establecer permisos públicos
                $permissions = new \Google\Service\Drive\Permission([
                    'type' => 'anyone',
                    'role' => 'reader',
                ]);
                $disk->getAdapter()->getService()->permissions->create($fileId, $permissions);

                // Generar la URL pública
                $fileUrl = "https://lh3.googleusercontent.com/d/$fileId";
            }
        }

        // Construye los datos actualizados del usuario

        $userData = [
            // 'departamento_id' => $validatedData['departamento_id'],
            'email' => $validatedData['email'],
            'telefono' => $validatedData['telefono'],
            'direccion' => $validatedData['direccion'],
            'ciudad' => $validatedData['ciudad'],
            'url_avatar' => $fileUrl, // Solo actualiza si hay una nueva imagen
        ];

        if(Auth::user()->rol=='administrador'){
            $userData['cedula']=$validatedData['cedula']; 
            $userData['name']=$validatedData['name'];
            $userData['departamento_id']=$validatedData['departamento_id'];
        }


        // Añade la contraseña si se incluyó en la solicitud
        if ($request->filled('password')) {
            $userData['password'] = Hash::make($validatedData['password']);
        }

        // Actualiza el usuario
        $user->update($userData);

        // Redirige con un mensaje de éxito
        $redirectRoute = Auth::user()->rol === 'administrador' ? 'users.index' : 'users.show';
        return redirect()->route($redirectRoute, $user)
            ->with('success', 'Usuario actualizado exitosamente.');
    }

    public function filtrar(Request $request)
    {
        // Query
        $query = User::query();

        // Filtros
        // -> por nombres
        if($request->filled('nombre')){
            $query->where('name', 'like', '%' . $request->nombre . '%');
        }
        // -> por cedula
        if($request->filled('cedula')){
            $query->where('cedula', 'like', '%' . $request->cedula . '%');
        }
        // -> por correo
        if($request->filled('correo')){
            $query->where('email', 'like', '%' . $request->correo . '%');
        }
        
        $users = $query->get();
        return view('users.index', ['users' => $users]);
    }

    /**
     * Retorna la vista para visualizar mi propio perfil con los datos
     * @param \App\Models\User $user
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function show(User $user)
    {
        $user->load('departamento');
        return view('users.profile', compact('user'));
    }

    /**
     * Eliminar un usuario específico
     * @param \App\Models\User $user
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(User $user)
    {
        /* Verifica si el usuario autenticado tiene el nombre de usuario 'sistemas'.
        * Si no, redirige con un mensaje de error.
        */
        if (Auth::user()->rol !== 'administrador' || $user->rol === 'administrador') {
            return redirect()->route('users.index')
                ->with('error', 'No tienes permiso para realizar esta acción.');
        }
        // Si el usuario tiene el permiso, se elimina el usuario especificado.
        $user->delete();

        // Redirige a la lista de usuarios con un mensaje de éxito.
        return redirect()->route('users.index')
            ->with('success', 'Usuario eliminado exitosamente');
    }

    // ASIGNACIÓN DE NOTIFICACIONES
    public function newNotification($title, $message = null, $url = null, $user_id)
    {
        $user = User::find($user_id);
    
        if ($user) { // Verificamos que el usuario exista
            $user->notify(new NuevaNotificacion($title, $message, $url));
        }
    }
    

    // public function markAsRead($id){
    //     $user = User::find($id);
    //     $user->unreadNotifications->markAsRead();
    //     return redirect()->back();
    // }
}
