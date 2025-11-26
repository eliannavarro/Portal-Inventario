<?php

namespace App\Http\Controllers\Inventario;

use App\Models\Producto;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class InventarioController extends Controller
{
    /**
     * Retorna la vista index
     * @return \Illuminate\Contracts\View\View
     */
    public function index()
    {
        return view('inventarios.index');
    }

    public function filtrar(Request $request)
    {
        // Query para los productos, filtrando primero por el departamento del usuario
        $query = Producto::where('departamento_id', auth()->user()->departamento_id);
    
        // Filtros adicionales
        // -> por nombre
        if ($request->filled('nombre')) {
            $query->where('nombre', 'like', '%' . $request->nombre . '%');
        }
        // -> por marca
        if ($request->filled('marca')) {
            $query->where('marca', 'like', '%' . $request->marca . '%');
        }
        // -> por empresa
        if ($request->filled('empresa')) {
            $query->where('empresa', 'like', '%' . $request->empresa . '%');
        }
    
        // Obtener productos filtrados
        $productos = $query->get();
    
        return view('inventarios.productos.index', compact('productos'));
    }
    
}
