<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProveedorPosat extends Model
{
    use HasFactory;

    protected $table = 'proveedores_posat';

    protected $fillable = [
        'nombre',
    ];
}