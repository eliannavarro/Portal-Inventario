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
        Schema::create('history', function (Blueprint $table) {
            $table->id();
    
            // Definir las columnas primero
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('solicitud_id');
            
            $table->json('archivos_id');
            $table->text('comentarios')->nullable();
            $table->enum('estado', ['pendiente', 'aprobada', 'rechazada', 'incompleto'])->default('pendiente');
            
            $table->timestamps();
            
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('solicitud_id')->references('id')->on('solicitudes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('history');
    }
};
