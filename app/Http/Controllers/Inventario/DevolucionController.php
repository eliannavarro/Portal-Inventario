<?php
namespace App\Http\Controllers\Inventario;

use Illuminate\Http\Request;
use App\Models\Devolucion;
use App\Models\DetalleSalida;
use App\Models\Producto;
use App\Models\Salida;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;


class DevolucionController extends Controller
{
    public function index(Request $request)
    {
        $query = Salida::with(['detalleSalidas.producto', 'empleado', 'departamento']);
    
        if ($request->filled('salida_id')) {
            $query->where('id', $request->salida_id);
        }
    
        if ($request->filled('fecha_salida')) {
            $query->whereDate('fecha_salida', $request->fecha_salida);
        }
    
        if ($request->filled('empleado')) {
            $query->whereHas('empleado', function ($q) use ($request) {
                $q->where('nombre', 'like', '%' . $request->empleado . '%');
            });
        }
    
        $salidas = $query->get();
    
        return view('inventarios.devoluciones.index', compact('salidas'));
    }
    



    public function create(Request $request)
    {
        $salida_id = $request->query('salida_id');
        $salida = Salida::with(['empleado', 'detalleSalidas.producto'])->findOrFail($salida_id);

        return view('inventarios.devoluciones.create', compact('salida'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'devoluciones' => 'required|array',
            'devoluciones.*.cantidad' => 'required|integer|min:1',
            'devoluciones.*.motivo' => 'required|string|max:255',
            'devoluciones.*.estado' => 'required|in:devuelto,descartado',
        ]);

        foreach ($request->devoluciones as $detalle_id => $devolucionData) {
            $detalleSalida = DetalleSalida::findOrFail($detalle_id);
            $producto = Producto::findOrFail($detalleSalida->producto_id);

            // Obtener la cantidad total de devoluciones previas
            $totalDevuelto = $detalleSalida->devoluciones()->where('estado', 'devuelto')->sum('cantidad');

            // Verificar que no se exceda la cantidad de la salida
            $cantidadDisponible = $detalleSalida->cantidad - $totalDevuelto;

            if ($devolucionData['cantidad'] > $cantidadDisponible) {
                return redirect()->back()->with('error', "La cantidad a devolver excede la cantidad disponible para devolución en el producto {$producto->nombre}.");
            }

            // Crear la devolución
            Devolucion::create([
                'detalle_salida_id' => $detalle_id,
                'usuario_id' => Auth::id(),
                'cantidad' => $devolucionData['cantidad'],
                'motivo' => $devolucionData['motivo'],
                'estado' => $devolucionData['estado']
            ]);

            // Aumentar stock solo si el estado es "devuelto"
            if ($devolucionData['estado'] === 'devuelto') {
                $producto->increment('stock', $devolucionData['cantidad']);
            }
        }

        return redirect()->route('inventarios.devoluciones.index')->with('success', 'Devoluciones registradas correctamente.');
    }

    public function historial($salida_id)
    {
        $salida = Salida::with('empleado')->findOrFail($salida_id);

        $devoluciones = Devolucion::whereHas('detalleSalida', function ($query) use ($salida_id) {
            $query->where('salida_id', $salida_id);
        })->get();

        return view('inventarios.devoluciones.historial', compact('salida', 'devoluciones'));
    }



}
