<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>RIB LOGISTICAS S.A.S. - PRE-FACTURA</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 10px;
            font-size: 12px;
        }
        .header {
            width: 100%;
            border-bottom: 1px solid #000;
        }
        .logo-left {
            text-align: left;
            vertical-align: top;
            width: 40%;
        }
        .logo-center {
            text-align: center;
            vertical-align: middle;
            width: 30%;
            color: #FF0000;
            font-size: 24px;
            font-weight: bold;
        }
        .pre-factura {
            text-align: right;
            vertical-align: top;
            width: 30%;
            color: #888;
        }
        .info-table {
            width: 100%;
            margin-top: 10px;
            border-collapse: collapse;
        }
        .datos-cliente {
            width: 100%;
            background-color: #f0f0f0;
            padding: 5px;
            margin-top: 15px;
            text-align: center;
            font-weight: bold;
        }
        .cliente-info {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }
        .cliente-info td {
            padding: 5px;
            border: 1px solid #ccc;
        }
        .label {
            font-weight: bold;
        }
        .factura-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        .factura-table th {
            background-color: #FF0000;
            color: white;
            padding: 5px;
            text-align: center;
            border: 1px solid #000;
        }
        .factura-table td {
            padding: 5px;
            border: 1px solid #ccc;
            height: 20px;
        }
        .total-section {
            width: 100%;
            margin-top: 15px;
        }
        .firma {
            float: left;
            width: 50%;
            text-align: center;
            box-sizing: border-box;
        }
        .totales {
            /* float: right; */
            width: 50%;
            float: left;
            box-sizing: border-box;
        }
        .totales-table {
            width: 100%;
            border-collapse: collapse;
        }
        .totales-table td {
            padding: 3px;
            text-align: right;
            border: 1px solid #ccc;
        }
        .totales-table .neto {
            font-weight: bold;
            background-color: #FF0000;
            color: white;
        }
        .watermark {
            position: absolute;
            top: 50%;
            left: 25%;
            opacity: 0.2;
            z-index: -1;
        }
    </style>
</head>
<body>
    <table class="header">
        <tr>
            <td class="logo-left">
                <strong>RIB LOGISTICAS S.A.S.</strong><br>
                Carrera 60 #58 - 64<br>
                (+57) (605) 343 0002 - Ext. 115<br>
                <a href="mailto:ordenes@rib.com.co">ordenes@rib.com.co</a><br>
                <a href="http://rib.com.co">http://rib.com.co</a>
            </td>
            <td class="logo-center">
                RIB<br>
                LOGÍSTICAS S.A.S
            </td>
            <td class="pre-factura">
                <strong>REMISIÓN</strong><br>
                Fecha<br>
                16/04/2025<br>
                N° de Cotización<br>
                000005
            </td>
        </tr>
    </table>

    <div class="datos-cliente">
        Datos Cliente
    </div>

    <table class="cliente-info">
        <tr>
            <td width="20%"><span class="label">NOMBRE:</span> Catherine Cervantes Arias</td>
            <td width="15%"><span class="label">C.C./NIT:</span> 44619497</td>
            <td width="20%"><span class="label">TELÉFONO:</span> 3046747424</td>
        </tr>
        <tr>
            <td><span class="label">DIRECCIÓN:</span> CR 24+27+70 B/AP N/S</td>
            <td><span class="label">MUNICIPIO Y BARRIO:</span> SOLEDAD</td>
            <td><span class="label">Ciudad del/Puerto</span></td>
            <td><span class="label">CORREO:</span> <a href="mailto:ccervantes.arias@mail.co">ccervantes.arias@mail.co</a></td>
        </tr>
    </table>

    <table class="factura-table">
        <thead>
            <tr>
                <th width="10%">SERVICIO</th>
                <th width="45%">DESCRIPCIÓN</th>
                <th width="10%">CANT.</th>
                <th width="15%">P. UNITARIO</th>
                <th width="20%">TOTAL</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td align="center">2</td>
                <td>DEPÓSITO PARTICULARES (DEPÓSITO REFERENCIAL)</td>
                <td align="center">1</td>
                <td align="right">300.000,00</td>
                <td align="right">300.000,00</td>
            </tr>
        </tbody>
    </table>

    {{-- MARCA DE AGUA --}}

    <div class="total-section">
        <div class="firma">
            <img src="/api/placeholder/150/50" alt="Líder de Proyecto e innovación" />
        </div>
        <div class="totales">
            <table class="totales-table">
                <tr>
                    <td width="60%">Total parcial</td>
                    <td width="40%">300.000,00</td>
                </tr>
                <tr>
                    <td>Descuento (%)</td>
                    <td>0,00%</td>
                </tr>
                <tr>
                    <td>Descuento</td>
                    <td>0,00</td>
                </tr>
                <tr class="neto">
                    <td>NETO</td>
                    <td>300.000,00</td>
                </tr>
                <tr>
                    <td>Impuestos (IVA)</td>
                    <td>---</td>
                </tr>
            </table>
        </div>
        {{-- LIMPIAR EL FLOAT --}}
        <div style="clear: both;"></div> 
        <div>
            <p><strong>Nota:</strong> Esta remisión/cotización para el servicio de Detección de Fugas con Equipos de Geófono tiene una validez de 30 días calendario a partir de la fecha de emisión. Vencido este plazo, se requerirá una nueva remisión o cotización debido a posibles variaciones en condiciones y precios.</p>
        </div>
    </div>
</body>
</html>