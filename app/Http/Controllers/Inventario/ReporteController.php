<?php

namespace App\Http\Controllers\Inventario;

use App\Models\Salida;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;

class ReporteController extends Controller
{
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

    public function formatoEntrega($salida_codigo)
    {
        $salida = Salida::where('codigo', $salida_codigo)->first();

        $salida->load(['empleado', 'detalleSalidas.producto']);

        if(request()->routeIs('inventarios.formato_entrega_tec.pdf')) {
            return Pdf::loadView('inventarios.salida.pdf.formato_entrega_tecnologico', compact('salida'))
            ->stream('formato_entrega_tecnologico_' . $salida_codigo . '.pdf');
        } else {
            return Pdf::loadView('inventarios.salida.pdf.acta_entrega_compras', compact('salida'))
            ->stream('acta_entrega_compras_' . $salida_codigo . '.pdf');
        }
    }
    public function nuevoFormatoEntrega($salida_codigo)
{
    $salida = Salida::where('codigo', $salida_codigo)->first();
    $salida->load(['empleado', 'detalleSalidas.producto']);

    return Pdf::loadView('inventarios.salida.pdf.formato_entrega_tec_inven', compact('salida'))
        ->stream('nuevo_formato_' . $salida_codigo . '.pdf');
}
}
