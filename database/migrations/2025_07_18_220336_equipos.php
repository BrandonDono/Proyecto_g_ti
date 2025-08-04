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
        schema::create('equipos', function (blueprint $table){
            $table->id('id_equipo');
            $table->string('ip', 200);
            $table->string('marca', 200);
            $table->string('numero_serie')->unique();
            $table->string('procesador', 200);
            $table->string('memoria', 200);
            $table->string('disco_duro_tipo', 200);
            $table->string('tamaño_disco', 200);
            $table->string('sistema_operativo', 200);
            $table->unsignedBigInteger('id_categoria')->nullable();
            $table->foreign('id_categoria')->references('id_categoria')->on('categoria')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        schema::dropifexists('equipos');
    }
};
