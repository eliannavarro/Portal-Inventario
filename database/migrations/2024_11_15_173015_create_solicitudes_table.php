<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSolicitudesTable extends Migration
{
    public function up()
    {
        Schema::create('solicitudes', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 10)->unique();
            $table->foreignId('user_id')->constrained()->onDelete('no action');
            $table->enum('tipo', [
                'eps', 
                'caja_compensacion', 
                'prestamo',
                'auxilio_de_lentes', 
                'vacaciones_y_permisos',
                'certificaciones_laborales',
                'actualizacion_datos_personales',
                'descargos_o_quejas_laborales',
                'solicitudes_contratacion_o_despido',
                'mantenimiento_instalaciones',
                'solicitud_insumos_papeleria',
                'transporte_corporativo',
                'seguridad_higiene',
                'infraestructura_mobiliario',
                'soporte_equipos_software',
                'accesos_plataformas_sistemas',
                'configuracion_correos_electronicos',
                'reporte_fallas_tecnicas',
                'solicitud_licencias_software',
                'reembolsos_viaticos',
                'pagos_facturacion',
                'solicitud_anticipos',
                'consultas_nomina_descuentos',
                'reportes_gastos',
                'solicitud_prestamo',
                'anticipo_arriendo_moto',
                'anticipo_sueldo',
                'anticipo_primas',
            ]);
            $table->enum('categoria', [
                'hijo_menor_18',
                'hijo_18_25',
                'conyuge',
                'padres',
                'padres_mayores_60',
                'prestamo_libranza',
                'prestamo_corporativo_rib',
                'prestamo_corporativo_tic_primas',
                'prestamo_corporativo_rib_sueldo',
                'prestamo_corporativo_tic_sueldo',
                'auxilio_de_lentes',
                'recursos_humanos',
                'compras',
                'tecnologia_soporte',
                'finanzas_contabilidad',
            ]);

            $table->enum('estado', ['pendiente', 'aprobada', 'rechazada', 'incompleto'])->default('pendiente');
            $table->foreignId('respondida_por')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('solicitudes');
    }
}
