<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Verificar si la columna empresa existe, si no existe crearla
        if (!Schema::hasColumn('users', 'empresa')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('empresa')->nullable();
            });
        }
        
        // Verificar si la columna departamento_id existe, si no existe crearla
        if (!Schema::hasColumn('users', 'departamento_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->foreignId('departamento_id')->constrained();
            });
        }
    }

    public function down(): void
    {
        // No revertir para evitar problemas
    }
};