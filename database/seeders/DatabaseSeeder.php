<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Llamamos a nuestro seeder para crear la empresa y el admin principal
        $this->call([
            AdminUserSeeder::class,
        ]);

        // (Opcional) Si quieres mantener el usuario de prueba de Laravel, 
        // asegúrate de asignarle una empresa o coméntalo si no lo necesitas.
        /*
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        */
    }
}