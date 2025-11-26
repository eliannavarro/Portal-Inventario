<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('favorite_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('section_name'); // Nombre de la sección
            $table->string('section_url'); // URL de la sección
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('favorite_sections');
    }
};
