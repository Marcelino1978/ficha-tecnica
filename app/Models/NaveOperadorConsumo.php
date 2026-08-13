<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NaveOperadorConsumo extends Model
{
    use HasFactory;

    protected $table = 'nave_operador_consumos';

    protected $fillable = [
        'nave_id',
        'empresa_operadora_id',
        'motores_combustion_data',
        'sensor_flujometro',
    ];

    protected $casts = [
        'motores_combustion_data' => 'array',
    ];

    public function nave()
    {
        return $this->belongsTo(Nave::class, 'nave_id');
    }

    public function empresaOperadora()
    {
        return $this->belongsTo(Empresa::class, 'empresa_operadora_id');
    }
}