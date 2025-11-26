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
        Schema::create('documentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Usuario que sube el documento
            $table->enum('tipo', ['certificado', 'volante_pago', 'transporte']); // Distinción entre los tipos de documentos
            $table->string('nombre_archivo'); // Nombre del archivo almacenado
            $table->string('ruta_archivo'); // Ruta donde se guarda el archivo
            $table->text('descripcion')->nullable(); // Descripción opcional del documento
            $table->enum('estado', ['pendiente', 'modificado'])->default('pendiente'); // Estado del documento
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documentos');
    }
};
