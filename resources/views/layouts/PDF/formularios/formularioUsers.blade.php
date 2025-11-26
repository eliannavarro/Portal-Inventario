@extends('layouts.app')

@section('titulo', 'Solicitud de préstamo')
    {{-- @vite('public/css/pdfORM.css') --}}
    <link rel="stylesheet" href="{{ asset('css/pdf.css') }}">

@section('content')
{{-- Notification Area --}}
    <div class="notification-section">
        @if (session('success'))
            <div class="alert alert-success">
                {!! session('success') !!}
            </div>
        @endif
        
        @if (session('error'))
            <div class="alert alert-danger">
                {!! session('error') !!}
            </div>
        @endif
    </div>        

    <div class="container1form">
        <form id="form" method="POST" action="@yield('route')">
            @csrf

            <div class="title">@yield('empresa')</div>
            <div class="tipo"> 
                <div class="item"><label><input type="radio" value="solicitud_prestamo" name="tipo" class="square-radio"  {{ old('tipo') == 'solicitud_prestamo' ? 'checked' : '' }}> <strong>SOLICITUD DE PRESTAMO</strong></label></div> 
                <div class="item"><label><input type="radio" value="anticipo_arriendo_moto" name="tipo" class="square-radio" {{ old('tipo') == 'anticipo_arriendo_moto' ? 'checked' : '' }}> <strong>ANTICIPO DE ARRIENDO DE MOTO</strong></label></div>
                <div class="item"><label><input type="radio" value="@yield('value')" name="tipo" class="square-radio" {{ old('tipo') == 'anticipo_sueldo' ? 'checked' : '' }}> <strong>@yield('tipo')</strong></label></div>   
            </div>
            <center>
                @error('tipo')
                    <div class="error" id="error-tipo">{{ $message }}</div>
                @enderror
            </center> 

            <div id="second-containerform">
            
                <div class="items">
                    <div class="item">
                        <label><strong>NOMBRE:</strong> <span class="asterisk">*</span><input type="text" name="name" id="name"  value="{{ old('name') }}"> </label>
                        <br>
                        @error('name')
                            <div class="error" id="error-name">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="item">
                        <label><strong>C.C:</strong> <span class="asterisk">*</span><input type="text" name="cedula" id="cedula"  value="{{ old('cedula') }}"></label>
                        @error('cedula')    
                            <div class="error" id="error-cedula">{{ $message }}</div>
                        @enderror
                    </div>
                </div>        
                
                <div class="item">
                    
                    <label><strong>VALOR SOLICITADO:</strong><span class="asterisk">*</span><input type="text" name="valor_solicitado" id="solicitado"  value="{{ old('valor_solicitado') }}"></label>
                    <label><strong>DESC. SUGERIDO:</strong><input type="text" id="sugerido" disabled></label>  
                    @error('valor_solicitado')    
                        <div class="error" id="error-valor_solicitado">{{ $message }}</div>
                    @enderror 
                </div>
                
                <div class="item"><label><strong>PROPOSITO:</strong><span class="asterisk">*</span>
                <br><textarea class="textarea-style" name="proposito">{{ old('proposito') }}</textarea></label>
                
                @error('proposito')
                    <div class="error" id="error-proposito">{{ $message }}</div>
                @enderror
                </div>
                
                @yield('parrafo')

                <div class="items">
                    <div class="item">
                        <label><strong>EL EMPLEADO:</strong><span class="asterisk">*</span><input type="text" name="empleado" id="empleado" value="{{ old('empleado')}}" ></label>
                        <br> 
                        @error('empleado')
                            <div class="error" id="error-empleado">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="item">
                        <label><strong>FECHA:</strong><span class="asterisk">*</span> <input class="date" type="date" name="fecha" id="fecha" value="{{ old('fecha') }}" ></label>
                        <br>
                        @error('fecha')
                            <div class="error" id="error-fecha">{{ $message }}</div>
                            @enderror
                    </div>
                </div>
            
                <div class="empresa">
                    <br><br>
                    <div class="title" style="text-decoration: none">PARA USO DE LA EMPRESA</div>

                    <div class="line">
                        <div class="item">
                            <label>Saldo a cargo del Empleado $<input type="text"  id="saldo_empleado"disabled>
                            </label>
                        </div>
                        <div class="item">
                            <label>Vencimiento<input class="date" type="date"  id="vencimiento" disabled></label>
                        </div>
                    </div>
                
                    <div class="line">
                        <div class="item">
                            <label>Pagos quincenales $<input type="text"  id="quincenales" disabled></label>
                        </div>
                        <div class="item">
                            <label>Fecha de Entrada <input class="date" type="date"  id="entrada" disabled></label>
                        </div>
                    </div>

                    <div class="line">
                        <div class="item">
                            <label>Salario $ <input type="text"  id="salario" disabled></label>
                        </div>
                    </div> 

                    <br><br>

                    <div class="line">
                        <div class="item" id="firma">Firma Responsale del Informe:</div>
                        <div class="item" id="fecha2">
                            <label>Fecha: <input class="date" type="date"  id="fecha3" disabled></label>
                        </div>
                    </div>

                    <div class="line">
                        <div class="item"><label>APROBADO: <input type="text"  class="aprobado" disabled></label></div>
                        <div class="item"><label>NO APROBADO: <input type="text"  class="aprobado" disabled></label></div>
                        <div class="item"><label>FIRMA: <input type="text"  id="firma3" disabled></label></div>
                    </div>

                    <div class="line">
                        <div class="item"><label>CANTIDAD APROBADA:<input type="text"  id="aprobada" disabled></label></div>
                    </div>	

                    <div class="line">
                        <div class="item" id="para-pagos">PARA PAGOS:</div>
                    </div>

                    <div class="line">
                        <div class="item"><label>QUINCENALES:<input type="text"  class="quin_men" disabled></label></div>
                        <div class="item"><label>MENSUALES:  <input type="text"  class="quin_men" disabled></label></div>
                        <div class="item"><label>A PARTIR DE:<input type="date"  class="date" id="partir" disabled></label></div>
                    </div>

                    <div class="line">
                        <div class="item" id="nuevos-descuentos">
                            <label><strong>NUEVOS DESCUENTOS:</strong> <input type="text"  id="partir" disabled></label>
                        </div>
                    </div>
                </div>
            
                <div class="grid">
                    <div id="column1">
                        <div><strong>Libranzas</strong></div>
                        <div>@yield('libranza')</div>
                        <div>COMBARRANQUILLA</div>
                        <div>OTROS</div>
                    </div>
                    
                    <div id="column2">
                        <div><strong>CUOTA MENSUAL</strong></div>
                        <div><input type="text" placeholder="$" disabled></div>
                        <div><input type="text" placeholder="$" disabled></div>
                        <div><input type="text" placeholder="$" disabled></div>
                    </div>

                    <div id="column3">
                        <div><strong>SALDO</strong></div>
                        <div><input type="text" placeholder="$" disabled></div>
                        <div><input type="text" placeholder="$" disabled></div>
                        <div><input type="text" placeholder="$" disabled></div>
                    </div>
                </div>
                
                <div class="last">
                    <div>APROBADO POR:<input type="text" disabled></div>

                    <div><label>FECHA:<input class="date" type="date" disabled></label></div>
                </div>
                
            </div>
            <button type="submit" id="submit">ENVIAR</button>
        </form>
    </div>
@endsection
