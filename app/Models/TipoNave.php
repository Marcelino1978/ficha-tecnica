<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoNave extends Model
{
    use HasFactory;

    protected $table = 'tipos_nave';

    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    public function naves()
    {
        return $this->hasMany(Nave::class, 'tipo_nave_id');
    }
}