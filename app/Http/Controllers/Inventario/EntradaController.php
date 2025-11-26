<?php

namespace App\Http\Controllers\Inventario;

use App\Models\DetalleEntrada;
use App\Models\Entrada;
use App\Models\Producto;
use App\Models\Proveedor;
use Illuminate\Support\Facades\Auth;
use DB;
use Exception;
use Illuminate\Http\Request;
use Throwable;
use App\Http\Controllers\Controller;
class EntradaController extends Controller
{
    public function showEntrada()
    {
        $productos = Producto::all();

        return view('inventarios.entrada.entrada', compact('productos'));
    }

    public function showEntradaForm()
    {
        // $departamentos = Departamento::all();
        $departamentos = Auth::user()->departamento->id;

        $productos = Producto::where('departamento_id', $departamentos)->get();

        $proveedores = Proveedor::all();

        return view('inventarios.entrada.entradaFormFinal', compact('productos', 'proveedores'));
    }

    public function storeEntrada(Request $request)
    {
        try {
            $validateData = $request->validate([
                'proveedor_id' => 'required|numeric|exists:proveedores,id',
                // 'departamento_id' => 'required|exists:departamentos,id',
                'empresa' => 'required|string|in:TIC,RIB',
                'fecha_entrada' => 'required|date',
                'productos' => 'required|array',
                'productos.*.id' => 'required|exists:productos,id',
                'productos.*.cantidad' => 'required|numeric|min:1',
                'productos.*.observacion' => 'nullable|string|max:255',
            ], [
                'departamento_id' => 'Elija un departamento válido',
                'id_proveedor.required' => 'El campo proveedor es obligatorio',
                'id_proveedor.numeric' => 'El campo proveedor debe ser un número',
                'id_proveedor.exists' => 'El proveedor no existe en la lista',
                'empresa.required' => 'El campo empresa es obligatorio',
                'fecha_entrada' => 'Ingrese una fecha válida',
                'productos.required' => 'Debe seleccionar al menos un producto',
                'productos.*.id.required' => 'El producto es obligatorio',
                'productos.*.id.exists' => 'El producto seleccionado no existe',
                'productos.*.cantidad.required' => 'La cantidad es obligatoria',
                'productos.*.cantidad.numeric' => 'La cantidad debe ser un número',
                'productos.*.cantidad.min' => 'La cantidad debe ser mayor a 0',
                'productos.*.observacion.string' => 'La observación debe ser un texto válido',
                'productos.*.observacion.max' => 'La observación no puede exceder los 255 caracteres',
            ]);

            // Crear el registro
            $entrada = new Entrada();

            $entrada->empresa = $validateData['empresa'];
            $entrada->user_id = Auth::user()->id;
            $entrada->departamento_id = Auth::user()->departamento->id;
            $entrada->proveedor_id = $validateData['proveedor_id'];
            $entrada->fecha_entrada = $validateData['fecha_entrada'];
            $entrada->save();

            // Procesar los productos y guardarlos en `detalle_entrada`
            foreach ($validateData['productos'] as $productoData) {
                $producto = Producto::find($productoData['id']);

                // Validar que la empresa del producto coincida con la empresa de la entrada
                if ($producto->empresa !== $validateData['empresa']) {
                    throw new Exception("El producto {$producto->nombre} no pertenece a la empresa seleccionada.");
                }

                // Registrar en detalle_entrada
                DetalleEntrada::create([
                    'entrada_id' => $entrada->id,
                    'producto_id' => $productoData['id'],
                    'cantidad' => $productoData['cantidad'],
                    'observacion' => $productoData['observacion'] ?? '',
                ]);

                // Actualizar stock
                $producto->stock += $productoData['cantidad'];
                $producto->save();
            }

            // Confirmar la transacción
            DB::commit();

            return redirect()->back()->with('success', 'Salida de productos registrada correctamente')->withInput();

        } catch (Throwable $e) {
            // Revertir cambios si algo falla
            DB::rollBack();

            return redirect()->back()->with('error', 'Ocurrió un error realizando la entrada del producto: ' . $e->getMessage())->withInput();
        }
    }

    public function obtenerDetallesEntrada($entrada_id)
    {
        try {
            // Buscar la entrada por ID en lugar de usar model binding
            $entrada = Entrada::with(['departamento', 'user', 'proveedor', 'detalleEntradas'])
                ->findOrFail($entrada_id);
            
            $productos = [];
            $detalles = $entrada->detalleEntradas;
            $detalles->load('producto');

            foreach ($detalles as $detalle) {
                $productos[] = [
                    'producto' => $detalle->producto->nombre,
                    'codigo' => $detalle->producto->codigo,
                    'observacion' => $detalle->observacion,
                    'marca' => $detalle->producto->marca,
                    'cantidad' => $detalle->cantidad,
                    'categoria' => $detalle->producto->categoria,
                    'departamento' => $entrada->departamento->nombre ? $entrada->departamento->nombre : 'No especificado'
                ];
            }


            // Preparar los datos para la respuesta
            $datos = [
                'entrada' => [
                    'id' => $entrada->id,
                    'fecha_entrada' => $entrada->fecha_entrada,
                    'empresa' => $entrada->empresa,
                    'departamento' => $entrada->departamento ? [
                        'nombre' => $entrada->departamento->nombre
                    ] : null,
                    'user' => $entrada->user ? [
                        'name' => $entrada->user->name
                    ] : null,
                    'proveedor' => $entrada->proveedor ? [
                        'nombre' => $entrada->proveedor->nombre,
                        'correo' => $entrada->proveedor->correo ?? 'No disponible'
                    ] : null,
                    'observaciones' => $entrada->observaciones ?? 'Sin observaciones'
                ],
                'productos' => $productos
            ];
            
            
            return response()->json($datos);
            
        } catch (Exception $e) {
            \Log::error('Error en obtenerDetalles: ' . $e->getMessage());
            return response()->json(['error' => 'Error al cargar los detalles'], 500);
        }
    }

    public function entradasIndex()
    {
        $entradas = Entrada::all();

        $entradas = Entrada::where('departamento_id', auth()->user()->departamento_id)->get();

        $entradas->load('producto', 'user', 'proveedor');

        return view('inventarios.entrada.index', compact('entradas'));
    }
}
