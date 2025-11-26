<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formato Entrega RRHH</title>
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@300;400;700&display=swap" rel="stylesheet">
</head>

<style>
    @font-face {
        font-family: 'CenturyGothic';
        src: url('{{ storage_path("fonts/CenturyGothic.ttf") }}') format('truetype');
        font-weight: normal;
        font-style: normal;
    }

    @font-face {
        font-family: 'CenturyGothic';
        src: url('{{ storage_path("fonts/GOTHICB.TTF") }}') format('truetype');
        font-weight: bold;
        font-style: normal;
    }

    @font-face {
        font-family: 'CenturyGothic';
        src: url('{{ storage_path("fonts/GOTHICI.TTF") }}') format('truetype');
        font-weight: normal;
        font-style: italic;
    }

    @font-face {
        font-family: 'CenturyGothic';
        src: url('{{ storage_path("fonts/GOTHICBI.TTF") }}') format('truetype');
        font-weight: bold;
        font-style: italic;
    }

    /* Aplicar la fuente a toda la página */
    @page {
        font-family: 'CenturyGothic', sans-serif;
    }

    /* Aplicar la fuente al contenido del PDF */
    body {
        font-family: 'CenturyGothic', sans-serif;
        font-size: 14px;
    }

    .bold {
        font-weight: bold;
    }

    .italic {
        font-style: italic;
    }

    .bold-italic {
        font-weight: bold;
        font-style: italic;
    }
</style>
<body>    
    @php
        if($salida->empresa === 'RIB'){
            $path = storage_path('app/public/img/logos/LogoRib.png');
            $logo = file_get_contents($path);

            $LogoRibBase64 = base64_encode($logo); 

            $logo = 'data:image/png;base64,' . $LogoRibBase64;
        }else {
            $path = storage_path('app/public/img/logos/LogoTic.png');
            $logo = file_get_contents($path);

            $LogoRibBase64 = base64_encode($logo); 

            $logo = 'data:image/png;base64,' . $LogoRibBase64;
        }
        // MARCA DE AGUA
        if($salida->empresa === 'RIB'){
            $path = storage_path('app/public/img/marcaAgua/MarcaAguaRib.png');
        } else{
            $path = storage_path('app/public/img/marcaAgua/MarcaAguaTic.png');
        }

        $marcaAgua = file_get_contents($path);

        $marca = base64_encode($marcaAgua); 

        $marcaAgua = 'data:image/png;base64,' . $marca;

        // FIRMA DE RRHH 
        $path = storage_path('app/public/img/firmas/FirmaRRHH.png');
        $firmaRRHH = file_get_contents($path);

        $firma = base64_encode($firmaRRHH); 

        $firmaRRHH = 'data:image/png;base64,' . $firma;

        $path = storage_path('app/public/img/firmas/FirmaSST.png');
        $firmaSST = file_get_contents($path);

        $firma = base64_encode($firmaSST); 

        $firmaSST = 'data:image/png;base64,' . $firma;
    @endphp

    @if ($salida->empresa === 'RIB')
        <img src="{{ $marcaAgua }}" style="width: 700px; height: auto; opacity: 0.2; position: absolute; top: 50%; left: 52%; transform: translate(-50%, -50%);">
    @else
        <img src="{{ $marcaAgua }}" style="width: 670px; height: auto; opacity: 0.2; position: absolute; top: 37%; left: 52%; transform: translate(-50%, -50%);">
    @endif

    <table style="width: 100%; border-collapse: collapse;">
        <tr>
            <!-- Primera Columna: Logo -->
            <td style="text-align: left; width: 33%; border: 2px #aaaaaa solid;">
                <img src="{{$logo}}" alt="Logo" style="max-width: 150px; margin-left: 17px;">
            </td>
    
            <!-- Segunda Columna: Título -->
            <td style="text-align: center; width: 50%; border: 2px #aaaaaa solid;">
                <h1 style="font-size: 24px; margin: 0;">FORMATO DE ENTREGA</h1>
                {{-- <p style="font-size: 16px; margin: 0;">Formato donde se ve la información de la entrega de los productos para TIC</p> --}}
            </td>
    
            <!-- Tercera Columna: Información Estática -->
            <td style="text-align: center; width: 33%; border: 2px #aaaaaa solid;">
                <p style="margin: 0;">Fecha: 11/03/2025</p>
                @if ($salida->empresa === 'RIB')
                    <p style="margin: 0;">Versión: 05</p>
                @else
                    <p style="margin: 0;">Versión: 10</p>
                @endif                    
            </td>
        </tr>
    </table>

     <!-- Contenido Principal -->
    <div style="height: 80px; border: 2px solid #aaaaaa; padding: 10px; margin-top: 20px; font-size: 14px; overflow: hidden;">
        <table style="width: 50%; border-collapse: collapse; float: left; padding-right: 10px;">
            <!-- Fila 1: Empleado -->
            <tr>
                <td style="padding: 3px;">
                    <strong>Empleado:</strong>
                    {{ $salida->empleado->nombre ?? 'Sin nombres' }}
                </td>
            </tr>
        
            <!-- Fila 2: Identificación -->
            <tr>
                <td style="padding: 3px;">
                    <strong>Identificación:</strong>
                    {{ $salida->empleado->cedula ?? 'Sin cédula' }}
                </td>
            </tr>
        
            <!-- Fila 3: Código -->
            <tr>
                <td style="padding: 3px;">
                    <strong>Código:</strong>
                    {{ $salida->codigo ?? 'Sin código' }}
                </td>
            </tr>
        </table>

        <!-- Más campos aquí -->
        <div style="text-align: justify; float: left; margin-bottom: 10px;">
            {{-- Cuadro EMPRESA --}}
            <div style="width: 80px; height: 65px; align-items: center; margin-top: 2px; border: 1px solid rgba(0, 0, 0, 0.5); padding: 4px; display: inline-block; vertical-align: top;">
                <div style="font-weight: bold; margin-bottom: 4px; transform: translateY(-5px);">EMPRESA</div>
                <table style="width: 100%; border-collapse: collapse; ">
                    <tr>
                        <td>
                            <label style="transform: translateY(-11px)">
                                <input style="transform: translateY(5px);" type="radio" name="empresa" value="RIB" disabled 
                                    {{ $salida->empresa === 'RIB' ? 'checked' : '' }}>
                                R.I.B
                            </label>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <label style="transform: translateY(-14px)">
                                <input style="transform: translateY(5px);" type="radio" name="empresa" value="TIC" disabled 
                                    {{ $salida->empresa === 'TIC' ? 'checked' : '' }}>
                                T.I.C
                            </label>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- Cuadro ENTREGA -->
            <div style="width: 90px; height: 65px; margin: 2px 20px; border: 1px solid rgba(0, 0, 0, 0.5); padding: 4px; display: inline-block; vertical-align: top;">
                <div style="font-weight: bold; transform: translateY(-5px);">ENTREGA</div>
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <td>
                            <label style="transform: translateY(-9px)">
                                <input style="transform: translateY(5px);" type="radio" name="entrega" value="Dotacion" disabled
                                    {{ in_array('dotacion', json_decode($salida->entrega ?? '[]')) ? 'checked' : '' }}>
                                Dotación
                            </label>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <label style="transform: translateY(-9px)">
                                <input style="transform: translateY(5px);" type="radio" name="entrega" value="EPP" disabled
                                    {{ in_array('E.P.P', json_decode($salida->entrega ?? '[]')) ? 'checked' : '' }}>
                                E.P.P
                            </label>
                        </td>
                    </tr>
                </table>
            </div>
            {{-- periodo --}}
            <div style="width: 80px; height: 80px; transform: translateY(-5px); border: 1px solid rgba(0, 0, 0, 0.5); padding: 4px; display: inline-block; vertical-align: top;">
                <div style="font-weight: bold; transform: translateY(-6px);">PERIODO</div>
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <td>
                            <label style="transform: translateY(-9px)">
                                <input style="transform: translateY(5px);" type="radio" name="periodo" value="DotI" disabled
                                    {{ $salida->dotacion == 1 ? 'checked' : ''}}>
                                Dot I
                            </label>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <label style="transform: translateY(-13px)">
                                <input style="transform: translateY(5px);" type="radio" name="periodo" value="DotII" disabled
                                    {{ $salida->dotacion == 2 ? 'checked' : ''}}>
                                Dot II
                            </label>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <label style="transform: translateY(-17px)">
                                <input style="transform: translateY(5px);" type="radio" name="periodo" value="DotIII" disabled
                                    {{ $salida->dotacion == 3 ? 'checked' : ''}}>
                                Dot III
                            </label>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    {{-- CONSENTIMIENTO --}}
    <div style="width: 100%; text-align: justify; margin-top: 10px;">
        <p style="text-align: center"><strong>DECLARACIÓN DE RECEPCIÓN Y COMPROMISO:</strong></p>
        {{-- {{dd($empresa)}} --}}
        <p style="width: 90%; margin: 0 auto;">Hago constar que he recibido de la empresa <span style="font-weight: bold">{{ $empresa }}</span> los equipos, herramientas, uniformes y elementos de protección personal (EPP) detallados en el presente documento, destinados para mi uso personal.
        Estos elementos han sido seleccionados considerando los riegos a los cuales estoy expuesto y con base en las normas vigentes en materia de protección y seguridad industrial.</p><br>

        <p style="width: 90%; margin: 0 auto;"><strong>ME COMPROMETO A:</strong></p>
        <ol style="width: 90%; margin: 0 auto;">
            <li>Usarlos correctamente durante mi jornada laboral.</li>
            <li>Brindarles el debido cuidado y mantenimiento.</li>
            <li>Reportar oportunamente cualquier daño o deterioro.</li>
            <li>Reportar y entregar oportunamente cualquier daño o deterioro de EPP.</li>
        </ol>
    </div>

    <div style="margin-top: 20px;">
        <Table style="width: 100%; border-collapse: collapse; font-size: 14px; border: 1px solid #ddd;">
            {{-- Encabezados --}}
            <thead>
                <tr style="background-color: #dbdbdb;">
                    <th style="width: 90px; border: 1px solid #ddd; padding: 8px; text-align: left;">Fecha</th>
                    <th style="width: 200px; border: 1px solid #ddd; padding: 8px; text-align: left;">Producto</th>
                    <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Cantidad</th>
                    <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Observación</th>
                </tr>
            </thead>

            {{-- Cuerpo de la tabla --}}
            <tbody>
                @foreach ($salida->detalleSalidas as $detalle)
                    <tr>
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $salida->fecha_salida }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $detalle->producto?->nombre ?? 'Sin nombre' }}</td>
                        <td style="width: 40px; text-align: center; border: 1px solid #ddd; padding: 8px;">{{ $detalle->cantidad }}</td>
                        <td style="border: 1px solid #ddd; padding: 8px;">{{ $detalle->observacion }}</td>
                    </tr>
                @endforeach
            </tbody>
        </Table>
    </div>

    <!-- FIRMAS -->
    <div style="position: absolute; bottom: 50px; width: 100%; font-size: 0;">

        <div style="width: 25%; display: inline-block; text-align: center; vertical-align: bottom; font-size: initial; height: 100px;">
            <img src="{{$firmaRRHH}}" alt="Logo" style="width: 150px; height: 70px;">
            <div style="border-top: 2px solid #797979;">Gestión Humana</div>
        </div><!--
        --><div style="width: 25%; display: inline-block; text-align: center; vertical-align: bottom; font-size: initial; margin: 0 87px; height: 100px;">
            <img src="{{$firmaSST}}" alt="Logo" style="width: 150px; height: 70px;">
            <div style="border-top: 2px solid #797979;">Sistema de Gestión</div>
        </div><!--
        --><div style="width: 25%; display: inline-block; text-align: center; vertical-align: bottom; font-size: initial; height: 100px;">
            <div style="border-top: 2px solid #797979; margin-top: 70px;">Firma del Empleado</div>
        </div>
    </div>
</body>
</html>