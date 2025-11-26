<div>
    @extends('layouts.PDF.formularios.formularioUsers')

    @section('page_name', 'RIB form')
    
    @section('empresa', 'R.I.B LOGISTICAS S.A.S')
    
    @section('tipo', 'ANTICIPO SUELDO')

    @section('value', 'anticipo_sueldo')

    @section('parrafo')
        <p id="parrafo" style="font-size: 11px; width:100%;"> Autorizo a R.I.B LOGISTICAS S.A.S, para descontar de mi salario la cantidad aprobada en <input type="number" id="cuotas" name="cuotas" disabled> partidas, comenzando  en la <br>quincena 
            de <input type="text" id="quincena" name="quincena" disabled> en caso de que mi contrato fuera cancelado, autorizo a TIC LTDA, para descontar  el <br>
            saldo  o saldos  adeudados, de la liquidación de mis salarios, <br>
            prestaciones sociales o bonificaciones a que tenga derecho, a la terminación de mi contrato.
        </p>
    @endsection

    @section('libranza', 'COMFENALCO')

    @section('route', route('formulario.users.rib.store.sueldo'))
</div>