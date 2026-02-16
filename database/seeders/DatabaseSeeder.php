<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Creamos al Personal de Soporte (Técnico)
        \App\Models\User::factory()->create([
            'name' => 'Soporte Técnico UC',
            'email' => 'soporte@continental.edu.pe',
            'password' => bcrypt('Soporte123!'),
            'role' => 'technician', // <--- Importante
        ]);

        // 2. Creamos al Docente/Empleado (Creador de Tickets)
        \App\Models\User::factory()->create([
            'name' => 'Docente Prueba',
            'email' => 'docente@continental.edu.pe',
            'password' => bcrypt('Docente123!'),
            'role' => 'employee',
        ]);
        
        // 3. Opcional: Crear 5 tickets aleatorios para tener qué ver
        // \App\Models\Ticket::factory(5)->create();
    }
}