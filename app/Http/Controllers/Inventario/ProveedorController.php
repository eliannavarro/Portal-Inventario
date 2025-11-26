<?php

namespace App\Http\Controllers\Inventario;

use App\Models\Proveedor;
use Illuminate\Support\Facades\Auth;
use Exception;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
class ProveedorController extends Controller
{
    public function index(){
        $proveedores = Proveedor::all();
        return view('inventarios.proveedores-usuarios.proveedores.index', compact('proveedores'));
    }
    public function showForm (){
        return view('inventarios.proveedores-usuarios.proveedores.form');
    }

    public function store(Request $request){
        // Validar los datos
        $validateData = $request->validate([
            'nombre' => 'required|string|max:100',
            'servicio_prestado' => 'required|string|max:100',
            'direccion' => 'required|string|max:255',
            'cod_pais' => 'required|numeric|digits_between:1,5',
            'telefono' => 'required|numeric|digits_between:7,15|unique:proveedores,telefono',
            'correo' => 'required|email|max:255|unique:proveedores,correo',
            'representante' => 'required|string|max:100',
        ], [
            'nombre.required' => 'El campo nombre es obligatorio.',
            'nombre.string' => 'El campo nombre debe ser una cadena.',
            'nombre.max' => 'El campo nombre no debe exceder los 100 caracteres.',
        
            'servicio.required' => 'El campo servicio es obligatorio.',
            'servicio.string' => 'El servicio debe ser una cadena de texto.',
            'servicio.max' => 'El servicio no debe exceder los 100 caracteres.',
        
            'direccion.required' => 'El campo dirección es obligatorio.',
            'direccion.string' => 'La dirección debe ser una cadena de texto.',
            'direccion.max' => 'La dirección no debe exceder los 255 caracteres.',
        
            'cod_pais.required' => 'El código de país es obligatorio.',
            'cod_pais.numeric' => 'El código de país debe ser un número.',
            'cod_pais.digits_between' => 'El código de país debe tener entre 1 y 5 dígitos.',
        
            'telefono.required' => 'El campo teléfono es obligatorio.',
            'telefono.numeric' => 'El teléfono debe ser un número.',
            'telefono.digits_between' => 'El teléfono debe tener entre 7 y 15 dígitos.',
            'telefono.unique' => 'El número de teléfono ya está registrado.',
        
            'correo.required' => 'El campo correo es obligatorio.',
            'correo.email' => 'Debe ingresar un correo electrónico válido.',
            'correo.max' => 'El correo no debe exceder los 255 caracteres.',
            'correo.unique' => 'El correo ingresado ya está registrado.',
        
            'representante.required' => 'El campo representante es obligatorio.',
            'representante.string' => 'El representante debe ser una cadena de texto.',
            'representante.max' => 'El nombre del representante no debe exceder los 100 caracteres.',
        ]);
        // Crear el registro
        try {
            Proveedor::create($validateData);
            
            return redirect()->route('inventarios.proveedor.form')->with('success', 'Proveedor registrado correctamente');
        } catch (Exception $e) {
            return redirect()->route('inventarios.proveedor.form')->with('error', 'Error al registrar proveedor');
        }
    }

    public function destroy($id)
    {
        $proveedor = Proveedor::find($id);

        /* Verifica si el usuario autenticado tiene el rol de administrador.
        * Si no, redirige con un mensaje de error.
        */
        if(!$proveedor){
            return redirect()->route('inventarios.proveedor.index')
                ->with('error', 'No se encontró el usuario.');
        }
        if (Auth::user()->rol !== 'administrador') {
            return redirect()->route('inventarios.proveedor.index')
                ->with('error', 'No tienes permiso para realizar esta acción.');
        }

        // Si el usuario tiene el permiso, se elimina el usuario especificado.
        $proveedor->delete();

        // Redirige a la lista de usuarios con un mensaje de éxito.
        return redirect()->route('inventarios.proveedor.index')
            ->with('success', 'Empleado eliminado exitosamente');
    }
}
