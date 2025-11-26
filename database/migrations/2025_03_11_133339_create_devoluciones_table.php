<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('devoluciones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('detalle_salida_id');
            $table->unsignedBigInteger('usuario_id');
            $table->integer('cantidad');
            $table->string('motivo');
            $table->enum('estado', ['devuelto', 'descartado'])->default('devuelto');
            $table->timestamps();
        
            // Llaves foráneas
            // $table->foreignId('salida_id')->constrained(table: 'salidas')->onDelete('cascade');
            $table->foreign('detalle_salida_id')->references('id')->on('detalle_salida')->onDelete('cascade');
            $table->foreign('usuario_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('devoluciones');
    }
};
