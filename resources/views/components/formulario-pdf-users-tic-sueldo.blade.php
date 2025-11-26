<div>
    @extends('layouts.PDF.formularios.formularioUsers')

    @section('page_name', 'TIC form')
    
    @section('empresa', 'T.l.C LTDA')
    
    @section('tipo', 'ANTICIPO SUELDO')

    @section('value', 'anticipo_sueldo')
    
    @section('parrafo')
        <p id="parrafo" style="width: 540px"> Autorizo a T.l.C LTDA, para descontar de mi salario la cantidad aprobada en <input type="number" id="cuotas" name="cuotas" disabled> <br> 
            partidas, comenzando  en la quincena de <input type="text" id="quincena" name="quincena" disabled> en caso de que mi contrato <br> fuera cancelado, autorizo a TIC LTDA, para descontar  el
            saldo  o saldos  adeudados, <br> de la liquidación de mis salarios, 
            prestaciones sociales o bonificaciones a que tenga <br> derecho, a la terminación de mi contrato. 
        </p>
    @endsection

    @section('libranza', 'INV.PICHINCHA')

    @section('route', route('formulario.users.tic.store.sueldo'))
</div>