<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    <link rel="stylesheet" href="css/pdf.css">
    @vite('public/css/pdf.css')
    <title>@yield('page_name')</title>
</head>
<body>
    <style>
        span{
            font-weight: bold;
            font-size: 20px;
            border-bottom: 1px solid black;
            transform: translateY(3px);
        }
    </style>    

    <div class="container2">
    <form action="">
    <div class="title">@yield('empresa')</div>
    
    <div class="tipo"> 
        <div class="item"><label>{!! ($datos['tipo'] == 'solicitud_prestamo') ? '<span>X</span>' : '__' !!}  SOLICITUD DE PRESTAMO</label></div> 
        <div class="item"><label>{!! ($datos['tipo'] == 'anticipo_arriendo_moto') ? '<span>X</span>' : '__' !!}  ANTICIPO DE ARRIENDO DE MOTO</label></div>
        <div class="item"><label>{!! ($datos['tipo'] == 'anticipo_sueldo') ? '<span>X</span>' : '__' !!}  ANTICIPO SUELDO</label></div>
    </div>
    
        <div class="item">
            <label>NOMBRE: <input type="text" name="name" id="name" value="{{$datos['name']}}"></label>
            <label>C.C: <input type="text" name="cedula" id="cedula" value="{{$datos['cedula']}}" ></label>
        </div>
        
        <div class="item">
            <label>VALOR SOLICITADO: <input type="text" name="valor_solicitado" id="solicitado" value="{{$datos['valor_solicitado']}}" ></label>
            <label>DESC. SUGERIDO: <input type="text" name="descuento_sugerido" id="sugerido" value="{{$datos['descuento_sugerido']}}"></label>
        </div>
        <div class="item"><label>PROPOSITO: <br> <textarea class="textarea-style" name="proposito">{{$datos['proposito']}}</textarea> </label></div>
            
        <p>Autorizo a @yield('empresa'), para descontar de mi salario la cantidad aprobada en <input type="number" id="cuotas" name="cuotas" value="{{$datos['cuotas']}}"> partidas, comenzando  en la <br>quincena 
            de <input type="text" id="quincena" name="quincena" value="{{$datos['quincena']}}"> en caso de que mi contrato fuera cancelado, autorizo a R.I.B. LOGISTICAS S.A.S, para descontar  el <br>
            saldo  o saldos  adeudados, de la liquidación de mis salarios, <br>
            prestaciones sociales o bonificaciones a que tenga derecho, a la terminación de mi contrato. 
        </p>


        <div class="items">
            <div class="item">
                <label>EL EMPLEADO:<input type="text" name="empleado" id="empleado" value="{{$datos['empleado']}}"></label>
            </div>
            <div class="item">
                <label>FECHA: <input class="date" type="text" name="fecha" id="fecha" value="{{$datos['fecha']}}"></label>
            </div>
        </div>
	
        <div class="empresa">
            <div class="title">PARA USO DE LA EMPRESA</div>

            <div class="line">
                <div class="item">
                    <label>Saldo a cargo del Empleado $<input type="text" name="saldo_empleado" id="saldo_empleado" value="{{$datos['saldo_empleado']}}" ></label>
                </div>
                <div class="item">
                    <label>Vencimiento<input type="text" name="vencimiento" id="vencimiento" value="{{$datos['vencimiento']}}">
                    </label>
                </div>
            </div>
        
            <div class="line">
                <div class="item">
                    <label>Pagos quincenales $<input type="text" name="pagos_quincenales" id="quincenales" value="{{$datos['pagos_quincenales']}}"></label>
                </div>
                <div class="item">
                    <label>Fecha de Entrada <input class="date" type="text" name="fecha_entrada" id="entrada" value="{{$datos['fecha_entrada']}}" ></label>
                </div>
            </div>

            <div class="line">
                <div class="item"><label>Salario $ <input type="text" name="salario" id="salario" value="{{$datos['salario']}}"></label></div>
            </div> 
            <br><br>

            <div class="line">
                <div class="item" id="firma">Firma Responsable del Informe:</div>
                <div class="item" id="fecha2"><label>Fecha: <input class="date" type="text" name="fecha2" id="fecha3" value="{{$datos['fecha2']}}"></label></div>
            </div>
            <div class="line">
                <div class="item">
                    <label>APROBADO: {!! ($datos['aprobado'] == 'si') ? '<span>X</span>' : '__' !!}</label>
                </div>
                <div class="item">
                    <label>NO APROBADO: {!! ($datos['aprobado'] == 'no') ? '<span>X</span>' : '__' !!}</label>
                </div>
                <div class="item"><label>FIRMA: <input type="text" name="" id="firma3" value="{{$datos['firma']}}" ></label></div>
            </div>
 
            <div class="line">
                <div class="item"><label>CANTIDAD APROBADA:<input type="text" name="cantidad_aprobada" id="aprobada" value="{{$datos['cantidad_aprobada']}}"></label></div>
            </div>	

            <div class="line">
                <div class="item" id="para-pagos">PARA PAGOS:</div>
            </div>

            <div class="line">
                <div class="item"><label>QUINCENALES: {!! ($datos['periodo'] == 'quincenales') ? '<span>X</span>' : '__' !!}</label></div>
                <div class="item"><label>MENSUALES:  {!! ($datos['periodo'] == 'mensuales') ? '<span>X</span>' : '__' !!}</label></div>
                <div class="item"><label>A PARTIR DE:<input type="text" name="a_partir_de" id="partir" value="{{$datos['a_partir_de']}}"></label></div>
            </div>

            <div class="line">
                <div class="item" id="nuevos-descuentos"><label>NUEVOS DESCUENTOS: <input type="text" name="nuevos_descuentos" id="partir" value="{{$datos['nuevos_descuentos']}}" ></label></div>
            </div>

        </div>
    

        <div id="title">
            <div id="cuota-mensual">CUOTA MENSUAL</div>
            <div id="saldo">SALDO</div>
        </div>   
        <div id="libranzas">LIBRANZAS:</div>
        <div class="line">
            <div>
                <label>COMFENALCO <input type="text" name="comfenalco_cuota" id="raya1" placeholder="$" value="{{$datos['comfenalco_cuota']}}"></label>
                <label><input type="text" name="comfenalco_saldo" value="{{$datos['comfenalco_saldo']}}"></label>
            </div>
        </div><br>
        <div class="line">
            <div>
                <label>COMBARRANQUILLA <input type="text" name="combarranquilla_cuota" id="raya2" placeholder="$" value="{{$datos['combarranquilla_cuota']}}"></label>
                <label><input type="text" name="combarranquilla_saldo" value="{{$datos['combarranquilla_saldo']}}"></label>
            </div><br>
        </div>
        <div class="line">
            <div>
                <label>OTROS<input type="text" name="otros_cuota" id="raya3" placeholder="$" value="{{$datos['otros_cuota']}}"></label>
                <label><input type="text" name="otros_saldo" value="{{$datos['otros_saldo']}}"></label>
            </div>
        </div>

        {{-- <div class="section">
            <label>REVISADO  POR:<input type="text" name="revisado_por_1" id="revisado" value="{{$datos['revisado_por_1']}}"></label>
            <label>REVISADO  POR:<input type="text" name="revisado_por_2" id="revisado" value="{{$datos['revisado_por_2']}}"></label>
        </div> --}}

        <div class="section">
            <label>APROBADO POR:<input type="text" name="aprobado_por" id="raya4" value="{{$datos['aprobado_por']}}"></label>
            <label>FECHA:<input class="date" type="date" name="fecha3" value="{{$datos['fecha3']}}"></label>
        </div>
    </form>
    </div>

</body>
</html>