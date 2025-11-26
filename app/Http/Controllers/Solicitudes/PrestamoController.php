<?php

namespace App\Http\Controllers\Solicitudes;

use App\Http\Controllers\Solicitudes\SolicitudController;
use App\Models\ArchivoSolicitud;
use App\Models\Prestamo;
use App\Models\PrestamoCombarranquilla;
use App\Models\Solicitud;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;

class PrestamoController extends Controller
{
    public function indexAdmin($id){
        if(auth()->user()->rol == 'administrador'){
            $datos = Prestamo::firstWhere('solicitud_id',$id);
            $categoria = Solicitud::firstWhere('id',$datos['solicitud_id'])['categoria'];
            if($categoria=='prestamo_corporativo_tic_primas'){
                return view('pdf.formularios.admins.formularioTicAdmins',compact('datos'));
            }else if($categoria = 'prestamo_corporativo_rib'){
                return view('pdf.formularios.admins.formularioRibAdmins',compact('datos'));
            }
        }else{
            return redirect()->route('index');
        }
    }

    public function pdf (){
        $datos = Prestamo::firstWhere('solicitud_id', 146);

        $pdf = Pdf::loadView('pdf.pdf.users.pdfTicUser', compact('datos'));
        
        $pdf = Pdf::loadView('pdf.pdf.users.pdfRibUser', compact('datos'));

        return $pdf->stream();
    }

    /*------------------USUARIOS---------------------*/
    public function RegistrarSolicitudUsuarios(Request $request){         
        $datos = $request->all();

        $categoria='';
        
        if(request()->routeIs('formulario.users.tic.store.primas')){
            $categoria = "prestamo_corporativo_tic_primas";
            
        }else if(request()->routeIs('formulario.users.tic.store.sueldo')){
            $categoria = "prestamo_corporativo_tic_sueldo";
            
        }else if(request()->routeIs('formulario.users.rib.store.primas')){
            $categoria = "prestamo_corporativo_rib";

        }else if(request()->routeIs('formulario.users.rib.store.sueldo')){
            $categoria = "prestamo_corporativo_rib_sueldo";
        }

        $datos = $request->validate([
            "tipo" => "required|in:solicitud_prestamo,anticipo_arriendo_moto,anticipo_sueldo,anticipo_primas",
            "name" => "required|max:100",
            "cedula" => "required|integer",
            "valor_solicitado" => "required|numeric",
            "proposito" => "required|regex:/^[a-zA-ZÀ-ÿ0-9\s,]+$/|max:300",
            "empleado" => "required|regex:/^[a-zA-ZÀ-ÿ0-9\s]+$/|max:100",
            "fecha" => "required|date",
            "categoria" => $categoria
        ],[
            'tipo.required' => 'El campo es obligatorio.',
            'tipo.in' => 'Debes escoger una opción válida.',
            'name.required' => 'El campo es obligatorio.',
            'name.max' =>      'El máximo es 100 caracteres.',
            'cedula.required' => 'El campo es obligatorio.',
            'cedula.integer' => 'Ingrese una cédula válida',
            'valor_solicitado.required' => 'El campo es obligatorio.',
            'valor_solicitado.numeric' => 'El campo no puede contener letras.',
            'proposito.required' => 'El campo es obligatorio.',
            'proposito.regex' => 'No puede contener caracteres especiales',
            'proposito.max' => 'No puede superar los 300 caracteres',
            'empleado.required' => 'El campo es obligatorio.',
            'empleado.regex' => 'Escriba un nombre válido.',
            'empleado.max' => 'No puede superar los 100 caracteres.',
            'fecha.required' => 'Escribe la fecha en la que envías',
            'fecha.date' => 'El campo debe ser una fecha válida',
        ]);
        $datos['categoria'] = $categoria;
        try{
            switch ($categoria){
                case 'prestamo_corporativo_tic_primas':
                    $pdf = Pdf::loadView('pdf.users.pdf-tic-user-primas', compact('datos'));
                    $pdf2 = Pdf::loadView('pdf.users.pdf-tic-user-primas', compact('datos')); 
                break;
                case 'prestamo_corporativo_rib':
                    $pdf = Pdf::loadView('pdf.users.pdf-rib-user-primas', compact('datos'));
                    $pdf2 = Pdf::loadView('pdf.users.pdf-rib-user-primas', compact('datos')); 
                break;
                case 'prestamo_corporativo_rib_sueldo':
                    $pdf = Pdf::loadView('pdf.users.pdf-rib-user-sueldo', compact('datos'));
                    $pdf2 = Pdf::loadView('pdf.users.pdf-rib-user-sueldo', compact('datos')); 
                break;
                case 'prestamo_corporativo_tic_sueldo':
                    $pdf = Pdf::loadView('pdf.users.pdf-tic-user-sueldo', compact('datos'));
                    $pdf2 = Pdf::loadView('pdf.users.pdf-tic-user-sueldo', compact('datos')); 
                break;
                default:
                    return redirect()->back()->with('error','Hubo un problema con la categoría del préstamo. Inténtalo nuevamente.')->withInput();
            }
            if (!$pdf->output()) {
                return redirect()->back()->with('error','Hubo un problema al generar el PDF. Inténtalo nuevamente.');
            }


            // 2. Guardar el PDF en una ubicación temporal
            $tempPath = sys_get_temp_dir() . '/' . Str::random(10) . '.pdf';

            if (file_put_contents($tempPath, $pdf->output()) === false) {
                return redirect()->back()->with('error', 'No se pudo guardar el PDF.');
            }
            
            if (!file_exists($tempPath)) {
                return redirect()->back()->with('error','No se pudo generar el archivo correctamente. Inténtalo nuevamente.');
            }
            
            // 3. Obtener el tamaño del archivo generado
            $fileSize = filesize($tempPath);
        
            // 4. Crear el objeto UploadedFile
            $uploadedFile = new UploadedFile(
                $tempPath,
        'archivo_generado.pdf',
                'application/pdf',
                0,
                true,
            );

            $solicitud = new SolicitudController();

            if (!$uploadedFile->isValid()) {
                return redirect()->back()->with('error', 'El archivo no es válido.');
            }

            $request = Request::create('/ruta-falsa', 'POST', [
                "tipo_solicitud" => $datos['tipo'],
                "categoria" => $categoria,
            ], [], ['archivos' => [$uploadedFile]]);

            $solicitudId = $solicitud->store($request);

            if (!$solicitudId) {
                return redirect()->back()->with('error','No se pudo crear la solicitud. Inténtalo nuevamente.')->withInput();
            }   
            Prestamo::create([
                'solicitud_id' => $solicitudId,
                'user_id' => auth()->user()->id,
                'tipo' => $datos['tipo'],
                'name' => $datos['name'],
                'cedula' => $datos['cedula'],
                'valor_solicitado' => $datos['valor_solicitado'],
                'proposito' => $datos['proposito'],
                'empleado' => $datos['empleado'],
                'fecha' => $datos['fecha']
            ]); 
            
            
            $archivo = ArchivoSolicitud::firstWhere('solicitud_id', $solicitudId);
            // dd('hi');
            $ruta = $archivo['ruta_archivo'];   
            $ruta = htmlspecialchars($ruta, ENT_QUOTES, 'UTF-8');
            return redirect()->back()->with('success','Solicitud enviada correctamente. Puede descargar el archivo <a href="' . $ruta . '">Aquí</a> o en tu pestaña Solicitudes');
                                                                                                                                
        } catch (\Exception $e) {
            return $e->getMessage(). $e->getLine();
        }
    }

    /*------------------ADMINISTRADORES---------------------*/
    public function RegistrarSolicitudAdmins(Request $request){
        $datos = $request->validate([
            "aprobado" => "required|in:si,no",
            "periodo" => "required|in:quincenales,mensuales",
            // "cedula" => "required|integer",
            // "valor_solicitado" => "required|numeric",
            // "proposito" => "required|regex:/^[a-zA-ZÀ-ÿ0-9\s]+$/|max:300",
            // "empleado" => "required|regex:/^[a-zA-ZÀ-ÿ0-9\s]+$/|max:100",
            // "fecha" => "required|date",
        ],[
            'aprobado.required' => 'Debes escoger aprobado o no.',
            'aprobado.in' => 'Debes escoger aprobado o no.',
            'periodo.required' => 'Debes escoger quincenal o mensual.',
            'periodo.in' =>      'Debes escoger quincenal o mensual.',
            //'cedula.required' => 'El campo es obligatorio.',
            //'cedula.integer' => 'Ingrese una cédula válida',
            //'valor_solicitado.required' => 'El campo es obligatorio.',
            //'valor_solicitado.numeric' => 'El campo no puede contener letras.',
            //'proposito.required' => 'El campo es obligatorio.',
            //'proposito.regex' => 'No puede contener caracteres especiales',
            //'proposito.max' => 'No puede superar los 300 caracteres',
            //'empleado.required' => 'El campo es obligatorio.',
            //'empleado.regex' => 'Escriba un nombre válido.',
            //'empleado.max' => 'No puede superar los 100 caracteres.',
            //'fecha.required' => 'Escribe la fecha en la que envías',
            //'fecha.date' => 'El campo debe ser una fecha válida',
        ]);

        $usuario = Prestamo::firstWhere('user_id',1);

        $datos = [
            //Por parte del usuario
            'solicitud_id' => $usuario->solicitud_id,
            'user_id' => auth()->user()->id,
            'tipo' => $usuario['tipo'],
            'name' => $usuario['name'],
            'cedula' => $usuario['cedula'],
            'valor_solicitado' => $usuario['valor_solicitado'],
            'proposito' => $usuario['proposito'],
            'empleado' => $usuario['empleado'],
            'fecha' => $usuario['fecha'],

            //Por parte del admin
            'descuento_sugerido' => $request['descuento_sugerido'],
            'cuotas' => $request['cuotas'],
            'quincena' => $request['quincena'],
            'saldo_empleado' => $request['saldo_empleado'],
            'vencimiento' => $request['vencimiento'],
            'pagos_quincenales' => $request['pagos_quincenales'],
            'fecha_entrada' => $request['fecha_entrada'],
            'salario' => $request['salario'],
            'fecha2' => $request['fecha2'],
            'aprobado' => $request['aprobado'],
            'noAprobado' => $request['noAprobado'],
            'firma' => $request['firma'],
            'cantidad_aprobada' => $request['cantidad_aprobada'],
            'periodo' => $request['periodo'],
            'a_partir_de' => $request['a_partir_de'],
            'nuevos_descuentos' => $request['nuevos_descuentos'],
            'comfenalco_cuota' => $request['comfenalco_cuota'],
            'comfenalco_saldo' => $request['comfenalco_saldo'],
            'combarranquilla_cuota' => $request['combarranquilla_cuota'],
            'combarranquilla_saldo' => $request['combarranquilla_saldo'],
            'otros_cuota' => $request['otros_cuota'],
            'otros_saldo' => $request['otros_saldo'],
            'revisado_por_1' => $request['revisado_por_1'],
            'revisado_por_2' => $request['revisado_por_2'],
            'aprobado_por' => $request['aprobado_por'],
            'fecha3' => $request['fecha3'],
        ];
        Prestamo::create($datos);
        if(request()->routeIs('formulario.admins.rib.store')){
            $pdf = Pdf::loadView('pdf.pdf.admins.pdfRIB', compact('datos'));
        }else if(request()->routeIs('formulario.admins.tic.store')){
            $pdf = Pdf::loadView('pdf.pdf.admins.pdfTIC', compact('datos'));
        }

        // dd($hola);
        return $pdf->download('documento_final.pdf');
    }

    // ------------------ PRESTAMO COMBARRANQUILLA ------------------ //
    public function ShowPrestamoCombarranquilla()
    {
        return view('prestamos.credito_comba');
    }
    // ------------------ PRESTAMOS RIB - TIC ------------------ //
    public function ShowPrestamo(){
        if(request()->routeIs('prestamo.show.tic-primas')){
            return view('components.formulario-pdf-users-tic-primas');
        } else if(request()->routeIs('prestamo.show.rib-primas')) {
            return view('components.formulario-pdf-users-rib-primas');
        }
        else if(request()->routeIs('prestamo.show.tic-sueldo')) {
            return view('components.formulario-pdf-users-tic-sueldo');
        }
        else if(request()->routeIs('prestamo.show.rib-sueldo')) {
            return view('components.formulario-pdf-users-rib-sueldo');
        }
    }

    public function StorePrestamoCombarranquilla(Request $request)
    {
        // dd($request->all());
        // Validación de los datos

        $request->validate([
            'fecha_solicitud_aa' => 'nullable|digits:4',
            'fecha_solicitud_mm' => 'nullable|digits:2',
            'fecha_solicitud_dd' => 'nullable|digits:2',
            'fecha_nacimiento_aa' => 'nullable|digits:4',
            'fecha_nacimiento_mm' => 'nullable|digits:2',
            'fecha_nacimiento_dd' => 'nullable|digits:2',
            'fecha_expedicion_aa' => 'nullable|digits:4',
            'fecha_expedicion_mm' => 'nullable|digits:2',
            'fecha_expedicion_dd' => 'nullable|digits:2',
            'nombres' => 'required|string|max:75',
            'lugar_nacimiento' => 'nullable|string|max:255',
            'tipo_identificacion' => 'required|string|max:75',
            'numero_identificacion' => 'required|string|max:50',
            'lugar_expedicion' => 'nullable|string|max:255',
            'tipo_vivienda' => 'nullable|string|max:255',
            'direccion_residencia' => 'nullable|string|max:255',
            'ciudad' => 'nullable|string|max:255',
            'departamento' => 'nullable|string|max:255',
            'estrato' => 'nullable|string|min:0',
            'barrio' => 'nullable|string|max:255',
            'correo' => 'nullable|email|max:255',
            'telefono' => 'nullable|string|max:20',
            'celular' => 'nullable|string|max:20',
            'nivel_estudio' => 'nullable|string|max:255',
            'estado_civil' => 'nullable|string|max:50',
        ],
        [
            'required' => 'El campo :attribute es obligatorio.',
            'string' => 'El campo :attribute debe ser una cadena de texto.',
            'max' => 'El campo :attribute no puede tener más de :max caracteres.',
            'digits' => 'El campo :attribute debe tener :digits dígitos.',
            'in' => 'El campo :attribute debe ser uno de los siguientes valores: :values.',
            'email' => 'El campo :attribute debe ser una dirección de correo electrónico válida.',
            'date' => 'El campo :attribute debe ser una fecha válida.',
            'min' => 'El campo :attribute debe ser un número mayor o igual a :min.',
        ]);

        try {
            // Crear el registro de la solicitud
            $solicitud = Solicitud::create([
                'user_id' => auth()->id(),
                'tipo' => $request['tipo_solicitud'],
                'categoria' => $request['categoria'],
            ]);

            $solicitud_id = $solicitud->id;



            // Combinar los valores de los campos de fecha
            $fechaSolicitud = "{$request->fecha_solicitud_aa}-{$request->fecha_solicitud_mm}-{$request->fecha_solicitud_dd}";
            $fechaNacimiento = "{$request->fecha_nacimiento_aa}-{$request->fecha_nacimiento_mm}-{$request->fecha_nacimiento_dd}";
            $fechaExpedicion = $request->fecha_expedicion_aa && $request->fecha_expedicion_mm && $request->fecha_expedicion_dd
                ? "{$request->fecha_expedicion_aa}-{$request->fecha_expedicion_mm}-{$request->fecha_expedicion_dd}"
                : null;


                // Transformar valores "si"/"no" a booleanos
            $manejaRecursosPublicos = $request->maneja_recursos_publicos === 'si';
            $ejerceCargosPublicos = $request->ejerce_cargos_publicos === 'si';
            $tieneReconocimientoPublicos = $request->tiene_reconocimiento_publicos === 'si';
            $relacionConPersonaPEP = $request->relacion_con_persona_expuesta_publicamente === 'si';
            $afinidadFamiliaresPEP = $request->afinidad_consanguinidad_familiares_peps === 'si';

            // Crear el registro
            PrestamoCombarranquilla::create([
                'solicitud_id' => $solicitud_id,
                'fecha_solicitud' => $fechaSolicitud,
                'fecha_nacimiento' => $fechaNacimiento,
                'fecha_expedicion' => $fechaExpedicion,
                'fecha_ingreso' => $request->fecha_ingreso,
                'fecha_vencimiento_contrato' => $request->fecha_vencimiento_contrato,

                'nombres' => $request->nombres,
                'lugar_nacimiento' => $request->lugar_nacimiento,
                'tipo_identificacion' => $request->tipo_identificacion,
                'numero_identificacion' => $request->numero_identificacion,
                'lugar_expedicion' => $request->lugar_expedicion,
                'cabeza_hogar' => $request->cabeza_hogar,
                'hijos' => $request->hijos,
                'personas_cargo' => $request->personas_cargo,
                'tipo_vivienda' => $request->tipo_vivienda,
                'direccion_residencia' => $request->direccion_residencia,
                'ciudad' => $request->ciudad,
                'departamento' => $request->departamento,
                'estrato' => $request->estrato,
                'barrio' => $request->barrio,
                'correo' => $request->correo,
                'telefono' => $request->telefono,
                'celular' => $request->celular,
                'nivel_estudio' => $request->nivel_estudio,
                'maneja_recursos_publicos' => $manejaRecursosPublicos,
                'ejerce_cargos_publicos' => $ejerceCargosPublicos,
                'tiene_reconocimiento_publicos' => $tieneReconocimientoPublicos,
                'relacion_con_persona_expuesta_publicamente' => $relacionConPersonaPEP,
                'estado_civil' => $request->estado_civil,
                'tipo_identificacion_conyuge' => $request->tipo_identificacion_conyuge,
                'nombre_conyuge' => $request->nombre_conyuge,
                'numero_identificacion_conyuge' => $request->numero_identificacion_conyuge,
                'telefono_conyuge' => $request->telefono_conyuge,

                'nit_empresa' => $request->nit_empresa,
                'nombre_empresa' => $request->nombre_empresa,
                'direccion_empresa' => $request->direccion_empresa,
                'cargo_que_desempeña' => $request->cargo_que_desempeña,
                'telefono_empresa' => $request->telefono_empresa,


                'salario_basico_mensual' => $request->salario_basico_mensual,
                'deduccion_de_salarios' => $request->deduccion_de_salarios,
                'otros_ingresos' => $request->otros_ingresos,
                'prestamos_libranza' => $request->prestamos_libranza,
                'otros_ingresos_1_tipo' => $request->otros_ingresos_1_tipo,
                'otros_ingresos_1_value' => $request->otros_ingresos_1_value,
                'prestamos_ordinarios' => $request->prestamos_ordinarios,
                'otros_ingresos_2_tipo' => $request->otros_ingresos_2_tipo,
                'otros_ingresos_2_value' => $request->otros_ingresos_2_value,
                'embargo' => $request->embargo,
                'otros_ingresos_3_tipo' => $request->otros_ingresos_3_tipo,
                'otros_ingresos_3_value' => $request->otros_ingresos_3_value,
                'gastos_familiares' => $request->gastos_familiares,
                'total_salarios' => $request->total_salarios,
                'total_descuentos' => $request->total_descuentos,
                'tipo_contrato' => $request->tipo_contrato,
                'egresos_mensuales' => $request->egresos_mensuales,
                'activos' => $request->activos,
                'pasivos' => $request->pasivos,

                'afinidad_consanguinidad_familiares_peps' => $afinidadFamiliaresPEP,
                'nombre_cargo_peps' => $request->nombre_cargo_peps,
                'detalles_pagos' => $request->detalles_pagos,
                'cuantia_credito' => $request->cuantia_credito,
                'plazo_amortizacion' => $request->plazo_amortizacion,

                'cedula_referencia' => $request->cedula_referencia,
                'nombre_referencia' => $request->nombre_referencia,
                'telefono_referencia' => $request->telefono_referencia,
                'direccion_referencia' => $request->direccion_referencia,
                'municipio_referencia' => $request->municipio_referencia,
            ]);

            return redirect()->back()->with('success', 'Solicitud enviada exitosamente.');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Ha ocurrido un error al enviar la solicitud.' . $th->getMessage());
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Download Format
    |--------------------------------------------------------------------------
    |
    | Este método maneja la descarga de un formato seleccionado según la elección 
    | del usuario. Valida la solicitud, determina el archivo apropiado para descargar 
    | y devuelve el archivo como respuesta.
    |
    */
    function DownloadPrestamo(Request $request) {
        /*
        |--------------------------------------------------------------------------
        | Validate Request
        |--------------------------------------------------------------------------
        | Valide que el campo 'formato' esté presente en la solicitud y sea un número entero. 
        | Esto garantiza que el usuario haya seleccionado un formato válido.
        |
        */
        $request->validate([
            'format' => 'required'
        ],
        [
            'format.required' => 'Por favor, seleccione un formato.'
        ]);

        /*
        |--------------------------------------------------------------------------
        | Determine File Name
        |--------------------------------------------------------------------------
        | Según la selección del usuario, determine el nombre del archivo correspondiente 
        | que se descargará. Si la selección no es válida, redirija nuevamente con un mensaje de error.
        |
        */  
        $opc = $request->input('format');

        $archivo = "";
        switch ($opc) {
            case 1:
                $archivo="FormatoCombaActualizado";
                break;
            
            case '2':
                $archivo="PrestamoRibLogisticasPrimas";
                break;
            
            case '3':
                $archivo="PrestamoTicLtdaPrimas";
                break;
            
            case '4':
                $archivo="PrestamosRibSueldo";
                break;
            
            case '5':
                $archivo="PrestamosTicSueldo";
                break;
            default:
                return redirect()->back()->with('error', 'El formato seleccionado no es válido.');
        }

        /*
        |--------------------------------------------------------------------------
        | Construct File Path
        |--------------------------------------------------------------------------
        | Cree la ruta completa al archivo que el usuario desea descargar. 
        | Se espera que el archivo esté ubicado en el directorio 'storage/app/public/formatos/'.
        |
        */
        $path = storage_path("app/public/formatosprestamos/{$archivo}.pdf");
        if (!file_exists($path)) {
            return redirect()->back()->with('error', 'El archivo no existe.');
        } else {
            return response()->download($path);
        }
    }

    /**
     * Muestra vista principal de solicitudes de préstamos con sus formatos.
     * 
     * - Define array 'data' con información de los formularios de préstamos.
     * - Define array 'prestamos' con información de los formularios de préstamos.
     *  -> usa el array 'data' para definir la información de cada formulario.
     * @return \Illuminate\Contracts\View\View
     */
    public function ShowPrestamoCard()
    {
        $data = [
            'comba' => [
                'description' => 'Formulario integral para solicitud de créditos con Combarranquilla que incluye información personal del afiliado, datos laborales, declaración de ingresos y egresos, referencias personales y autorización para consulta de datos financieros. Permite gestionar diferentes tipos de crédito como salud, educación, vivienda y consumo.',
                'logo'        => asset('img/Logo_Comba_B.png'),
                'route'       => route('prestamo.show.combarranquilla')
            ],
            'primas' => [
                'description' => 'Formulario para solicitud de anticipo de primas, con opciones de pago quincenal o mensual, que incluye autorización de descuento por nómina y validación de otros compromisos financieros vigentes.',
                'logo'        => [
                    'rib' => asset('img/LOGO_RIB_R.png'),
                    'tic' => asset('img/LOGOTIC_P.png')
                ],
                'routes' => [
                    'rib' => route('prestamo.show.rib-primas'),
                    'tic' => route('prestamo.show.tic-primas')
                ]
            ],
            'sueldo' => [
                'description' => 'Solicitud de anticipo de sueldo que contempla revisión de capacidad de endeudamiento, plan de pagos y autorización para descuentos de nómina o prestaciones sociales.',
                'logo'        => [
                    'rib' => asset('img/LOGO_RIB_R.png'),
                    'tic' => asset('img/LOGOTIC_P.png')
                ],
                'routes' => [
                    'rib' => route('prestamo.show.rib-sueldo'),
                    'tic' => route('prestamo.show.tic-sueldo')
                ]
            ]
        ];

        $prestamos = [
            [
                'title'       => 'FORMATO COMBARRANQUILLA',
                'description' => $data['comba']['description'],
                'logo'        => $data['comba']['logo'],
                'downloadLink'=> route('prestamo.download', ['format' => 1]),
                'formLink'    => $data['comba']['route']
            ],
            [
                'title'       => 'FORMATO RIB LOGISTICAS S.A.S PRIMAS',
                'description' => $data['primas']['description'],
                'logo'        => $data['primas']['logo']['rib'],
                'downloadLink'=> route('prestamo.download', ['format' => 2]),
                'formLink'    => $data['primas']['routes']['rib']
            ],
            [
                'title'         => 'FORMATO TIC LTDA PRIMAS',
                'description' => $data['primas']['description'],
                'logo'        => $data['primas']['logo']['tic'],
                'downloadLink'=> route('prestamo.download', ['format' => 3]),
                'formLink'    => $data['primas']['routes']['tic']
            ],
            [
                'title'         => 'FORMATO RIB LOGISTICAS S.A.S SUELDO',
                'description' => $data['sueldo']['description'],
                'logo'        => $data['sueldo']['logo']['rib'],
                'downloadLink'=> route('prestamo.download', ['format' => 4]),
                'formLink'    => $data['sueldo']['routes']['rib']
            ],
            [
                'title'         => 'FORMATO TIC LTDA SUELDO',
                'description' => $data['sueldo']['description'],
                'logo'        => $data['sueldo']['logo']['tic'],
                'downloadLink'=> route('prestamo.download', ['format' => 5]),
                'formLink'    => $data['sueldo']['routes']['tic']
            ],
        ];

        // retorna la vita pasandole el array 'prestamos' mediante compact
        return view('prestamos.prestamo', compact('prestamos'));
    }
    // ------------------ FIN PRESTAMO COMBARRANQUILLA ------------------ //
}
