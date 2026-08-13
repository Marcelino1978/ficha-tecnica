<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nave_modificaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nave_id')->constrained('naves')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Quién solicita/realiza el cambio
            
            $table->unsignedTinyInteger('step_number'); // Paso de la ficha (1 al 13)
            $table->string('campo'); // Nombre técnico del campo modificado
            $table->text('valor_anterior')->nullable();
            $table->text('valor_nuevo')->nullable();
            
            $table->string('respaldo_path')->nullable(); // Ruta del archivo de respaldo (para datos fijos/estructurales)
            
            // Estados: 'pendiente' (usuario normal), 'aprobada' (admin o aprobada por admin), 'rechazada'
            $table->string('estado')->default('pendiente'); 
            
            $table->foreignId('aprobado_por')->nullable()->constrained('users')->onDelete('set null'); // Administrador que gestionó la solicitud
            $table->timestamp('fecha_aprobacion')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nave_modificaciones');
    }
};