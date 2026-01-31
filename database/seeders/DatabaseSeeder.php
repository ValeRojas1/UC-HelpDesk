<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. TÉCNICO (Quien atiende los tickets)
        User::factory()->create([
            'name' => 'Soporte TI Campus',
            'email' => 'soporte@continental.edu.pe', // <--- Aquí está el correo del mensaje
            'password' => bcrypt('12345678'),
            'role' => 'technician',
        ]);

        // 2. DOCENTE/EMPLEADO (Quien reporta los problemas)
        User::factory()->create([
            'name' => 'Docente Ingeniería',
            'email' => 'docente@continental.edu.pe', // <--- Aquí está el otro correo
            'password' => bcrypt('12345678'),
            'role' => 'employee',
        ]);
        
        // (Opcional) Crear tickets de prueba si quieres...
    }
}