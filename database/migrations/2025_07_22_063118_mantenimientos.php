<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mantenimientos', function(Blueprint $table){
            $table->id('id_mantenimiento');
            $table->string('descripcion', 250);
            $table->string('tipo_mantenimiento', 200);
            $table->string('fecha_realizacion');
            $table->unsignedBigInteger('id_usuario_equipo')->nullable();
            $table->foreign('id_usuario_equipo')->references('id_usuario_equipo')->on('usuario_equipo')->onDelete('cascade');
            $table->unsignedBigInteger('id_estado')->nullable();
            $table->foreign('id_estado')->references('id_estado')->on('estado')->onDelete('cascade');
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('mantenimientos');
    }
};
