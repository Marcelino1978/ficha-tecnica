<?php

namespace App\Livewire;

use App\Models\User;
use App\Models\Empresa;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Livewire\Component;

class GestorUsuarios extends Component
{
    public $name, $email, $password, $empresa_id, $perfil = 'usuario', $autoPassword = 'si';

    public function guardarUsuario()
    {
        $this->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'empresa_id' => 'required',
            'password' => $this->autoPassword == 'no' ? 'required|min:8' : '',
        ]);

        $pass = ($this->autoPassword == 'si') ? Str::random(10) : $this->password;

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($pass),
            'empresa_id' => $this->empresa_id,
            'perfil' => $this->perfil,
            'created_by' => auth()->id(),
        ]);

        // Aquí podrías disparar el evento de envío de email con la variable $pass
        $this->reset(['name', 'email', 'password', 'empresa_id']);
        session()->flash('message', 'Usuario creado. Contraseña: ' . $pass);
    }

    public function render() 
    { 
        return view('livewire.gestor-usuarios', ['empresas' => Empresa::all()]); 
    }
}