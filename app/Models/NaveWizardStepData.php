<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NaveWizardStepData extends Model
{
    use HasFactory;

    protected $table = 'nave_wizard_steps_data';

    protected $fillable = [
        'nave_id',
        'step_number',
        'data',
    ];

    protected $casts = [
        'data' => 'array', // Convierte automáticamente el JSON a un arreglo de PHP y viceversa
    ];

    public function nave()
    {
        return $this->belongsTo(Nave::class, 'nave_id');
    }
}