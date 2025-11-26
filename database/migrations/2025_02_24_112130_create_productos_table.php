<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('departamento_id')->constrained()->onDelete('cascade');
            $table->string('codigo')->unique();
            $table->string('nombre');
            $table->string('descripcion');
            $table->string('marca');
            $table->enum('empresa', ['RIB', 'TIC']);
            $table->enum('categoria', [
                'EQUIPOS_TECNOLOGICOS',
                'SUMINISTROS_DE_OFICINA',
                'DOTACION_Y_UNIFORMES',
                'ELEMENTOS_DE_PROTECCION_PERSONAL',
                'HERRAMIENTAS_Y_EQUIPOS_DE_TRABAJO',
                'MATERIAL_LOGISTICO',
                'EQUIPOS_EN_MANTENIMIENTO_O_BAJA'
            ]);
            $table->integer('stock_min')->default(value: 0);
            $table->integer('stock')->default(value: 0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
