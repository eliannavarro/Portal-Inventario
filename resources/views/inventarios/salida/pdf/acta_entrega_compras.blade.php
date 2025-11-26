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

        // FIRMA DE COMPRAS 
        $path = storage_path('app/public/img/firmas/FirmaCompra.png');
        $firmaCompras = file_get_contents($path);

        $firma = base64_encode($firmaCompras); 

        $firmaCompras = 'data:image/png;base64,' . $firma;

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
                <p style="font-size: 16px; margin: 0;">(Compras)</p>
                {{-- <p style="font-size: 16px; margin: 0;">Formato donde se ve la información de la entrega de los productos para TIC</p> --}}
            </td>
    
            <!-- Tercera Columna: Información Estática -->
            <td style="text-align: center; width: 33%; border: 2px #aaaaaa solid;">
                <p style="margin: 0;">Fecha: 11/03/2025</p>
                @if ($salida->empresa === 'RIB')
                    <p style="margin: 0;">Versión: 01</p>
                @else
                    <p style="margin: 0;">Versión: 01</p>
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
        <div style="text-align: justify; float: right; margin-bottom: 10px; margin-right: 70px;">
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
        </div>
    </div>

    {{-- CONSENTIMIENTO --}}
    <div style="width: 100%; text-align: justify; margin-top: 10px;">
        <p style="text-align: center"><strong>CONDICIONES Y RESPONSABILIDADES</strong></p>

        <ol style="width: 90%; margin: 0 auto;">
            <li>El destinario se compromete a hacer un uso adecuado de los materiales
                entregados y destinarlos exclusivamente a fines laborales.</li>
            <li>En caso de requerir material adicional, deberá realizar la solicitud al
                Departamento de Compras mediante el procedimiento establecido.</li>
            <li>Se deberá reportar cualquier material defectuoso o en mal estado
                inmediatamente después de la recepción.</li>
            <li>El control y administración del material recibido será responsabilidad del
                destinario y su respectivo departamento.</li>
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

        <div style="width: 25%; display: inline-block; text-align: center; vertical-align: bottom; font-size: initial; height: 100px; margin-left:50px;">
            <img src="{{$firmaCompras}}" alt="Logo" style="width: 150px; height: 70px;">
            <div style="border-top: 2px solid #797979;">Compras</div>
        </div>

        <div style="width: 25%; display: inline-block; text-align: center; vertical-align: bottom; font-size: initial; height: 100px; float: right; margin-right:50px;">
            <div style="border-top: 2px solid #797979; margin-top: 70px;">Firma del Empleado</div>
        </div>
    </div>
</body>
</html>