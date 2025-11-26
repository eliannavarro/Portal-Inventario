@extends('layouts.app')

@section('title', 'Crédito Comba')

@section('styles')
    @vite('resources/css/prestamos/credito_comba.css')
@endsection

@section('content')
    <div class="container">
        @if (session('success'))
            <div class="alert alert-success">
                {!! session('success') !!}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="pagina">
            <img src="/img/Credito_Comba_1.jpg" alt="Imagen de fondo" class="background-image">

            <div class="form-container">

                <form action="{{ route('prestamo.store.combarranquilla') }}" method="POST" id="form1">
                    @csrf

                    <input type="hidden" name="tipo_solicitud" id="tipo_solicitud" value="prestamo">
                    <input type="hidden" name="categoria" id="categoria" value="prestamo_libranza">


                    {{-- ---------------------------------------- DATOS DEL AFILIADO ---------------------------------------- --}}

                    <div class="row"
                        style="padding: 0 5.1%; margin-top: 4.8%; height: 2.05%; justify-content: space-between;">
                        <div class="col" style="width: 71.6%">

                        </div>
                        <div class="col" style="width: 28.4%; display: flex; justify-content: space-between; gap: 3%;">
                            <input type="text" name="fecha_solicitud_aa" id="fecha_solicitud_aa" placeholder="AA"
                                class="form-control-credito numeric-only" value="{{ old('fecha_solicitud_aa') }}"
                                style="width: 25%; text-align: center; margin-left: 0.5%;" maxlength="4" >
                            <input type="text" name="fecha_solicitud_mm" id="fecha_solicitud_mm" placeholder="MM"
                                class="form-control-credito numeric-only" value="{{ old('fecha_solicitud_mm') }}"
                                style="width: 14%; text-align: center;"
                                maxlength="2" >
                            <input type="text" name="fecha_solicitud_dd" id="fecha_solicitud_dd" placeholder="DD"
                                class="form-control-credito numeric-only" value="{{ old('fecha_solicitud_dd') }}"
                                style="width: 14%; text-align: center;"
                                maxlength="2" >
                            <input type="text" name="numero_solicitud" id="numero_solicitud" placeholder="No."
                                class="form-control-credito numeric-only" maxlength="10" style="width: 45%;" disabled>
                        </div>
                    </div>

                    <div class="row"
                        style="padding:0 3.6%; margin: 7.8% 0 0 0; justify-content: space-between; height: 1.6%; gap: 0.5%;">

                        <div class="col" style="width: 61%;">
                            <input type="text" name="nombres" id="nombres"
                                class="form-control-credito asterisk letters-only" style="" maxlength="75"
                                minlength="1" value="{{ old('nombres') }}" required>
                        </div>
                        <div class="col" style="width: 21%;">
                            <input type="text" name="lugar_nacimiento" id="lugar_nacimiento" value="{{ old('lugar_nacimiento') }}"
                                class="form-control-credito asterisk letters-only" maxlength="20" minlength="1" >

                        </div>
                        <div class="col" style="width: 16.5%; gap: 2%;">
                            <input type="text" name="fecha_nacimiento_aa" id="fecha_nacimiento_aa" placeholder="AA"
                                class="form-control-credito numeric-only" style="width: 41%; text-align: center;"
                                maxlength="4"  value="{{ old('fecha_nacimiento_aa') }}">
                            <input type="text" name="fecha_nacimiento_mm" id="fecha_nacimiento_mm" placeholder="MM"
                                class="form-control-credito numeric-only" style="width: 29.5%; text-align: center;"
                                maxlength="2"  value="{{ old('fecha_nacimiento_mm') }}">
                            <input type="text" name="fecha_nacimiento_dd" id="fecha_nacimiento_dd" placeholder="DD"
                                class="form-control-credito numeric-only" style="width: 29.5%; text-align: center;"
                                maxlength="2" value="{{ old('fecha_nacimiento_dd') }}">
                        </div>
                    </div>

                    <div class="row"
                        style="padding: 0 3.6%; margin: 1.9% 0 0 0; justify-content: center; height: 1.5%; gap: 0.5%;">
                        <div class="col"
                            style="width: 19.8%;  justify-content: space-between; margin: 0 0 0 0; padding: 0 2% 0 3.1%; align-items: center;">
                            <input type="checkbox" name="tipo_identificacion[]" id="tipo_identificacion" {{ in_array('cedula_ciudadania', old('tipo_identificacion', [])) ? 'checked' : '' }}
                                value="cedula_ciudadania" class="form-control-credito tipo-identificacion"
                                style="width: 7%; height: 40%; margin: 0 0 0 0.5%; border: none; background-color: transparent;">
                            <input type="checkbox" name="tipo_identificacion[]" id="tipo_identificacion" {{ in_array('tarjeta_identidad', old('tipo_identificacion', [])) ? 'checked' : '' }}
                                value="tarjeta_identidad" class="form-control-credito tipo-identificacion"
                                style="width: 7%; height: 40%; margin: 0 11% 0 0; border: none; background-color: transparent;">
                            <input type="checkbox" name="tipo_identificacion[]" id="tipo_identificacion" {{ in_array('pasaporte', old('tipo_identificacion', [])) ? 'checked' : '' }}
                                value="pasaporte" class="form-control-credito tipo-identificacion"
                                style="width: 7%; height: 40%; margin: 0 7% 0 -7%; border: none; background-color: transparent;">
                            <input type="checkbox" name="tipo_identificacion[]" id="tipo_identificacion" {{ in_array('cedula_extranjeria', old('tipo_identificacion', [])) ? 'checked' : '' }}
                                value="cedula_extranjeria" class="form-control-credito tipo-identificacion"
                                style="width: 7%; height: 40%; margin: 0 -1% 0 1%; border: none; background-color: transparent;">
                        </div>
                        <div class="col" style="width: 41.6%;">
                            <input type="text" name="numero_identificacion" id="numero_identificacion" value="{{ old('numero_identificacion') }}"
                                class="form-control-credito asterisk numeric-only" maxlength="10" minlength="8">
                        </div>
                        <div class="col" style="width: 16.7%; gap: 2%; margin-left: 0.2%;">
                            <input type="text" name="fecha_expedicion_aa" id="fecha_expedicion_aa" placeholder="AA" value="{{ old('fecha_expedicion_aa') }}"
                                class="form-control-credito fecha numeric-only" style="width: 41%; text-align: center; "
                                maxlength="4">
                            <input type="text" name="fecha_expedicion_mm" id="fecha_expedicion_mm" placeholder="MM" value="{{ old('fecha_expedicion_mm') }}"
                                class="form-control-credito fecha numeric-only" style="width: 29%; text-align: center; "
                                maxlength="2">
                            <input type="text" name="fecha_expedicion_dd" id="fecha_expedicion_dd" placeholder="DD" value="{{ old('fecha_expedicion_dd') }}"
                                class="form-control-credito fecha numeric-only" style="width: 29%; text-align: center; "
                                maxlength="2">
                        </div>
                        <div class="col" style="width: 21.9%;">
                            <input type="text" name="lugar_expedicion" id="lugar_expedicion" value="{{ old('lugar_expedicion') }}"
                                class="form-control-credito asterisk letters-only" maxlength="50">
                        </div>
                    </div>

                    <div class="row"
                        style="padding: 0 3.6%; margin: 2.15% 0 0 0;; height: 1.4%; gap: 0.5%; justify-content: space-between;">
                        <div class="col" style="width: 12.2%; gap: 2%;">
                            <input type="checkbox" name="cabeza_hogar[]" id="cabeza_hogar_si" value="1" class="form-control-credito cabeza-hogar "
                                style="width: 51%; height: 100%; background-color: transparent; border: none;" {{ in_array('1', old('cabeza_hogar', [])) ? 'checked' : '' }}>
                            <input type="checkbox" name="cabeza_hogar[]" id="cabeza_hogar_no" value="0" class="form-control-credito cabeza-hogar "
                                style="width: 47%; height: 100%; background-color: transparent; border: none;" {{ in_array('0', old('cabeza_hogar', [])) ? 'checked' : '' }}>
                        </div>
                        <div class="col" style="width: 10%; gap: 2%; justify-content: space-between;">
                            <input type="checkbox" name="hijos[]" id="hijos_si" value="1" class="form-control-credito hijos "
                                style="width: 46%; height: 100%; background-color: transparent; border: none;" {{ in_array('1', old('hijos', [])) ? 'checked' : '' }}>
                            <input type="checkbox" name="hijos[]" id="hijos_no" value="0" class="form-control-credito hijos "
                                style="width: 48%; height: 100%; background-color: transparent; border: none;" {{ in_array('0', old('hijos', [])) ? 'checked' : '' }}>
                        </div>
                        <div class="col" style="width: 16.5%; gap: 2%; justify-content: space-between;">
                            <input type="checkbox" name="personas_cargo[]" id="personas_cargo_si" value="1" class="form-control-credito personas-cargo "
                                style="width: 48%; height: 100%; background-color: transparent; border: none;" {{ in_array('1', old('personas_cargo', [])) ? 'checked' : '' }}>
                            <input type="checkbox" name="personas_cargo[]" id="personas_cargo_no" value="0" class="form-control-credito personas-cargo "
                                style="width: 48%; height: 100%; background-color: transparent; border: none;" {{ in_array('0', old('personas_cargo', [])) ? 'checked' : '' }}>
                        </div>
                        <div class="col "
                            style="width: 21.5%;  justify-content: space-between; padding: 0 0.7% 0 4.3%; align-items: center;">
                            <input type="checkbox" name="tipo_vivienda[]" id="tipo_vivienda" value="propia"
                                style="margin: 0 -1% 0 1%; width: 6.5%; height: 40%; border: none; background-color: transparent;"
                                class="form-control-credito tipo-vivienda" {{ in_array('propia', old('tipo_vivienda', [])) ? 'checked' : '' }}>
                            <input type="checkbox" name="tipo_vivienda[]" id="tipo_vivienda" value="arrendada"
                                style="margin: 0 -5.8% 0 5.8%; width: 6.5%; height: 40%; border: none; background-color: transparent;"
                                class="form-control-credito tipo-vivienda" {{ in_array('arrendada', old('tipo_vivienda', [])) ? 'checked' : '' }}>
                            <input type="checkbox" name="tipo_vivienda[]" id="tipo_vivienda" value="familiar"
                                style="margin: 0 0 0 0; width: 6.5%; height: 40%; border: none; background-color: transparent;"
                                class="form-control-credito tipo-vivienda" {{ in_array('familiar', old('tipo_vivienda', [])) ? 'checked' : '' }}>
                        </div>
                        <div class="col" style="width: 39%; margin: 0 1% 0 -1%;">
                            <input type="text" name="direccion_residencia" id="direccion_residencia"
                                class="form-control-credito asterisk " maxlength="40" value="{{ old('direccion_residencia') }}">
                        </div>
                    </div>


                    <div class="row"
                        style="padding: 0 3.6%; margin: 2.05% 0 0 0; height: 1.45%; gap: 1%; justify-content: space-between;">
                        <div class="col" style="width: 31%;">
                            <input type="text" name="ciudad" id="ciudad" value="{{ old('ciudad') }}"
                                class="form-control-credito asterisk asterisk letters-only" maxlength="50">
                        </div>
                        <div class="col" style="width: 43%;">
                            <input type="text" name="departamento" id="departamento" value="{{ old('departamento') }}"
                                class="form-control-credito asterisk letters-only" maxlength="50">
                        </div>
                        <div class="col" style="width: 6%;">
                            <input type="text" name="estrato" id="estrato" value="{{ old('estrato') }}"
                                class="form-control-credito asterisk numeric-only" style="text-align: center;"
                                maxlength="1">
                        </div>
                        <div class="col" style="width: 18.7%;">
                            <input type="text" name="barrio" id="barrio" class="form-control-credito asterisk "
                                maxlength="28" value="{{ old('barrio') }}">
                        </div>
                    </div>

                    <div class="row"
                        style="padding: 0 3.5%; margin: 2.0% 0 0 0; height: 1.45%; gap: 1%; justify-content: space-between;">
                        <div class="col" style="width: 49%; margin: 0 -0.1% 0 0.1%;">
                            <input type="text" name="correo" id="correo" class="form-control-credito asterisk "
                                maxlength="75" minlength="10" value="{{ old('correo') }}">
                        </div>
                        <div class="col" style="width: 25.5%;">
                            <input type="text" name="telefono" id="telefono"
                                class="form-control-credito asterisk numeric-only" maxlength="10" value="{{ old('telefono') }}">
                        </div>
                        <div class="col" style="width: 25.5%;">
                            <input type="text" name="celular" id="celular"
                                class="form-control-credito asterisk numeric-only" maxlength="10" value="{{ old('celular') }}">
                        </div>
                    </div>

                    <div class="row"
                        style="padding: 0 3.6%; margin: 2.0% 0 0 0; height: 1.45%; gap: 1%; justify-content: space-between;">
                        <div class="col" style="width: 5.5%;">
                        </div>

                        <div class="col"
                            style="width: 28%; justify-content: space-between; align-items: center; padding: -1% 0 0 0; margin: 0 1% 0 -1%; border: none;">
                            <input type="checkbox" name="nivel_estudio[]" id="nivel_estudio" value="bachiller"
                                style="margin: 0 -0.1% 0 0.1%; width: 2%; height: 45%; border: none; background-color: transparent;"
                                class="form-control-credito nivel-estudio" {{ in_array('bachiller', old('nivel_estudio', [])) ? 'checked' : '' }}>
                            <input type="checkbox" name="nivel_estudio[]" id="nivel_estudio" value="tecnologico"
                                style="margin: 0 0% 0 1.5%; width: 2%; height: 45%; border: none; background-color: transparent; "
                                class="form-control-credito nivel-estudio" {{ in_array('tecnologico', old('nivel_estudio', [])) ? 'checked' : '' }}>
                            <input type="checkbox" name="nivel_estudio[]" id="nivel_estudio" value="universitario"
                                style="margin: 0 -1.3% 0 1.3%; width: 2%; height: 45%; border: none; background-color: transparent;"
                                class="form-control-credito nivel-estudio" {{ in_array('universitario', old('nivel_estudio', [])) ? 'checked' : '' }}>
                            <input type="checkbox" name="nivel_estudio[]" id="nivel_estudio" value="posgrado"
                                style="margin: 0 0 0 0; width: 2%; height: 45%; border: none; background-color: transparent;"
                                class="form-control-credito nivel-estudio" {{ in_array('posgrado', old('nivel_estudio', [])) ? 'checked' : '' }}>
                        </div>
                        <div class="col" style="width: 21%; justify-content: space-between;">
                            <input type="checkbox" name="maneja_recursos_publicos[]" id="maneja_recursos_publicos_si" value="1" {{ in_array('1', old('maneja_recursos_publicos', [])) ? 'checked' : '' }}
                                class="form-control-credito maneja-recursos-publicos" style="width: 48%; height: 100%; border: none; background: transparent;">
                            <input type="checkbox" name="maneja_recursos_publicos[]" id="maneja_recursos_publicos_no" value="0" {{ in_array('0', old('maneja_recursos_publicos', [])) ? 'checked' : '' }}
                                class="form-control-credito maneja-recursos-publicos" style="width: 48%; height: 100%; border: none; background: transparent;">
                        </div>
                        <div class="col" style="width: 21%; justify-content: space-between;">
                            <input type="checkbox" name="ejerce_cargos_publicos[]" id="ejerce_cargos_publicos_si" value="1"
                                class="form-control-credito cargos-publicos" {{ in_array('1', old('ejerce_cargos_publicos', [])) ? 'checked' : '' }}
                                style="width: 48%; height: 100%; border: none; background: transparent;">
                            <input type="checkbox" name="ejerce_cargos_publicos[]" id="ejerce_cargos_publicos_no" value="0"
                                class="form-control-credito cargos-publicos" {{ in_array('0', old('ejerce_cargos_publicos', [])) ? 'checked' : '' }}
                                style="width: 48%; height: 100%; border: none; background: transparent;">
                        </div>
                        <div class="col" style="width: 23.5%; justify-content: space-between;">
                            <input type="checkbox" name="tiene_reconocimiento_publicos[]" id="tiene_reconocimiento_publicos_si" value="1"
                                class="form-control-credito tiene-reconocimiento-publico" {{ in_array('1', old('tiene_reconocimiento_publicos', [])) ? 'checked' : '' }}
                                style="width: 48%; height: 100%; border: none; background: transparent;">
                            <input type="checkbox" name="tiene_reconocimiento_publicos[]" id="tiene_reconocimiento_publicos_no" value="0"
                                class="form-control-credito tiene-reconocimiento-publico" {{ in_array('0', old('tiene_reconocimiento_publicos', [])) ? 'checked' : '' }}
                                style="width: 48%; height: 100%; border: none; background: transparent;">
                        </div>

                    </div>

                    <div class="row"
                        style="padding: 0 3.6%; margin: 2.1% 0 0 0;height: 1.4%; justify-content: space-between;">
                        <div class="col" style="width: 38%; gap: 1%; justify-content: space-between;">
                            <input type="checkbox" name="relacion_con_persona_expuesta_publicamente[]"
                                id="relacion_con_persona_expuesta_publicamente_si" value="1" {{ in_array('1', old('relacion_con_persona_expuesta_publicamente', [])) ? 'checked' : '' }}
                                class="form-control-credito relacion-persona-expuesta-publicamente"
                                style="height: 100%; border: none; background-color: transparent;">
                            <input type="checkbox" name="relacion_con_persona_expuesta_publicamente[]"
                                id="relacion_con_persona_expuesta_publicamente_no" value="0" {{ in_array('0', old('relacion_con_persona_expuesta_publicamente', [])) ? 'checked' : '' }}
                                class="form-control-credito relacion-persona-expuesta-publicamente"
                                style="height: 100%; border: none; background-color: transparent;">
                        </div>
                        <div class="col"
                            style="width: 37%;  justify-content: space-between; margin: 0% 0 0 0; padding: 0 0 0 4.8%; align-items: center;">
                            <input type="checkbox" name="estado_civil[]" id="estado_civil" value="soltero"
                                class="form-control-credito estado-civil" {{ in_array('soltero', old('estado_civil', [])) ? 'checked' : '' }}
                                style="width: 3%; height: 45%; border: none; background-color: transparent; margin: 0 0 0 0.8%; padding: 0">
                            <input type="checkbox" name="estado_civil[]" id="estado_civil" value="casado"
                                class="form-control-credito estado-civil" {{ in_array('casado', old('estado_civil', [])) ? 'checked' : '' }}
                                style="width: 3%; height: 45%; border: none; background-color: transparent; margin: 0 -5.5% 0 1%; padding: 0">
                            <input type="checkbox" name="estado_civil[]" id="estado_civil" value="union_libre"
                                class="form-control-credito estado-civil" {{ in_array('union_libre', old('estado_civil', [])) ? 'checked' : '' }}
                                style="width: 3%; height: 45%; border: none; background-color: transparent; margin: 0 2.3% 0 0; padding: 0">
                            <input type="checkbox" name="estado_civil[]" id="estado_civil" value="separado"
                                class="form-control-credito estado-civil" {{ in_array('separado', old('estado_civil', [])) ? 'checked' : '' }}
                                style="width: 3%; height: 45%; border: none; background-color: transparent; margin: 0 -2% 0 2%; padding: 0">
                            <input type="checkbox" name="estado_civil[]" id="estado_civil" value="viudo"
                                class="form-control-credito estado-civil" {{ in_array('viudo', old('estado_civil', [])) ? 'checked' : '' }}
                                style="width: 3%; height: 45%; border: none; background-color: transparent; margin: 0 2.3% 0 -0.3%; padding: 0">
                        </div>
                        <div class="col"
                            style="width: 23%; margin: 0.3% 0 0 0; justify-content: space-between; padding: 0 1% 0 2.8%; align-items: center;">
                            <input type="checkbox" name="tipo_dentificacion_conyuge[]" id="tipo_identificacion_conyuge"
                                value="cedula_diudadania" class="form-control-credito tipo-identificacion-conyugue" {{ in_array('cedula_ciudadania', old('tipo_identificacion_conyuge', [])) ? 'checked' : '' }}
                                style="margin: 0 -0.7% 0 0.7%; width: 6%; height: 50%; padding: 0; border: none; background-color: transparent;">
                            <input type="checkbox" name="tipo_identificacion_conyuge[]" id="tipo_identificacion_conyuge"
                                value="tarjeta_identidad" class="form-control-credito tipo-identificacion-conyugue" {{ in_array('tarjeta_identidad', old('tipo_identificacion_conyuge', [])) ? 'checked' : '' }}
                                style="margin: 0 2.8% 0 -2.8%; width: 6%; height: 50%; padding: 0; border: none; background-color: transparent;">
                            <input type="checkbox" name="tipo_identificacion_conyuge[]" id="tipo_identificacion_conyuge"
                                value="pasaporte" class="form-control-credito tipo-identificacion-conyugue" {{ in_array('pasaporte', old('tipo_identificacion_conyuge', [])) ? 'checked' : '' }}
                                style="margin: 0 2.5% 0 -2.5%; width: 6%; height: 50%; padding: 0; border: none; background-color: transparent;">
                            <input type="checkbox" name="tipo_identificacion_conyuge[]" id="tipo_identificacion_conyuge"
                                value="cedula_extranjeria" class="form-control-credito tipo-identificacion-conyugue" {{ in_array('cedula_extranjeria', old('tipo_identificacion_conyuge', [])) ? 'checked' : '' }}
                                style="margin: 0 1.6% 0 -1.6%; width: 6%; height: 50%; padding: 0; border: none; background-color: transparent;">
                        </div>
                    </div>

                    <div class="row" style="padding: 0 3.6%; margin: 2.04% 0 0 0;height: 1.4%; gap: 1%;">
                        <div class="col" style="width: 38.5%;">
                            <input type="text" name="nombre_conyuge" id="nombre_conyuge"
                                class="form-control-credito letters-only" maxlength="50" value="{{ old('nombre_conyuge') }}">
                        </div>
                        <div class="col" style="width: 38%;">
                            <input type="text" name="numero_identificacion_conyuge" id="numero_identificacion_conyuge"
                                class="form-control-credito numeric-only" maxlength="50" value="{{ old('numero_identificacion_conyuge') }}">
                        </div>
                        <div class="col" style="width: 23.5%;">
                            <input type="text" name="telefono_conyuge" id="telefono_conyuge"
                                class="form-control-credito numeric-only" maxlength="10" value="{{ old('telefono_conyuge') }}">
                        </div>
                    </div>




                    {{-- ---------------------------------------- SUMINISTRADO EN LA EMPRESA ---------------------------------------- --}}

                    <div class="row" style="padding: 0 3.6%; margin: 6.9% 0 0 0; height: 1.4%; gap: 1%;">
                        <div class="col" style="width: 28.3%;">
                            <input type="text" name="nit_empresa" id="nit_empresa"
                                class="form-control-credito asterisk  numeric-only" maxlength="50" value="{{ old('nit_empresa') }}">
                        </div>
                        <div class="col" style="width: 36.4%;">
                            <input type="text" name="nombre_empresa" id="nombre_empresa"
                                class="form-control-credito asterisk " maxlength="50" value="{{ old('nombre_empresa') }}">
                        </div>
                        <div class="col" style="width: 35.3%;">
                            <input type="text" name="direccion_empresa" id="direccion_empresa"
                                class="form-control-credito asterisk" maxlength="50" value="{{ old('direccion_empresa') }}">
                        </div>
                    </div>

                    <div class="row" style="padding: 0 3.6%; margin: 2.08% 0 0 0; height: 1.4%; gap: 1%;">
                        <div class="col" style="width: 60.5%">
                            <input type="text" name="cargo_que_desempeña" id="cargo_que_desempeña"
                                class="form-control-credito asterisk letters-only" maxlength="50" value="{{ old('cargo_que_desempeña') }}">
                        </div>
                        <div class="col" style="width: 39.5%">
                            <input type="text" name="telefono_empresa" id="telefono_empresa"
                                class="form-control-credito asterisk numeric-only" maxlength="10" value="{{ old('telefono_empresa') }}">
                        </div>
                    </div>

                    {{-- ---------------------------------------- INFORMACION LABORAL ---------------------------------------- --}}

                    <div class="row"
                        style="padding: 0 3.8% 0 21.3%; margin: 6.8% 0 0 0; height: 1.2%; justify-content: space-between;">
                        <div class="col" style="width: 38%">
                            <input type="text" name="salario_basico_mensual" id="salario_basico_mensual"
                                class="form-control-credito numeric-only" maxlength="20" value="{{ old('salario_basico_mensual') }}">
                        </div>
                        <div class="col" style="width: 37.7%">
                            <input type="text" name="deduccion_de_salarios" id="deduccion_de_salarios"
                                class="form-control-credito numeric-only" maxlength="20" value="{{ old('deduccion_de_salarios') }}">
                        </div>
                    </div>

                    <div class="row"
                        style="padding: 0 3.8% 0 21.3%; margin: 0.4% 0 0 0; height: 1.2%; justify-content: space-between;">
                        <div class="col" style="width: 38%">
                            <input type="text" name="otros_ingresos" id="otros_ingresos"
                                class="form-control-credito numeric-only" maxlength="20" value="{{ old('otros_ingresos') }}">
                        </div>
                        <div class="col" style="width: 37.7%">
                            <input type="text" name="prestamos_libranza" id="prestamos_libranza"
                                class="form-control-credito numeric-only" maxlength="20" value="{{ old('prestamos_libranza') }}">
                        </div>
                    </div>

                    <div class="row"
                        style="padding: 0 3.8% 0 4%; margin: 0.4% 0 0 0; height: 1.2%; justify-content: space-between;">
                        <div class="col"
                            style="width: 50%; justify-content: space-between; gap; 1%; margin: 0 0.3% 0 -0.3%">
                            <input type="text" name="otros_ingresos_1_tipo" id="otros_ingresos_1_tipo"
                                class="form-control-credito letters-only"
                                style="width: 35%; font-size: 0.78vw; padding: 0 1.5%; margin: 0; background-color: transparent;"
                                maxlength="40" value="{{ old('otros_ingresos_1_tipo') }}">
                            <input type="text" name="otros_ingresos_1_value" id="otros_ingresos_1_value"
                                class="form-control-credito numeric-only" style="width: 61.8%;" maxlength="20" value="{{ old('otros_ingresos_1_value') }}">
                        </div>
                        <div class="col" style="width: 30.7%">
                            <input type="text" name="prestamos_ordinarios" id="prestamos_ordinarios"
                                class="form-control-credito numeric-only" maxlength="20" value="{{ old('prestamos_ordinarios') }}">
                        </div>
                    </div>

                    <div class="row"
                        style="padding: 0 3.8% 0 4%; margin: 0.4% 0 0 0; height: 1.2%; justify-content: space-between;">
                        <div class="col"
                            style="width: 50%; justify-content: space-between; gap; 1%; margin: 0 0.3% 0 -0.3%">
                            <input type="text" name="otros_ingresos_2_tipo" id="otros_ingresos_2_tipo"
                                class="form-control-credito letters-only"
                                style="width: 35%; font-size: 0.78vw; padding: 0 1.5%; margin: 0; background-color: transparent;"
                                maxlength="40" value="{{ old('otros_ingresos_2_tipo') }}">
                            <input type="text" name="otros_ingresos_2_value" id="otros_ingresos_2_value"
                                class="form-control-credito numeric-only" style="width: 61.8%;" maxlength="20">
                        </div>
                        <div class="col" style="width: 30.7%">
                            <input type="text" name="embargo" id="embargo"
                                class="form-control-credito numeric-only" maxlength="20" value="{{ old('embargo') }}">
                        </div>
                    </div>

                    <div class="row"
                        style="padding: 0 3.8% 0 4%; margin: 0.4% 0 0 0; height: 1.2%; justify-content: space-between;">
                        <div class="col"
                            style="width: 50%; justify-content: space-between; gap; 1%; margin: 0 0.3% 0 -0.3%">
                            <input type="text" name="otros_ingresos_3_tipo" id="otros_ingresos_3_tipo"
                                class="form-control-credito letters-only"
                                style="width: 35%; font-size: 0.78vw; padding: 0 1.5%; margin: 0; background-color: transparent;"
                                maxlength="40" value="{{ old('otros_ingresos_3_tipo') }}">
                            <input type="text" name="otros_ingresos_3_value" id="otros_ingresos_3_value"
                                class="form-control-credito numeric-only" style="width: 61.8%;" maxlength="20" value="{{ old('otros_ingresos_3_value') }}">
                        </div>
                        <div class="col" style="width: 30.7%">
                            <input type="text" name="gastos_familiares" id="gastos_familiares"
                                class="form-control-credito numeric-only" maxlength="20" value="{{ old('gastos_familiares') }}">
                        </div>
                    </div>

                    <div class="row"
                        style="padding: 0 3.8% 0 21.3%; margin: 0.4% 0 0 0; height: 1.2%; justify-content: space-between;">
                        <div class="col" style="width: 38%">
                            <input type="text" name="total_salarios" id="total_salarios"
                                class="form-control-credito asterisk numeric-only" maxlength="20" value="{{ old('total_salarios') }}">
                        </div>
                        <div class="col" style="width: 37.7%">
                            <input type="text" name="total_descuentos" id="total_descuentos"
                                class="form-control-credito asterisk numeric-only" maxlength="20" value="{{ old('total_descuentos') }}">
                        </div>
                    </div>

                    <div class="row" style="padding: 0 3.6%; margin: 2.2% 0 0 0;height: 1.15%; gap: 1%;">
                        <div class="col" style="width: 50%;">
                            <input type="text" name="tipo_contrato" id="tipo_contrato"
                                class="form-control-credito letters-only" maxlength="20" value="{{ old('tipo_contrato') }}">
                        </div>
                        <div class="col" style="width: 24%;">
                            <input type="date" name="fecha_ingreso" id="fecha_ingreso" class="form-control-credito" value="{{ old('fecha_ingreso') }}">
                        </div>
                        <div class="col" style="width: 25%;">
                            <input type="date" name="fecha_vencimiento_contrato" id="fecha_vencimiento_contraro"
                                class="form-control-credito" value="{{ old('fecha_vencimiento_contrato') }}">
                        </div>
                    </div>

                    <div class="row" style="padding: 0 3.6%; margin: 2.3% 0 0 0;height: 1.15%; gap: 1%;">
                        <div class="col" style="width: 24.5%;">
                            <input type="text" name="egresos_mensuales" id="egresos_mensuales"
                                style="padding-left: 10%;" class="form-control-credito numeric-only" maxlength="20" value="{{ old('egresos_mensuales') }}">
                        </div>
                        <div class="col" style="width: 24.5%;">
                            <input type="text" name="activos" id="activos"
                                class="form-control-credito numeric-only" style="padding-left: 10%;" maxlength="20" value="{{ old('activos') }}">
                        </div>
                        <div class="col" style="width: 50%;">
                            <input type="text" name="pasivos" id="pasivos"
                                class="form-control-credito numeric-only" style="padding-left: 5%;" maxlength="20" value="{{ old('pasivos') }}">
                        </div>
                    </div>

                    <div class="row"
                        style="justify-content: right; padding: 0 3.8%; height: 1.35%; margin: 0.4% 0 0 0">
                        <div class="col" style="width: 21.5%; justify-content: space-between; gap: 1%;">
                            <input type="checkbox" name="afinidad_consanguinidad_familiares_peps[]"
                                id="afinidad_consanguinidad_familiares_peps_si" value="1" style="width: 46%; height: 100%; border: none; background-color: transparent;"
                                class="form-control-credito afinidad-consanguinidad-familiares-peps" {{ in_array('1', old('afinidad_consanguinidad_familiares_peps', [])) ? 'checked' : '' }}>
                            <input type="checkbox" name="afinidad_consanguinidad_familiares_peps[]"
                                id="afinidad_consanguinidad_familiares_peps_no" value="0" style="width: 48%; height: 100%; border: none; background-color: transparent;"
                                class="form-control-credito afinidad-consanguinidad-familiares-peps" {{ in_array('0', old('afinidad_consanguinidad_familiares_peps', [])) ? 'checked' : '' }}>
                        </div>
                    </div>

                    <div class="row"
                        style="justify-content: right; padding: 0 3.8%; margin: 0.5% 0 0 0; height: 1.35%;">
                        <div class="col" style="width: 67%;">
                            <input type="text" name="nombre_cargo_peps" id="nombre_cargo_peps"
                                class="form-control-credito letters-only" maxlength="50" value="{{ old('nombre_cargo_peps') }}">
                        </div>
                    </div>

                    {{-- ---------------------------------------- DECLARACION DE ORIGEN DE FONDOS ---------------------------------------- --}}

                    <div class="row" style="justify-content: left; margin-top: 7.5%; padding: 0 3.5%;height: 1.2%;">
                        <div class="col checkbox-group-custom"
                            style="margin-left: 26.5%; width: 14.5%; justify-content: space-between; align-items: flex-end;">
                            <input type="checkbox" name="realiza_transacciones_moneda_extrangera[]" {{ in_array('1', old('realiza_transacciones_moneda_extrangera', [])) ? 'checked' : '' }}
                                id="realiza_transacciones_moneda_extrangera" value="1"
                                style="width: 36%; height: 60%; border: none; padding: 0; margin: 0;"
                                class="form-control-credito transacciones-moneda-extrangera" maxlength="1" >
                            <input type="checkbox" name="realiza_transacciones_moneda_extrangera[]"
                                id="realiza_transacciones_moneda_extrangera" value="0" {{ in_array('0', old('realiza_transacciones_moneda_extrangera', [])) ? 'checked' : '' }}
                                style="width: 36%; height: 60%; border: none; padding: 0; margin: 0;"
                                class="form-control-credito transacciones-moneda-extrangera" maxlength="1">
                        </div>
                    </div>

                    <div class="row" style="justify-content: left; margin-top: 0.1%; padding: 0 3.5%;height: 1.2%;">
                        <div class="col checkbox-group-custom"
                            style="margin: 0 2% 0 10%; gap: 5%; justify-content: space-between; align-items: flex-end; width: 90%;">
                            <input type="checkbox" value="1" name="importaciones" id="importaciones"
                                class="form-control-credito" {{ in_array('1', old('importaciones', [])) ? 'checked' : '' }}
                                style="width: 6%; height: 60%; border: none; background-color: transparent; padding: 0; margin: 0  0.5% 0 -0.5%;">
                            <input type="checkbox" value="1" name="exportaciones" id="exportaciones"
                                class="form-control-credito" {{ in_array('1', old('exportaciones', [])) ? 'checked' : '' }}
                                style="width: 6%; height: 60%; border: none; background-color: transparent; padding: 0; margin: 0 3.3% 0 -3.3%;">
                            <input type="checkbox" value="1" name="inversiones" id="inversiones"
                                class="form-control-credito" {{ in_array('1', old('inversiones', [])) ? 'checked' : '' }}
                                style="width: 6%; height: 60%; border: none; background-color: transparent; padding: 0; margin: 0 7.8% 0 -7.8%;">
                            <input type="checkbox" value="1" name="transferencias" id="transferencias"
                                class="form-control-credito" {{ in_array('1', old('transferencias', [])) ? 'checked' : '' }}
                                style="width: 6%; height: 60%; border: none; background-color: transparent; padding: 0; margin: 0 10% 0 -10%;">
                            <input type="checkbox" value="1" name="prestamos_moneda_extranjera"
                                id="prestamos_moneda_extranjera" class="form-control-credito" {{ in_array('1', old('prestamos_moneda_extranjera', [])) ? 'checked' : '' }}
                                style="width: 22%; height: 60%; border: none; background-color: transparent; padding: 0; margin: 0 0 0 0;">
                        </div>
                    </div>

                    <div class="row" style="justify-content: left; padding: 0 3.5%;height: 1.2%; margin: 0.2% 0 0 0;">
                        <div class="col checkbox-group-custom"
                            style="margin: 0 2% 0 10.7%; gap: 5%; justify-content: space-between; align-items: flex-end; width: 90%;">
                            <input type="checkbox" value="1" name="pagos_de_servicio" id="pagos_de_servicio"
                                class="form-control-credito" {{ in_array('1', old('pagos_de_servicio', [])) ? 'checked' : '' }}
                                style="width: 6%; height: 60%; border: none; background-color: transparent;"
                                maxlength="1">
                            <input type="checkbox" value="1" name="otros" id="otros"
                                class="form-control-credito" {{ in_array('1', old('otros', [])) ? 'checked' : '' }}
                                style="width: 6% ; height: 60%; border: none; background-color: transparent; margin: 0 0.8% 0 -0.8%"
                                maxlength="1">
                            <input type="text" name="detalles_pagos" id="detalles_pagos" class="form-control-credito"
                                style="width: 74%; height: 80%; border: none; background-color: transparent;"
                                maxlength="90" {{ old('detalles_pagos') }}>
                        </div>
                    </div>

                    <div class="row" style="padding: 0 3.5%;height: 1.2%; margin-top: 0.2%;">
                        <div class="col checkbox-group-custom"
                            style="margin: 0 0 0 28.1%; justify-content: space-between; align-items: flex-end; width: 14.5%;">
                            <input type="checkbox" value="1" name="sujeto_obligaciones_tributarias_exterior[]" {{ in_array('1', old('sujeto_obligaciones_tributarias_exterior', [])) ? 'checked' : '' }}
                                id="sijeto_obligaciones_tributarias_exterior"
                                class="form-control-credito obligacion-tributaria"
                                style="width: 38%; height: 60%; border: none; background-color: transparent;"
                                maxlength="1">
                            <input type="checkbox" value="0" name="sujeto_obligaciones_tributarias_exterior[]" {{ in_array('0', old('sujeto_obligaciones_tributarias_exterior', [])) ? 'checked' : '' }}
                                id="sijeto_obligaciones_tributarias_exterior"
                                class="form-control-credito obligacion-tributaria"
                                style="width: 38%; height: 60%; border: none; background-color: transparent;"
                                maxlength="1">
                        </div>
                    </div>

                    {{-- ---------------------------------------- CARACTERISTICAS DEL CREDITO ---------------------------------------- --}}

                    <div class="row" style="padding: 0 3.6%; margin: 8.2% 0 0 0; height: 1.4%; ">
                        <div class="col"
                            style="width: 100%;  align-items: center; margin: 0.2% 0.8% 0 4.9%; justify-content: space-between; gap: 1%;">
                            <input type="checkbox" name="tipo_credito[]"id="tipo_credito" value="salud"
                                class="form-control-credito tipo-credito"
                                style="margin: 0 0.4% 0 -0.4%; width: 2%; height: 60%; border: none; background-color: transparent;"
                                maxlength="1" {{ in_array('salud', old('tipo_credito', [])) ? 'checked' : '' }}>
                            <input type="checkbox" name="tipo_credito[]" id="tipo_credito" value="educacion"
                                class="form-control-credito tipo-credito"
                                style="margin: 0 -0.3% 0 0.3%; width: 2%; height: 60%; border: none; background-color: transparent;"
                                maxlength="1" {{ in_array('educacion', old('tipo_credito', [])) ? 'checked' : '' }}>
                            <input type="checkbox" name="tipo_credito[]" id="tipo_credito" value="capacitacion"
                                class="form-control-credito tipo-credito"
                                style="margin: 0 -2% 0 2%; width: 2%; height: 60%; border: none; background-color: transparent;"
                                maxlength="1" {{ in_array('capacitacion', old('tipo_credito', [])) ? 'checked' : '' }}>
                            <input type="checkbox" name="tipo_credito[]" id="tipo_credito" value="recreacion"
                                class="form-control-credito tipo-credito"
                                style="margin: 0 -3.4% 0 3.4%; width: 2%; height: 60%; border: none; background-color: transparent;"
                                maxlength="1" {{ in_array('recreacion', old('tipo_credito', [])) ? 'checked' : '' }}>
                            <input type="checkbox" name="tipo_credito[]" id="tipo_credito" value="vivienda"
                                placeholder="aa" class="form-control-credito tipo-credito"
                                style="margin: 0 -1.7% 0 1.7%; width: 2%; height: 60%; border: none; background-color: transparent;"
                                maxlength="1" {{ in_array('vivienda', old('tipo_credito', [])) ? 'checked' : '' }}>
                            <input type="checkbox" name="tipo_credito[]" id="tipo_credito" value="consumo"
                                class="form-control-credito tipo-credito"
                                style="margin: 0 -0.2% 0 0.2%; width: 2%; height: 60%; border: none; background-color: transparent;"
                                maxlength="1" {{ in_array('consumo', old('tipo_credito', [])) ? 'checked' : '' }}>
                        </div>
                    </div>


                    <div class="row" style="padding: 0 3.6%; margin: 2.3% 0 0 0; height: 1.2%; gap: 1%;">
                        <div class="col" style="width: 50%;">
                            <input type="text" name="cuantia_credito" id="cuantia_credito"
                                class="form-control-credito" style="" maxlength="50" value="{{ old('cuantia_credito') }}">
                        </div>
                        <div class="col" style="width: 50%;">
                            <input type="text" name="plazo_amortizacion" id="plazo_amortizacion"
                                class="form-control-credito" style="" maxlength="50" value="{{ old('plazo_amortizacion') }}">
                        </div>
                    </div>

                    {{-- ---------------------------------------- REFERENCIA PERSONAL ---------------------------------------- --}}

                    <div class="row" style="padding: 0 3.6%; margin: 6.4% 0 0 0;height: 1.4%; gap: 1%;">
                        <div class="col" style="width: 33.1%;">
                            <input type="text" name="cedula_referencia" id="cedula_referencia"
                                class="form-control-credito asterisk numeric-only" maxlength="50" value="{{ old('cedula_referencia') }}">
                        </div>
                        <div class="col" style="width: 66.9%;">
                            <input type="text" name="nombre_referencia" id="nombre_referencia"
                                class="form-control-credito asterisk letters-only" maxlength="50" value="{{ old('nombre_referencia') }}">
                        </div>
                    </div>

                    <div class="row" style="padding: 0 3.6%; margin: 2% 0 0 0;height: 1.4%; gap: 1%;">
                        <div class="col" style="width: 30%;">
                            <input type="text" name="telefono_referencia" id="telefono_referencia"
                                class="form-control-credito asterisk numeric-only" maxlength="10" value="{{ old('telefono_referencia') }}">
                        </div>
                        <div class="col" style="width: 41.8%;">
                            <input type="text" name="direccion_referencia" id="direccion_referencia"
                                class="form-control-credito asterisk " maxlength="50" value="{{ old('direccion_referencia') }}">
                        </div>
                        <div class="col" style="width: 28.2%;">
                            <input type="text" name="municipio_referencia" id="municiopio_referencia"
                                class="form-control-credito asterisk letters-only" maxlength="50" value="{{ old('municipio_referencia') }}">
                        </div>
                    </div>

                    <input type="submit" value="Enviar" class="btn btn-primary"
                        style="margin: 18.5% 0 0 0; width: 100%; height: 2%; font-size: 1.2vw; padding: 0; border-radius: 0;">

                </form>
            </div>
        </div>

        <div class="pagina">
            <img src="/img/Credito_Comba_2.jpg" alt="Imagen de fondo" class="background-image">
        </div>
    </div>

@endsection

@section('scripts')
    {{-- CONTROLA CARACTERES NUMERICOS --}}
    <script>
        document.querySelectorAll('.numeric-only').forEach(input => {
            input.addEventListener('input', function() {
                this.value = this.value.replace(/[^0-9-]/g, '');
            });
        });
    </script>

    {{-- CONTROLA CARACTERES ALFABETICOS --}}
    <script>
        document.querySelectorAll('.letters-only').forEach(input => {
            input.addEventListener('input', function() {
                this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '');
            });
        });
    </script>

    {{-- CONTROLA LOS CHECKBOX  --}}
    <script>
        // Función para manejar la selección de checkboxes
        function setupCheckboxGroup(className) {
            const checkboxes = document.querySelectorAll(`.${className}`);

            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    if (this.checked) {
                        checkboxes.forEach(otherCheckbox => {
                            if (otherCheckbox !== this) {
                                otherCheckbox.checked = false;
                            }
                        });
                    }
                });
            });
        }

        // Configura los grupos de checkboxes
        setupCheckboxGroup('cabeza-hogar');
        setupCheckboxGroup('hijos');
        setupCheckboxGroup('personas-cargo');
        setupCheckboxGroup('maneja-recursos-publicos');
        setupCheckboxGroup('cargos-publicos');
        setupCheckboxGroup('tiene-reconocimiento-publico');
        setupCheckboxGroup('relacion-persona-expuesta-publicamente');
        setupCheckboxGroup('afinidad-consanguinidad-familiares-peps');

        setupCheckboxGroup('tipo-identificacion');
        setupCheckboxGroup('tipo-vivienda');
        setupCheckboxGroup('nivel-estudio');
        setupCheckboxGroup('estado-civil');
        setupCheckboxGroup('tipo-identificacion-conyugue');
        setupCheckboxGroup('transacciones-moneda-extrangera');
        setupCheckboxGroup('obligacion-tributaria');
        setupCheckboxGroup('tipo-credito');
    </script>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        // Seleccionar solo los inputs con la clase 'asterisk'
        const inputs = document.querySelectorAll("input.asterisk");

        inputs.forEach(input => {
            // Crear el asterisco y añadirlo al div padre
            const label = document.createElement("span");
            label.textContent = "*";
            label.style.color = "red";
            label.style.marginRight = "0";
            label.style.fontSize = "1vw";


            // Insertar el asterisco antes del input
            input.parentElement.insertBefore(label, input);

            // Revisar si el input ya tiene un valor al cargar la página
            if (input.value) {
                label.style.display = "none"; // Ocultar el asterisco si ya tiene valor
            }

            // Escuchar el evento de entrada
            input.addEventListener("input", () => {
                // Si hay valor en el input, ocultamos el asterisco; si no, lo mostramos
                label.style.display = input.value ? "none" : "inline";
            });
        });
    });
</script>


@endsection
