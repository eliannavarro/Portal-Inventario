<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateArchivosSolicitudesTable extends Migration
{
    public function up()
    {
        Schema::create('archivos_solicitudes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('solicitud_id')->constrained('solicitudes')->onDelete('no action');
            $table->string('nombre_archivo');
            $table->enum('subido_por', ['administrador','usuario']);
            $table->string('ruta_archivo');
            $table->string('ruta_descarga');
            $table->enum('tipo_archivo', [
                'registro_civil', 'cedula_ciudadania', 'tarjeta_identidad',
                'acta_matrimonio', 'acta_convivencia_notariada',
                'certificado_escolar', 'certificado_estudio',
                'certificado_eps_padres', 'declaracion_juramentada',
                'Formato_Prestamo','auxilio_de_lentes', 'archivo_adjunto',
                'certificado_estudios'
            ]);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('archivos_solicitudes');
    }
}
