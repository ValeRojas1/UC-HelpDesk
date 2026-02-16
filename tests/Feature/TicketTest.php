<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Ticket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail; // Importante para fingir correos
use Tests\TestCase;

class TicketTest extends TestCase
{
    use RefreshDatabase;

    // Se ejecuta antes de CADA prueba
    protected function setUp(): void
    {
        parent::setUp();
        // Fingimos el envío de correos en TODAS las pruebas para evitar demoras
        Mail::fake();
    }

    // --- CREATE ---

    public function test_authenticated_user_can_create_ticket(): void
    {
        // Creamos un usuario con rol 'employee' explícito
        $user = User::factory()->create(['role' => 'employee']);
        
        $response = $this->actingAs($user)->post(route('tickets.store'), [
            'title' => 'Proyector malogrado',
            'description' => 'El proyector no enciende en el aula.',
            'priority' => 'high',
            'location' => 'Pabellón C - Aula 204',
        ]);

        // Debe redirigir al index después de crear
        $response->assertRedirect(route('tickets.index')); 

        $this->assertDatabaseHas('tickets', [
            'title' => 'Proyector malogrado',
            'location' => 'Pabellón C - Aula 204',
            'priority' => 'high',
        ]);
    }

    public function test_ticket_creation_requires_fields(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->post(route('tickets.store'), []);
        
        $response->assertSessionHasErrors(['title', 'description', 'location']);
    }

    // --- READ ---

    public function test_user_can_view_tickets_list(): void
    {
        $user = User::factory()->create(['role' => 'employee']);
        // El ticket debe pertenecer al usuario para que lo vea en el index
        $ticket = Ticket::factory()->create(['user_id' => $user->id]); 

        $response = $this->actingAs($user)->get(route('tickets.index'));

        $response->assertStatus(200);
        $response->assertSee($ticket->title);
    }

    public function test_user_can_view_single_ticket(): void
    {
        $user = User::factory()->create(['role' => 'employee']);
        $ticket = Ticket::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get(route('tickets.show', $ticket));

        $response->assertStatus(200);
        $response->assertSee($ticket->title);
    }

    // --- UPDATE (Técnicos) ---

    public function test_technician_can_update_ticket_status(): void
    {
        // IMPORTANTE: El usuario debe ser 'technician' para poder editar
        $user = User::factory()->create(['role' => 'technician']); 
        $ticket = Ticket::factory()->create();

        $response = $this->actingAs($user)->patch(route('tickets.update', $ticket), [
            'status' => 'in_progress',
        ]);

        // Al actualizar, se recarga la página (back)
        $response->assertRedirect();
        
        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'status' => 'in_progress',
        ]);
    }

    // --- SEGURIDAD ---

    public function test_employee_cannot_edit_others_tickets(): void
    {
        $user1 = User::factory()->create(['role' => 'employee']);
        $user2 = User::factory()->create(['role' => 'employee']);
        $ticketOfUser2 = Ticket::factory()->create(['user_id' => $user2->id]);

        // Usuario 1 intenta ver la edición del ticket del Usuario 2
        $response = $this->actingAs($user1)->get(route('tickets.edit', $ticketOfUser2));

        $response->assertStatus(403); // Prohibido
    }

    // --- DELETE ---

    public function test_user_can_delete_their_own_ticket(): void
    {
        $user = User::factory()->create(['role' => 'employee']);
        $ticket = Ticket::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->delete(route('tickets.destroy', $ticket));

        $response->assertRedirect(route('tickets.index'));
        $this->assertDatabaseMissing('tickets', ['id' => $ticket->id]);
    }

    public function test_ticket_is_removed_from_database_on_deletion(): void
    {
        // Un admin o el dueño puede borrar
        $user = User::factory()->create(['role' => 'admin']);
        $ticket = Ticket::factory()->create();

        $this->actingAs($user)->delete(route('tickets.destroy', $ticket));

        $this->assertEquals(0, Ticket::count());
    }

    // --- CORREOS ---

    public function test_sends_email_notification_for_high_priority_tickets(): void
    {
        // Nota: Mail::fake() ya está en el setUp()

        $user = User::factory()->create();
        
        $this->actingAs($user)->post(route('tickets.store'), [
            'title' => 'Servidor Caído',
            'description' => 'No hay conexión.',
            'priority' => 'high', // Esto dispara el correo
            'location' => 'Data Center',
        ]);

        // Verificamos que se intentó enviar el correo
        Mail::assertSent(\App\Mail\UrgentTicketAlert::class);
    }

    // --- CALIFICACIÓN ---

    public function test_user_can_rate_a_closed_ticket(): void
    {
        $user = User::factory()->create(['role' => 'employee']);
        $ticket = Ticket::factory()->create([
            'user_id' => $user->id,
            'status' => 'closed', // Requisito: Cerrado
            'rating' => null,
        ]);

        $response = $this->actingAs($user)->post(route('tickets.rate', $ticket), [
            'rating' => 5,
            'feedback_comment' => 'Excelente servicio.',
        ]);

        $response->assertRedirect(route('tickets.show', $ticket));
        
        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'rating' => 5,
        ]);
    }

    public function test_user_cannot_rate_an_open_ticket(): void
    {
        $user = User::factory()->create();
        $ticket = Ticket::factory()->create([
            'user_id' => $user->id,
            'status' => 'open', // Requisito: Abierto (no calificable)
        ]);

        $response = $this->actingAs($user)->post(route('tickets.rate', $ticket), [
            'rating' => 1,
        ]);

        $response->assertStatus(403);
    }
}