<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Persistencia de los pasos del Wizard (Autosave)
        Schema::create('nave_wizard_steps_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nave_id')->constrained('naves')->onDelete('cascade');
            $table->integer('step_number'); // 1 al 13
            $table->json('data'); // Guarda los inputs y arreglos dinámicos del step
            $table->timestamps();
            
            $table->unique(['nave_id', 'step_number']);
        });

        // 2. Consumos de combustible específicos por operador (Step 9)
        Schema::create('nave_operador_consumos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nave_id')->constrained('naves')->onDelete('cascade');
            $table->foreignId('empresa_operadora_id')->constrained('empresas')->onDelete('cascade');
            $table->json('motores_combustion_data')->nullable();
            $table->string('sensor_flujometro')->default('No');
            $table->timestamps();
        });

        // 3. Solicitudes de cambio de armador o corrección de datos técnicos
        Schema::create('nave_solicitudes_cambio', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nave_id')->constrained('naves')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('tipo_solicitud'); // 'cambio_armador', 'correccion_datos'
            $table->json('data_propuesta');
            $table->string('documento_adjunto')->nullable();
            $table->string('estado')->default('pendiente'); // 'pendiente', 'aprobado', 'rechazado'
            $table->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nave_solicitudes_cambio');
        Schema::dropIfExists('nave_operador_consumos');
        Schema::dropIfExists('nave_wizard_steps_data');
    }
};