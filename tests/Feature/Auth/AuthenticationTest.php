<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    // PRUEBA 1: Verificar que un usuario registrado puede entrar correctamente
    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        // 1. Creamos un usuario "falso" en la memoria de la prueba
        $user = User::factory()->create([
            'email' => 'profesor@continental.edu.pe',
            'password' => 'Password123!', // Laravel factory usa 'password' por defecto, pero forzamos esta para probar
        ]);

        // 2. Intentamos loguearnos con sus datos
        $response = $this->post('/login', [
            'email' => 'profesor@continental.edu.pe',
            'password' => 'Password123!', // Usamos la misma contraseña
        ]);

        // 3. Verificamos que el sistema nos dejó entrar y nos mandó al Dashboard
        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    // PRUEBA 2: Verificar que el sistema BLOQUEA si la contraseña está mal
    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create([
            'email' => 'alumno@continental.edu.pe',
        ]);

        $this->post('/login', [
            'email' => 'alumno@continental.edu.pe',
            'password' => 'wrong-password', // Contraseña incorrecta
        ]);

        // Verificamos que seguimos siendo "invitados" (Guest) y no entramos
        $this->assertGuest();
    }

    // PRUEBA 3: Verificar que el sistema BLOQUEA si el correo no existe
    public function test_users_can_not_authenticate_with_non_existent_email(): void
    {
        $this->post('/login', [
            'email' => 'fantasma@continental.edu.pe', // Este usuario no se creó nunca
            'password' => 'Password123!',
        ]);

        $this->assertGuest();
    }
}