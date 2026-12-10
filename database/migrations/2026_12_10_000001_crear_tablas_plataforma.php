<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aprendices', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 120);
            $table->string('documento', 20)->unique();
            $table->string('ficha', 20)->nullable();
            $table->timestamp('ultimo_ingreso')->nullable();
            $table->timestamps();
        });

        Schema::create('entregas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aprendiz_id')->constrained('aprendices')->cascadeOnDelete();
            $table->string('ejercicio', 10)->index();
            $table->string('archivo');
            $table->string('nombre_original');
            $table->unsignedTinyInteger('aprobadas');
            $table->unsignedTinyInteger('total_pruebas');
            $table->unsignedTinyInteger('puntos');
            $table->json('detalle')->nullable();
            $table->timestamps();
        });

        Schema::create('quiz_intentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aprendiz_id')->constrained('aprendices')->cascadeOnDelete();
            $table->unsignedTinyInteger('dia');
            $table->json('respuestas');
            $table->unsignedTinyInteger('correctas');
            $table->unsignedTinyInteger('puntos');
            $table->timestamps();
            $table->unique(['aprendiz_id', 'dia']);
        });

        Schema::create('ajustes', function (Blueprint $table) {
            $table->string('clave')->primary();
            $table->text('valor')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ajustes');
        Schema::dropIfExists('quiz_intentos');
        Schema::dropIfExists('entregas');
        Schema::dropIfExists('aprendices');
    }
};
