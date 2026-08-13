<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('naves', function (Blueprint $table) {
            $table->id();
            $table->string('senal_llamada')->unique();
            $table->string('nombre_nave')->nullable();
            $table->foreignId('tipo_nave_id')->nullable()->constrained('tipos_nave')->nullOnDelete();
            $table->foreignId('empresa_armadora_id')->nullable()->constrained('empresas')->nullOnDelete();
            $table->foreignId('empresa_operadora_id')->nullable()->constrained('empresas')->nullOnDelete();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('estado_registro')->default('en_proceso'); // 'en_proceso', 'completado', 'validado'
            $table->integer('current_step')->default(1); // Para recuperar la sesión donde se quedó
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('naves');
    }
};