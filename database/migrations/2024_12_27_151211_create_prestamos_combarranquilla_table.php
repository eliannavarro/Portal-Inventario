<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('prestamo_combarranquilla', function (Blueprint $table) {
            $table->id();
            $table->foreignId('solicitud_id')->constrained('solicitudes');

            // Fechas
            $table->date('fecha_solicitud')->nullable();
            $table->date('fecha_nacimiento')->nullable();
            $table->date('fecha_expedicion')->nullable();
            $table->date('fecha_ingreso')->nullable();
            $table->date('fecha_vencimiento_contrato')->nullable();

            // Datos personales
            $table->string('nombres');
            $table->string('lugar_nacimiento')->nullable();
            $table->string('tipo_identificacion');
            $table->string('numero_identificacion');
            $table->string('lugar_expedicion')->nullable();
            $table->string('cabeza_hogar')->nullable();
            $table->boolean('hijos')->default(false);
            $table->boolean('personas_cargo')->default(false);

            // Información de vivienda
            $table->string('tipo_vivienda')->nullable();
            $table->string('direccion_residencia')->nullable();
            $table->string('ciudad')->nullable();
            $table->string('departamento')->nullable();
            $table->string('estrato')->nullable();
            $table->string('barrio')->nullable();

            // Contacto
            $table->string('correo')->nullable();
            $table->string('telefono')->nullable();
            $table->string('celular')->nullable();

            // Información adicional
            $table->string('nivel_estudio')->nullable();
            $table->boolean('maneja_recursos_publicos')->default(false);
            $table->boolean('ejerce_cargos_publicos')->default(false);
            $table->boolean('tiene_reconocimiento_publicos')->default(false);
            $table->boolean('relacion_con_persona_expuesta_publicamente')->default(false);
            $table->string('estado_civil')->nullable();

            // Información del cónyuge
            $table->string('tipo_identificacion_conyuge')->nullable();
            $table->string('nombre_conyuge')->nullable();
            $table->string('numero_identificacion_conyuge')->nullable();
            $table->string('telefono_conyuge')->nullable();

            // Información laboral
            $table->string('nit_empresa')->nullable();
            $table->string('nombre_empresa')->nullable();
            $table->string('direccion_empresa')->nullable();
            $table->string('cargo_que_desempeña')->nullable();
            $table->string('telefono_empresa')->nullable();
            $table->decimal('salario_basico_mensual', 10, 2)->nullable();
            $table->decimal('deduccion_de_salarios', 10, 2)->nullable();
            $table->decimal('otros_ingresos', 10, 2)->nullable();
            $table->decimal('prestamos_libranza', 10, 2)->nullable();
            $table->decimal('prestamos_ordinarios', 10, 2)->nullable();
            $table->decimal('embargo', 10, 2)->nullable();

            // Ingresos adicionales
            $table->string('otros_ingresos_1_tipo')->nullable();
            $table->decimal('otros_ingresos_1_value', 10, 2)->nullable();
            $table->string('otros_ingresos_2_tipo')->nullable();
            $table->decimal('otros_ingresos_2_value', 10, 2)->nullable();
            $table->string('otros_ingresos_3_tipo')->nullable();
            $table->decimal('otros_ingresos_3_value', 10, 2)->nullable();

            // Información financiera
            $table->decimal('gastos_familiares', 10, 2)->nullable();
            $table->decimal('total_salarios', 10, 2)->nullable();
            $table->decimal('total_descuentos', 10, 2)->nullable();
            $table->string('tipo_contrato')->nullable();
            $table->decimal('egresos_mensuales', 10, 2)->nullable();
            $table->decimal('activos', 10, 2)->nullable();
            $table->decimal('pasivos', 10, 2)->nullable();

            // Información sobre PEPs
            $table->boolean('afinidad_consanguinidad_familiares_peps')->default(false);
            $table->string('nombre_cargo_peps')->nullable();

            // Información del crédito
            $table->text('detalles_pagos')->nullable();
            $table->decimal('cuantia_credito', 10, 2)->nullable();
            $table->string('plazo_amortizacion')->nullable();

            // Referencias
            $table->string('cedula_referencia')->nullable();
            $table->string('nombre_referencia')->nullable();
            $table->string('telefono_referencia')->nullable();
            $table->string('direccion_referencia')->nullable();
            $table->string('municipio_referencia')->nullable();

            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prestamos_combarranquilla');
    }
};
