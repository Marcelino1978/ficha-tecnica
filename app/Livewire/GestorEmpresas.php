<?php

namespace App\Livewire;

use App\Models\Empresa;
use Livewire\Component;

class GestorEmpresas extends Component
{
    public $nombre, $rut;

    protected $rules = [
        'nombre' => 'required|string|max:255',
        'rut' => 'required|string|unique:empresas,rut',
    ];

    public function guardarEmpresa()
    {
        $this->validate();
        Empresa::create(['nombre' => $this->nombre, 'rut' => $this->rut]);
        $this->reset(['nombre', 'rut']);
        session()->flash('message', 'Empresa creada con éxito.');
    }

    public function render() { return view('livewire.gestor-empresas'); }
}