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
        Schema::create('objetivos_curso', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curso_id')->constrained('cursos')->onDelete('cascade');
            $table->foreignId('objetivo_id')->constrained('objetivos_aprendizaje')->onDelete('cascade');
            $table->char('nivel_contribucion', 1)->comment('I, F, V');
            $table->timestamps();

            // Evita que un curso tenga el mismo objetivo repetido
            $table->unique(['curso_id', 'objetivo_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('objetivos_curso');
    }
};
