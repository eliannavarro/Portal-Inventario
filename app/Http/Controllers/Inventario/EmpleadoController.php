<?php

namespace App\Http\Controllers\Inventario;

use App\Models\Empleado;
use Illuminate\Support\Facades\Auth;
use Exception;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
class EmpleadoController extends Controller
{
    public function index(){
        $empleados = Empleado::all();
        return view('inventarios.proveedores-usuarios.empleados.index', compact('empleados'));
    }
    public function showForm (){
        return view('inventarios.proveedores-usuarios.empleados.form');
    }

    public function store(Request $request){
        // Validar los datos
        $validateData = $request->validate([
            'nombre' => 'required|string|max:100',
            'cedula' => 'required|numeric|digits_between:1,10|unique:empleados,cedula',
            'area' => 'required|string|in:operativo,administrativo',
        ], [
            'nombre.required' => 'El campo nombre es obligatorio',
            'nombre.numeric' => 'El campo nombre debe ser una cadena ',
            'nombre.max' => 'El campo nombre no debe exceder los 100 caracteres',

            'cedula.required' => 'El campo cédula es obligatorio',
            'cedula.string' => 'El campo cédula debe ser un número',
            'cedula.digits' => 'La cédula no debe exceder los 10 caracteres',
            'cedula.unique' => 'La cédula ingresada ya está registrada',

            'area.required' => 'El campo area es obligatorio',
            'area.in' => 'Escoja un área válida',
        ]);

        // Crear el registro
        try {
            Empleado::create($validateData);
            
            return redirect()->route('inventarios.empleado.form')->with('success', 'Empleado registrado correctamente');
        } catch (Exception $e) {
            return redirect()->route('inventarios.empleado.form')->with('error', 'Error al registrar al empleado');
        }
    }


    public function destroy($cedula)
    {
        $empleado = Empleado::firstWhere('cedula', $cedula);

        /* Verifica si el usuario autenticado tiene el rol de administrador.
        * Si no, redirige con un mensaje de error.
        */
        if(!$empleado){
            return redirect()->route('inventarios.empleado.index')
                ->with('error', 'No se encontró el usuario.');
        }
        if (Auth::user()->rol !== 'administrador') {
            return redirect()->route('inventarios.empleado.index')
                ->with('error', 'No tienes permiso para realizar esta acción.');
        }

        // Si el usuario tiene el permiso, se elimina el usuario especificado.
        $empleado->delete();

        // Redirige a la lista de usuarios con un mensaje de éxito.
        return redirect()->route('inventarios.empleado.index')
            ->with('success', 'Empleado eliminado exitosamente');
    }
}
