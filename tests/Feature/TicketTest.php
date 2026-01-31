<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test; // <--- IMPORTANTE: Importar esto
use Tests\TestCase;

class TicketTest extends TestCase
{
    use RefreshDatabase;

    #[Test] // <--- Nueva forma moderna de declarar tests
    public function un_docente_puede_crear_un_ticket_correctamente()
    {
        $user = User::factory()->create(['role' => 'employee']);
        $this->actingAs($user);

        $response = $this->post(route('tickets.store'), [
            'title' => 'Falla crítica en Laboratorio A',
            'location' => 'Pabellón G, Aula 202',
            'description' => 'No hay internet.',
            'priority' => 'high',
        ]);

        $response->assertRedirect(route('dashboard'));
        
        // Alerta visual
        $response->assertSessionHas('status', 'ticket-created');

        // Alerta de Base de Datos
        $this->assertDatabaseHas('tickets', [
            'title' => 'Falla crítica en Laboratorio A',
            'location' => 'Pabellón G, Aula 202',
        ]);
    }

    #[Test] // <--- Nueva forma moderna
    public function un_ticket_requiere_ubicacion_y_titulo()
    {
        $user = User::factory()->create(['role' => 'employee']);
        $this->actingAs($user);

        $response = $this->post(route('tickets.store'), [
            'title' => '',
            'location' => '',
        ]);

        // Verificaciones por separado para evitar fallos falsos
        $response->assertSessionHasErrors('title');
        $response->assertSessionHasErrors('location');
    }
}