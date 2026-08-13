<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    use HasFactory;

    protected $table = 'empresas';

    protected $fillable = [
        'nombre',
        'rut',
        'tipo', // 'armador', 'operador_logistico', 'ambos'
    ];

    // Relación: Una empresa tiene muchos usuarios
    public function usuarios()
    {
        return $this->hasMany(User::class);
    }

    // Relación: Naves donde esta empresa es armadora
    public function navesArmador()
    {
        return $this->hasMany(Nave::class, 'empresa_armadora_id');
    }

    // Relación: Naves donde esta empresa es operadora
    public function navesOperador()
    {
        return $this->hasMany(Nave::class, 'empresa_operadora_id');
    }
}