<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketFlowTest extends TestCase
{
    // Esta línea es VITAL: Borra la BD de pruebas después de cada test para empezar limpio.
    use RefreshDatabase;

    public function test_un_empleado_puede_crear_un_ticket()
    {
        // 1. PREPARACIÓN (Arrange)
        // Creamos un usuario falso con rol de empleado
        $user = User::factory()->create([
            'role' => 'employee',
        ]);

        // 2. ACCIÓN (Act)
        // El robot actúa como este usuario logueado
        $response = $this->actingAs($user)
            ->post('/tickets', [ // Envía una petición POST a la ruta de guardar
                'title' => 'Mi impresora explotó',
                'location' => 'Laboratorio de Cómputo', // <--- ¡AQUÍ ES DONDE DEBE IR!
                'description' => 'Salió humo negro y chispas.',
                'priority' => 'high',
            ]);

        // 3. VERIFICACIÓN (Assert)
        // Verificamos que no hubo errores (nos redirige al dashboard)
        $response->assertRedirect(route('dashboard'));
        
        // Verificamos que en la base de datos REALMENTE existe ese ticket
        $this->assertDatabaseHas('tickets', [
            'title' => 'Mi impresora explotó',
            'location' => 'Laboratorio de Cómputo', // Verificamos que se guardó también
            'user_id' => $user->id,
            'status' => 'open', 
        ]);
    }

    public function test_un_usuario_no_logueado_no_puede_ver_tickets()
    {
        // Intentamos entrar a la lista sin hacer login
        $response = $this->get('/tickets');

        // El sistema debe rechazarnos y mandarnos al login (Status 302)
        $response->assertRedirect('/login');
    }
}