<?php

namespace App\Http\Controllers\Inventario;

use App\Models\Departamento;
use App\Models\Producto;
use Exception;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
class ProductoController extends Controller
{
    public function indexProductos()
    {
        $productos = Producto::where('departamento_id', auth()->user()->departamento_id)->get();
        return view('inventarios.productos.index', compact('productos'));
    }

    /**
     * Retorna el formulario para ingresar un nuevo producto a stock
     * @return \Illuminate\Contracts\View\View
     */
    public function showCreateForm()
    {
        $categorias = Producto::getCategorias();
        $departamentos = Departamento::all();
        return view('inventarios.create', compact('categorias', 'departamentos'));
    }

    /**
     * Función store para guardar un nuevo producto en la base de datos
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validar los datos
        $validateData = $request->validate([
            'empresa' => 'required|in:RIB,TIC',
            'nombre' => 'required|string|max:100',
            'descripcion' => 'required|string|max:255',
            'marca' => 'required|string|max:50',
            'categoria' => 'required|string|max:50',
            'departamento_id' => 'required|int|exists:departamentos,id',
            'stock_min' => 'required|integer'
        ], [
            'nombre.required' => 'El campo nombre es obligatorio',
            'nombre.string' => 'El campo nombre debe ser una cadena de texto',
            'nombre.max' => 'No debe exceder los 100 caracteres',

            'descripcion.required' => 'El campo descripción es obligatorio',
            'descripcion.string' => 'El campo descripción debe ser una cadena de texto',
            'descripcion.max' => 'No debe exceder los 255 caracteres',

            'marca.required' => 'El campo marca es obligatorio',
            'marca.string' => 'El campo marca debe ser una cadena de texto',
            'marca.max' => 'No debe exceder los 50 caracteres',

            'categoria.required' => 'El campo categoría es obligatorio',
            'categoria.string' => 'El campo categoría debe ser una cadena de texto',
            'categoria.max' => 'No debe exceder los 50 caracteres',
        ]);


        // Normalizar los datos antes de guardarlos
        $validateData['nombre'] = self::limpiarTexto($validateData['nombre']);
        $validateData['descripcion'] = self::limpiarTexto($validateData['descripcion']);
        $validateData['marca'] = self::limpiarTexto($validateData['marca']);
        $validateData['categoria'] = self::limpiarTexto($validateData['categoria']);
        $validateData['departamento_id'] = self::limpiarTexto($validateData['departamento_id']);
        // $validateData['empresa'] = self::limpiarTexto($validateData['empresa']);
        // dd($validateData);

        // Crear el registro
        try {
            $coincidencia = Producto::where('nombre', $validateData['nombre'])
                ->where('marca', $validateData['marca'])
                ->where('empresa', $validateData['empresa'])
                ->exists();

            if ($coincidencia) {
                return redirect()->route('inventarios.create.show')->with('error', 'El producto ya existe en el inventario para esta empresa');
            }

            Producto::create($validateData);
            return redirect()->route('inventarios.index')->with('success', 'Producto creado correctamente');

        } catch (Exception $e) {
            return redirect()->route('inventarios.create.show')->with('error', 'Error al crear el producto');
        }
    }

        /**
     * Función para limpiar los textos.
     * @param mixed $texto
     * @return string
     */
    private static function limpiarTexto($texto)
    {
        $texto = trim($texto);
        $texto = preg_replace('/\s+/', ' ', $texto);
        $texto = ucwords(strtolower($texto));
        $texto = strip_tags($texto); // Eliminar etiquetas HTML
        $texto = htmlspecialchars($texto, ENT_QUOTES, 'UTF-8'); // Convertir caracteres especiales en entidades HTML
        return $texto;
    }
}
