<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('naves', function (Blueprint $table) {
            if (!Schema::hasColumn('naves', 'estado_registro')) {
                $table->string('estado_registro')->default('en_proceso'); // Puede ser 'en_proceso' o 'completada'
            }
        });
    }

    public function down()
    {
        Schema::table('naves', function (Blueprint $table) {
            $table->dropColumn('estado_registro');
        });
    }
};
