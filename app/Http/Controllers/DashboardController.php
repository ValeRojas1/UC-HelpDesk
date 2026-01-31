<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Lógica de Negocio:
        // Si es ADMIN o TÉCNICO, ve los totales de TODA la empresa.
        // Si es EMPLEADO, solo ve SUS estadísticas personales.

        if ($user->role === 'employee') {
            $totalTickets = $user->tickets()->count();
            $openTickets = $user->tickets()->where('status', 'open')->count();
            $inProgressTickets = $user->tickets()->where('status', 'in_progress')->count();
            $closedTickets = $user->tickets()->where('status', 'closed')->count();
        } else {
            // Admin o Técnico ven todo
            $totalTickets = Ticket::count();
            $openTickets = Ticket::where('status', 'open')->count();
            $inProgressTickets = Ticket::where('status', 'in_progress')->count();
            $closedTickets = Ticket::where('status', 'closed')->count();
        }

        return view('dashboard', compact('totalTickets', 'openTickets', 'inProgressTickets', 'closedTickets'));
    }
}