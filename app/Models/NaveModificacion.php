<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NaveModificacion extends Model
{
    use HasFactory;

    protected $table = 'nave_modificaciones';

    protected $fillable = [
        'nave_id',
        'user_id',
        'step_number',
        'campo',
        'valor_anterior',
        'valor_nuevo',
        'respaldo_path',
        'estado',
        'aprobado_por',
        'fecha_aprobacion',
    ];

    // Relación con la Nave
    public function nave()
    {
        return $this->belongsTo(Nave::class);
    }

    // Relación con el usuario que solicitó el cambio
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relación con el administrador que aprobó/rechazó
    public function administrador()
    {
        return $this->belongsTo(User::class, 'aprobado_por');
    }
}