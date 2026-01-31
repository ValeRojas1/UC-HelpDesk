<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth; // Importamos Auth para evitar errores visuales

class TicketController extends Controller
{
    // Vista para el EMPLEADO (Mis Tickets)
    public function index()
    {
        // Recuperamos los tickets del usuario logueado
        // Si tu editor marca error en 'tickets()', ignóralo, es un falso positivo.
        $tickets = auth()->user()->tickets()->latest()->get();

        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        return view('tickets.create');
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'location' => 'required|string', // Validamos ubicación
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high',
            'attachment' => 'nullable|image|max:2048',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('tickets', 'public');
        }

        // Creamos el ticket asociado al usuario
        $request->user()->tickets()->create([
            'title' => $validated['title'],
            'location' => $validated['location'], // Guardamos ubicación
            'description' => $validated['description'],
            'priority' => $validated['priority'],
            'status' => 'open',
            'attachment' => $attachmentPath,
        ]);

        return redirect()->route('dashboard')->with('status', 'ticket-created');
    }

    // Vista exclusiva para TÉCNICOS (Bandeja Global con Filtros)
    public function indexAll(Request $request)
    {
        // VALIDACIÓN DE SEGURIDAD
        if (auth()->user()->role === 'employee') {
            abort(403, 'No tienes permiso para ver esta página.');
        }

        // 1. Consulta base: Traer tickets con su dueño
        $query = Ticket::with('user')->latest();

        // 2. FILTRO: Si hicieron clic en el Dashboard (?status=open)
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // 3. Ejecutar consulta
        $tickets = $query->get();

        return view('tickets.all', compact('tickets'));
    }

    // Mostrar formulario de edición (Atención de Ticket)
    public function edit(Ticket $ticket)
    {
        // AUTORIZACIÓN: Admin, Técnico o Dueño del ticket
        $user = auth()->user();
        
        if ($user->role === 'employee' && $user->id !== $ticket->user_id) {
            abort(403, 'No puedes editar tickets de otros.');
        }

        return view('tickets.edit', compact('ticket'));
    }

    // Guardar cambios (Actualizar estado)
    public function update(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'status' => 'required|in:open,in_progress,closed',
        ]);

        // Asignación automática al técnico que lo atiende
        if (is_null($ticket->assigned_to) && auth()->user()->role === 'technician') {
            $ticket->assigned_to = auth()->id();
        }

        $ticket->update([
            'status' => $validated['status'],
        ]);

        // Redirección inteligente según el rol
        $route = auth()->user()->role === 'technician' ? 'tickets.all' : 'tickets.index';

        return redirect()->route($route)->with('status', 'ticket-updated');
    }
}