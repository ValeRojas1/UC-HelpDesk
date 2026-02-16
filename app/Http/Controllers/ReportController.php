<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index() 
    {
        if (Auth::user()->role !== 'technician') {
            abort(403, 'Acceso denegado: Se requieren permisos de auditoría.');
        }

        $totalTickets = Ticket::count();
        $cerrados = Ticket::where('status', 'closed')->count();
        $promedioSatisfaccion = Ticket::whereNotNull('rating')->avg('rating') ?? 0;

        // --- ESTA ES LA LÍNEA QUE FALTA ---
        // Contamos los tickets con 1 o 2 estrellas como "negativos" para auditoría
        $comentariosNegativos = Ticket::where('rating', '<=', 2)->count();

        $ratingsCount = Ticket::whereNotNull('rating')
            ->selectRaw('rating, count(*) as total')
            ->groupBy('rating')
            ->pluck('total', 'rating');

        $dataGrafico = [
            $ratingsCount->get(5, 0),
            $ratingsCount->get(4, 0),
            $ratingsCount->get(3, 0),
            $ratingsCount->get(2, 0),
            $ratingsCount->get(1, 0),
        ];

        $comentarios = Ticket::whereNotNull('feedback_comment')
                        ->with('user')
                        ->orderBy('created_at', 'desc')
                        ->take(5)
                        ->get();

        // --- ASEGÚRATE DE AGREGAR 'comentariosNegativos' AQUÍ ---
        return view('reports.index', compact(
            'totalTickets', 
            'cerrados', 
            'promedioSatisfaccion', 
            'comentarios', 
            'dataGrafico',
            'comentariosNegativos' // <--- IMPORTANTE
        ));
    }
}