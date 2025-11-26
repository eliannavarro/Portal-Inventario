<?php

namespace App\Http\Controllers\Inventario;

use App\Models\DetalleSalida;
use App\Models\Empleado;
use App\Models\Producto;
use App\Models\Salida;
use Barryvdh\DomPDF\Facade\Pdf;
use DB;
use Exception;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
class SalidaController extends Controller
{
    /**
     * Visualizar la vista index donde se litarán todas las salidas de productos en formato tabla
     * también se encarga de enviar los datos necesarios para que se vea el formato de entrega correcto
     * @return \Illuminate\Contracts\View\View
     */
    public function salidasIndex()
    {
        // Obtener el usuario autenticado
        $user = auth()->user();

        // Obtener todas las salidas del departamento del usuario con sus relaciones
        $salidas = Salida::where('departamento_id', $user->departamento_id)->get();

        $salidas->load('empleado', 'departamento', 'user', 'producto', 'detalleSalidas');

        // Determinar la ruta según el departamento del usuario
        $rutaPdf = match ($user->departamento_id) {
            1 => 'inventarios.formato_entrega.pdf',
            2 => 'inventarios.formato_entrega_tec.pdf',
            3 => 'inventarios.acta_entrega_compras.pdf',
            default => 'FALTA ESTA RUTAAAAA EN SALIDAS INDEX INVENTARIO CONTROLLER',
        };


        return view('inventarios.salida.index', compact('salidas', 'rutaPdf'));
    }
public function showSalidaForm()
{
    $empleados = Empleado::all();
    $productos = Producto::where('departamento_id', auth()->user()->departamento_id)->get();

    return view('inventarios.salida.salidaForm', compact('productos', 'empleados'));
}
public function storeSalida(Request $request)
{
    $validateData = $request->validate([
        'empresa' => 'required|in:RIB,TIC', // ← AGREGAR ESTA LÍNEA
        'empleado_id' => 'required|exists:empleados,id',
        'dotacion' => 'numeric|in:1,2,3|nullable',
        'entrega' => 'nullable|array',
        'entrega.*' => 'in:dotacion,E.P.P',
        'fecha_salida' => 'required|date',
        'productos' => 'required|array',
        'productos.*.id' => 'required|exists:productos,id',
        'productos.*.cantidad' => 'required|numeric|min:1',
        'productos.*.observacion' => 'nullable|string|max:255',
    ], [
        'empresa.required' => 'Seleccione la empresa de la que salen los productos', // ← Mensaje de error
        'empresa.in' => 'La empresa debe ser RIB o TIC',
        // ... tus otros mensajes de error ...
    ]);

    try {
        DB::beginTransaction();

        // Validar stock
        foreach ($validateData['productos'] as $productoData) {
            $producto = Producto::find($productoData['id']);
            if (!$producto) {
                throw new \Exception("El producto con ID {$productoData['id']} no existe.");
            }
            if ($producto->stock < $productoData['cantidad']) {
                throw new \Exception("Stock insuficiente para el producto {$producto->nombre}");
            }
        }

        // Crear la salida - USAR LA EMPRESA DEL FORMULARIO
        $salida = new Salida();
        $salida->user_id = Auth::id();
        $salida->empleado_id = $validateData['empleado_id'];
        $salida->departamento_id = Auth::user()->departamento_id;
        $salida->empresa = $validateData['empresa']; // ← CAMBIAR ESTA LÍNEA
        $salida->entrega = isset($validateData['entrega']) ? json_encode($validateData['entrega']) : null;
        $salida->dotacion = $validateData['dotacion'] ?? null;
        $salida->fecha_salida = $validateData['fecha_salida'];
        $salida->save();
        // ... resto de tu código para detalle salidas
  foreach ($validateData['productos'] as $productoData) {
            $producto = Producto::find($productoData['id']);
            
            // Crear detalle de salida
            DetalleSalida::create([
                'salida_id' => $salida->id,
                'producto_id' => $productoData['id'],
                'cantidad' => $productoData['cantidad'],
                'observacion' => $productoData['observacion'] ?? '',
            ]);

            // Descontar del stock
            $producto->stock -= $productoData['cantidad'];
            $producto->save();
        }
        DB::commit();
        return redirect()->back()->with('success', 'Salida de productos registrada correctamente');

    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()->with('error', $e->getMessage());
    }
}

    public function obtenerDetallesSalida($salida_codigo)
    {
        try {
            $salida = Salida::where('codigo', $salida_codigo)->first();

            if(!$salida){
                return response()->json(['error' => 'Error al cargar los detalles'], 500);
            }

            $salida->load('departamento', 'user', 'empleado', 'detalleSalidas');
                
            $productos = [];
            $detalles = $salida->detalleSalidas;
            $detalles->load('producto');

            foreach ($detalles as $detalle) {
                $productos[] = [
                    'producto' => $detalle->producto->nombre,
                    'codigo' => $detalle->producto->codigo,
                    'observacion' => $detalle->observacion,
                    'marca' => $detalle->producto->marca,
                    'cantidad' => $detalle->cantidad,
                    'categoria' => $detalle->producto->categoria,
                    'departamento' => $salida->departamento->nombre ? $salida->departamento->nombre : 'No especificado'
                ];
            }


            // Preparar los datos para la respuesta
            $partes = explode('-', $salida->codigo);
            $numero = $partes[2] ?? null;
            
            $datos = [
                'salida' => [
                    'id' => $numero,
                    'codigo' => $salida->codigo,
                    'fecha_salida' => $salida->fecha_salida,
                    'empresa' => $salida->empresa,
                    'departamento' => $salida->departamento ? [
                        'nombre' => $salida->departamento->nombre
                    ] : null,
                    'user' => $salida->user ? [
                        'name' => $salida->user->name
                    ] : null,
                    'empleado' => $salida->empleado ? [
                        'name' => $salida->empleado->nombre
                    ] : null,
                    'observaciones' => $salida->observaciones ?? 'Sin observaciones',
                    'dotacion' => $salida->dotacion ?? null,
                    'entrega' => $salida->entrega ?? null
                ],
                'productos' => $productos
            ];
            
            
            return response()->json($datos);
            
        } catch (Exception $e) {
            \Log::error('Error en obtenerDetalles: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

        /**
     * Función para retornar el pdf del formato de entrega para RRHH
     * @param mixed $salida_codigo
     * @return \Illuminate\Http\Response
     */
    public function generarFormatoEntrega($salida_codigo)
    {
        // Variable para la empresa
        $empresa = '';
        // Obtener la salida por su ID
        $salida = Salida::where('codigo', $salida_codigo)->first();
        if(!$salida){
            abort(403, 'No se encontraron detalles de salida con productos asociados.');
        }

        $salida->load('empleado', 'detalleSalidas.producto');
        // Verificar que haya detalles de salida con productos asociados
        if ($salida->detalleSalidas->isEmpty()) {
            abort(404, 'No se encontraron detalles de salida con productos asociados.');
        }

        if ($salida->empresa === 'RIB') {
            $empresa = 'R.I.B. LOGISTICAS S.A.S.';
        } else if ($salida->empresa === 'TIC') {
            $empresa = 'T.I.C. LTDA';
        }

        // Pasar los datos a la vista
        return Pdf::loadView('inventarios.salida.pdf.formato_entrega', compact('salida', 'empresa'))
            ->stream('formato_entrega_' . $salida_codigo . '.pdf');
    }
}
