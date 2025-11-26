<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    <link rel="stylesheet" href="css/pdf.css">
    {{-- @vite('public/css/pdf.css') --}}
    <title>@yield('page_name')</title>
</head>
<body>
    <style>
        span{
            font-weight: bold;
            font-size: 20px;
            border-bottom: 1px solid black;
            transform: translateY(3px);
            padding: 3px;
        }
    
        textarea{
            font-weight: 100;
        }
        #cedula{
            width: 250px;
        }
        #solicitado{
            width: 150px;
            margin-right: 33px;
        }
        .tipo{
            font-size: 15.4px;
        }
        /* #parrafo{
            width: 500px;
        } */
    </style>

        <div class="container2">
            <form action="">
                <div class="title">@yield('empresa')</div>
                <div class="tipo"> 
                    <div class="item"><label>{!! ($datos['tipo'] == 'solicitud_prestamo') ? '<span>X</span>' : '__' !!}  <strong>SOLICITUD DE PRESTAMO</strong></label></div> 
                    <div class="item"><label>{!! ($datos['tipo'] == 'anticipo_arriendo_moto') ? '<span>X</span>' : '__' !!}  <strong>ANTICIPO DE ARRIENDO DE MOTO</strong></label></div>
                    <div class="item"><label>{!! ($datos['tipo'] == 'anticipo_sueldo') ? '<span>X</span>' : '__' !!}  <strong>@yield('tipo')</strong></label></div>
                </div>

                <div id="second-container">
                    <div class="item">
                        <label> <strong>NOMBRE:</strong> <input type="text" name="name" id="name" value="{{$datos['name']}}" ></label>
                        <label> <strong>C.C:</strong> <input type="text" name="cedula" id="cedula" value="{{$datos['cedula']}}" ></label>
                    </div>
                    
                    <div class="item">
                        <label> <strong>VALOR SOLICITADO:</strong> <input type="text" name="valor_solicitado" id="solicitado" value="{{$datos['valor_solicitado']}}" ></label>
                        <label> <strong>DESC. SUGERIDO:</strong> <input type="text" name="descuento_sugerido" id="sugerido" ></label>
                    </div>
                    <div class="item"><label><strong>PROPOSITO:</strong><br> <textarea class="textarea-style" name="proposito">{{$datos['proposito']}}</textarea> </label></div>
                        
                    @if ($datos['categoria'] == 'prestamo_corporativo_tic_primas')
                    <p id="parrafo" style="width: 540px"> Autorizo a @yield('empresa'), para descontar de mi salario la cantidad aprobada en <input type="number" id="cuotas" name="cuotas" > <br> 
                        partidas, comenzando  en la quincena de <input type="text" id="quincena" name="quincena" > en caso de que mi contrato <br> fuera cancelado, autorizo a TIC LTDA, para descontar  el
                        saldo  o saldos  adeudados, <br> de la liquidación de mis salarios, 
                        prestaciones sociales o bonificaciones a que tenga <br> derecho, a la terminación de mi contrato. 
                    </p>
                    @else 
                    <p id="parrafo" style="font-size: 11px; width:100%;"> Autorizo a @yield('empresa'), para descontar de mi salario la cantidad aprobada en <input type="number" id="cuotas" name="cuotas" disabled> partidas, comenzando  en la <br>quincena 
                        de <input type="text" id="quincena" name="quincena" disabled> en caso de que mi contrato fuera cancelado, autorizo a TIC LTDA, para descontar  el <br>
                        saldo  o saldos  adeudados, de la liquidación de mis salarios, <br>
                        prestaciones sociales o bonificaciones a que tenga derecho, a la terminación de mi contrato.
                    </p>
                    @endif
                    


                    <div class="items">
                        <div class="item">
                            <label> <strong>EL EMPLEADO:</strong> <input type="text" name="empleado" id="empleado" value="{{$datos['empleado']}}"></label>
                        </div>
                        <div class="item">
                            <label> <strong>FECHA:</strong> <input class="date" type="date" name="fecha" id="fecha" value="{{$datos['fecha']}}"></label>
                        </div>
                    </div>
                    <br>
                    <div class="empresa">
                        <div class="title" style="text-decoration: none">PARA USO DE LA EMPRESA</div>

                        <div class="line">
                            <div class="item">
                                <label>Saldo a cargo del Empleado $<input type="text" name="saldo_empleado" id="saldo_empleado" ></label>
                            </div>
                            <div class="item">
                                <label>Vencimiento<input type="text" name="vencimiento" id="vencimiento" >
                                </label>
                            </div>
                        </div>
                    
                        <div class="line">
                            <div class="item">
                                <label>Pagos quincenales $<input type="text" name="pagos_quincenales" id="quincenales" ></label>
                            </div>
                            <div class="item">
                                <label>Fecha de Entrada <input class="date" type="text" name="fecha_entrada" id="entrada" ></label>
                            </div>
                        </div>

                        <div class="line">
                            <div class="item"><label>Salario $ <input type="text" name="salario" id="salario" ></label></div>
                        </div> 
                        <br><br>

                        <div class="line">
                            <div class="item" id="firma">Firma Responsable del Informe:</div>
                            <div class="item" id="fecha2"><label>Fecha: <input class="date" type="text" name="fecha2" id="fecha3" ></label></div>
                        </div>

                        <div class="line">
                            <div class="item"><label>APROBADO: <input type="text" name="aprobado" class="aprobado" ></label></div>
                            <div class="item"><label>NO APROBADO: <input type="text" name="noAprobado" class="aprobado" ></label></div>
                            <div class="item"><label>FIRMA: <input type="text" name="" id="firma3" ></label></div>
                        </div>
            
                        <div class="line">
                            <div class="item"><label>CANTIDAD APROBADA:<input type="text" name="cantidad_aprobada" id="aprobada" ></label></div>
                        </div>	

                        <div class="line">
                            <div class="item" id="para-pagos">PARA PAGOS:</div>
                        </div>

                        <div class="line">
                            <div class="item"><label>QUINCENALES:<input type="text" name="quincenales" class="quin_men" ></label></div>
                            <div class="item"><label>MENSUALES:  <input type="text" name="mensuales" class="quin_men" ></label></div>
                            <div class="item"><label>A PARTIR DE:<input type="text" name="a_partir_de" id="partir" ></label></div>
                        </div>

                        <div class="line">
                            <div class="item" id="nuevos-descuentos"><label> <strong>NUEVOS DESCUENTOS:</strong> <input type="text" name="nuevos_descuentos" id="partir" ></label></div>
                        </div>

                    </div>
                

                    <div id="title">
                        <div id="cuota-mensual">CUOTA MENSUAL</div>
                        <div id="saldo">SALDO</div>
                    </div>   
                    <div id="libranzas">LIBRANZAS:</div>
                    <div class="line">
                        <div>
                            <label>@yield('libranza')<input type="text" name="comfenalco_cuota" id="raya1" value="$"></label>
                            <label><input type="text" name="comfenalco_saldo"></label>
                        </div>
                    </div>
                    <br>
                    <div class="line">
                        <div>
                            <label>COMBARRANQUILLA <input type="text" name="combarranquilla_cuota" id="raya2" value="$" ></label>
                            <label><input type="text" name="combarranquilla_saldo"></label>
                        </div>
                    </div>
                    <br>
                    <div class="line">
                        <div>
                            <label>OTROS<input type="text" name="otros_cuota" id="raya3" value="$"></label>
                            <label><input type="text" name="otros_saldo"></label>
                        </div>
                    </div>

                    {{-- <div class="section">
                        <label>REVISADO  POR:<input type="text" name="revisado_por_1" id="revisado"></label>
                        <label>REVISADO  POR:<input type="text" name="revisado_por_2" id="revisado"></label>
                    </div> --}}

                    <div class="section">
                        <label>APROBADO POR:<input type="text" name="aprobado_por" id="raya4"></label>
                        <label>FECHA:<input class="date" type="date" name="fecha3" ></label>
                    </div>
                </div>
            </form>
        </div>
    </div>

</body>
</html>