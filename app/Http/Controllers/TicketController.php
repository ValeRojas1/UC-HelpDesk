<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;
use App\Mail\UrgentTicketAlert;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http; // <--- IMPRESCINDIBLE PARA LA IA

class TicketController extends Controller
{
    // Vista para el EMPLEADO (Mis Tickets)
    public function index()
    {
        $tickets = auth()->user()->tickets()->latest()->get();
        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        return view('tickets.create');
    }
    
    public function store(Request $request)
    {
        // 1. Validamos también el archivo adjunto (imagen o pdf)
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'location' => 'required|string',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120', // Máx 5MB
        ]);

        // 2. Procesamos la subida del archivo (Si existe)
        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            // Guardamos en la carpeta 'public/attachments'
            $attachmentPath = $request->file('attachment')->store('attachments', 'public');
        }

        // 3. Creamos el ticket INCLUYENDO la ruta del archivo
        $ticket = $request->user()->tickets()->create([
            'title' => $validated['title'],
            'location' => $validated['location'],
            'description' => $validated['description'],
            'priority' => $validated['priority'],
            'status' => 'open',
            'attachment' => $attachmentPath, // <--- ESTO FALTABA
        ]);

        // 4. Enviar correo si es alta prioridad
        if ($ticket->priority === 'high') {
            try {
                \Illuminate\Support\Facades\Mail::to('soporte_ti@continental.edu.pe')->send(new \App\Mail\UrgentTicketAlert($ticket));
            } catch (\Exception $e) {
                // Si falla el correo, no detenemos el proceso, solo lo registramos
            }
        }

        return redirect()->route('tickets.index')->with('status', 'ticket-created');
    }

    // Vista exclusiva para TÉCNICOS
    public function indexAll(Request $request)
    {
        if (auth()->user()->role === 'employee') {
            abort(403, 'No tienes permiso para ver esta página.');
        }

        $query = Ticket::with('user')->latest();

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $tickets = $query->get();

        return view('tickets.all', compact('tickets'));
    }

    // Mostrar formulario de edición
    public function edit(Ticket $ticket)
    {
        $user = auth()->user();
        if ($user->role === 'employee' && $user->id !== $ticket->user_id) {
            abort(403, 'No puedes editar tickets de otros.');
        }
        return view('tickets.edit', compact('ticket'));
    }

    // Guardar cambios (Actualizar estado)
    public function update(Request $request, Ticket $ticket)
    {
        $ticket->update([
            'status' => $request->status,
        ]);

        if ($request->status === 'closed') {
            return redirect()->route('tickets.show', $ticket)->with('status', 'resolved');
        }

        return back();
    }

    // Ver detalle del ticket
    public function show(Ticket $ticket)
    {
        $user = auth()->user();
        if ($user->role === 'employee' && $user->id !== $ticket->user_id) {
            abort(403, 'No tienes permiso para ver este ticket.');
        }
        return view('tickets.show', compact('ticket'));
    }

    // Eliminar ticket
    public function destroy(Ticket $ticket)
    {
        $user = auth()->user();
        if ($user->role === 'employee' && $user->id !== $ticket->user_id) {
            abort(403, 'No tienes autorización para eliminar este ticket.');
        }
        $ticket->delete();
        return redirect()->route('tickets.index')->with('status', 'ticket-deleted');
    }

    // Calificar ticket
    public function rate(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'feedback_comment' => 'nullable|string|max:1000',
        ]);

        if (auth()->id() !== $ticket->user_id || $ticket->status !== 'closed' || !is_null($ticket->rating)) {
            abort(403, 'Acción no permitida.');
        }

        $ticket->update([
            'rating' => $validated['rating'],
            'feedback_comment' => $validated['feedback_comment'],
        ]);

        return redirect()->route('tickets.show', $ticket)->with('status', 'rating-saved');
    }

    /**
     * Analiza el ticket con IA (AUTOMATIZADO)
     */
    public function analyzePriority(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
        ]);

        $text = "Título: " . $request->title . "\nDescripción: " . $request->description;

        // API KEY (Mantenemos la que ya funcionó)
        $apiKey = 'AIzaSyCkEs8AisZK7WTFyQRtNFvMryB1Q8cilSI'; 

        $prompt = "Eres un experto en soporte técnico ITIL.
        Analiza la gravedad de este incidente y clasifícalo.
        
        Criterios de clasificación:
        - 'high': Emergencia crítica (Fuego, robo, servidor central caído, paraliza toda la operación).
        - 'medium': Problema funcional (PC lenta, una impresora no funciona, error de software, afecta el trabajo).
        - 'low': Solicitud menor (Dudas, pedir un mouse, cambio de contraseña, tema estético).
        
        Incidente:
        $text
        
        Instrucción obligatoria: Responde ÚNICAMENTE con una de estas tres palabras: low, medium, high.";

        try {
            // Usamos el modelo que detectamos como válido en tu lista
            $model = 'gemini-2.5-flash';
            
            $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

            $response = Http::withoutVerifying() // Necesario para XAMPP
                ->withHeaders(['Content-Type' => 'application/json'])
                ->post($url, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ]
            ]);

            $json = $response->json();

            if (isset($json['error'])) {
                return response()->json(['error' => 'Google Error: ' . $json['error']['message']], 500);
            }
            
            if (isset($json['candidates'][0]['content']['parts'][0]['text'])) {
                $priority = trim($json['candidates'][0]['content']['parts'][0]['text']);
                $priority = strtolower(str_replace(['.', "\n", ' ', '*', '`', '"', "'"], '', $priority)); 
                
                if (str_contains($priority, 'alt') || str_contains($priority, 'high')) $priority = 'high';
                else if (str_contains($priority, 'med')) $priority = 'medium';
                else if (str_contains($priority, 'baj') || str_contains($priority, 'low')) $priority = 'low';
                else $priority = 'medium';

                return response()->json(['priority' => $priority]);
            }

            return response()->json(['error' => 'La IA no respondió correctamente', 'details' => $json], 500);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Error de conexión: ' . $e->getMessage()], 500);
        }
    }
}