<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NaveSolicitudCambio extends Model
{
    use HasFactory;

    protected $table = 'nave_solicitudes_cambio';

    protected $fillable = [
        'nave_id',
        'user_id',
        'tipo_solicitud',
        'data_propuesta',
        'documento_adjunto',
        'estado',
        'admin_id',
    ];

    protected $casts = [
        'data_propuesta' => 'array',
    ];

    public function nave()
    {
        return $this->belongsTo(Nave::class, 'nave_id');
    }

    public function usuarioSolicita()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function adminResuelve()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}