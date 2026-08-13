<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nave extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    protected $table = 'naves';

    protected $fillable = [
        'senal_llamada',
        'nombre_nave',
        'tipo_nave_id',
        'empresa_armadora_id',
        'empresa_operadora_id',
        'user_id',
        'estado_registro',
        'current_step',
    ];

    // Tipo de nave
    public function tipoNave()
    {
        return $this->belongsTo(TipoNave::class, 'tipo_nave_id');
    }

    // Empresa Armadora (Dueña)
    public function empresaArmadora()
    {
        return $this->belongsTo(Empresa::class, 'empresa_armadora_id');
    }

    // Empresa Operadora Logística actual
    public function empresaOperadora()
    {
        return $this->belongsTo(Empresa::class, 'empresa_operadora_id');
    }

    // Usuario que creó/registró la nave
    public function usuarioRegistro()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Pasos guardados del Wizard (Autosave)
    public function stepsData()
    {
        return $this->hasMany(NaveWizardStepData::class, 'nave_id');
    }

    // Consumos de combustible específicos por operador
    public function consumosOperador()
    {
        return $this->hasMany(NaveOperadorConsumo::class, 'nave_id');
    }

    // Solicitudes de cambio o corrección
    public function solicitudesCambio()
    {
        return $this->hasMany(NaveSolicitudCambio::class, 'nave_id');
    }

    // Relaciones con tablas hijas
    /*
    public function contactos()
    {
        return $this->hasMany(NaveContacto::class);
    }
    public function gruas()
    {
        return $this->hasMany(NaveGrua::class);
    }
    public function bodegas()
    {
        return $this->hasMany(NaveBodega::class);
    }
    public function estanques()
    {
        return $this->hasMany(NaveEstanque::class);
    }
    public function motores()
    {
        return $this->hasMany(NaveMotor::class);
    }
    public function generadores()
    {
        return $this->hasMany(NaveGenerador::class);
    }
    public function fotografias()
    {
        return $this->hasMany(NaveFotografia::class);
    }
    // Añade esta relación dentro de tu clase Nave:
    public function modificaciones()
    {
        return $this->hasMany(NaveModificacion::class);
    }
        */
}
