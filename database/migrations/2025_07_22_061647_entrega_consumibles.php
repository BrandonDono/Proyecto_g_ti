<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entrega_consumibles', function(blueprint $table){
            $table->id('id_entrega_consumible');
            $table->unsignedBigInteger('id_consumible')->nullable();
            $table->foreign('id_consumible')->references('id_consumible')->on('consumibles')->onDelete('cascade');
            $table->unsignedBigInteger('id_usuario_equipo')->nullable();
            $table->foreign('id_usuario_equipo')->references('id_usuario_equipo')->on('usuario_equipo')->onDelete('cascade');
            $table->string('fecha_entrega');
            $table->string('cantidad_entregada');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('entrega_consumibles');
    }
};
