<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase; // Esto borra la BD de prueba después de cada test para no dejar basura

    // PRUEBA 1: Verificar que se puede registrar con correo @continental.edu.pe
    public function test_users_can_register_with_continental_email(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'alumno@continental.edu.pe', // Correo VÁLIDO
            'password' => 'Password123!', // Contraseña FUERTE
            'password_confirmation' => 'Password123!',
        ]);

        $this->assertAuthenticated(); // Verifica que el usuario quedó logueado
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    // PRUEBA 2: Verificar que NO se puede registrar con Gmail (Validación de Dominio)
    public function test_users_cannot_register_with_gmail_domain(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'intruso@gmail.com', // Correo INVÁLIDO
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $this->assertGuest(); // Verifica que NO entró al sistema
        $response->assertSessionHasErrors('email'); // Verifica que el sistema dio error en el campo email
    }

    // PRUEBA 3: Verificar que NO se acepta contraseña débil (Validación de Seguridad)
    public function test_users_cannot_register_with_weak_password(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'alumno2@continental.edu.pe',
            'password' => 'password', // Contraseña DÉBIL (sin mayúsculas, ni números, ni símbolos)
            'password_confirmation' => 'password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('password');
    }

    // PRUEBA 4: Verificar que el nombre se guarda ENCRIPTADO en la BD
    public function test_user_name_is_stored_encrypted(): void
    {
        // 1. Creamos un usuario vía formulario
        $this->post('/register', [
            'name' => 'Valentino Secreto', // El nombre original
            'email' => 'seguridad@continental.edu.pe',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        // 2. Buscamos el usuario en la base de datos "cruda" (sin pasar por el Modelo User)
        // Usamos DB::table para ver lo que realmente está escrito en la tabla, sin desencriptar
        $rawUser = \Illuminate\Support\Facades\DB::table('users')->where('email', 'seguridad@continental.edu.pe')->first();

        // 3. Verificamos:
        // El nombre en la BD NO debe ser igual a "Valentino Secreto"
        $this->assertNotEquals('Valentino Secreto', $rawUser->name);
        
        // El nombre en la BD debe ser mucho más largo (porque está encriptado)
        $this->assertTrue(strlen($rawUser->name) > 50);
    }
}