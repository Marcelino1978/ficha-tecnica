<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Empresa;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Crear la Empresa Administradora por defecto
        $empresaAdmin = Empresa::firstOrCreate(
            ['rut' => '76.000.000-K'],
            [
                'nombre' => 'Administración General del Sistema',
                'tipo' => 'ambos',
            ]
        );

        // 2. Crear el Usuario Administrador principal
        User::firstOrCreate(
            ['email' => 'admin@sistema.com'],
            [
                'name' => 'Administrador General',
                'password' => Hash::make('password123'), // Contraseña inicial segura
                'empresa_id' => $empresaAdmin->id,
                'perfil' => 'admin',
            ]
        );
    }
}