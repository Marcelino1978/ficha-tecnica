<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ficha_tecnicas', function (Blueprint $table) {
            $table->id();
            
            // Información Inicial
            $table->string('nombre_nave');
            $table->string('senal_llamada');
            $table->string('operador_logistico');
            $table->string('email');
            $table->string('telefono');
            
            // Información General
            $table->string('tipo_nave');
            $table->string('matricula');
            $table->integer('anio_construccion');
            $table->date('fecha_ultima_carena');
            $table->float('velocidad_servicio');
            $table->integer('dotacion_minima');
            
            // Dimensiones
            $table->float('arqueo_bruto');
            $table->float('arqueo_neto');
            $table->float('eslora');
            $table->float('manga');
            $table->float('puntal');
            $table->float('calado_minimo');
            $table->float('calado_maximo');
            $table->float('habitabilidad');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ficha_tecnicas');
    }
};