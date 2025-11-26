<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('prestamos', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('solicitud_id')->constrained('solicitudes')->onDelete('no action');
            $table->foreignId('user_id')->constrained()->onDelete('no action');
            $table->enum('tipo', ['solicitud_prestamo','anticipo_arriendo_moto','anticipo_sueldo','anticipo_primas']);
            $table->string('name');
            $table->string('cedula');
            $table->string('valor_solicitado');
            $table->string('empleado');
            $table->string('fecha');
            $table->text('proposito');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prestamos');
    }
};
