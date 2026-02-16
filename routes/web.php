<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TicketController;
use App\Models\Ticket; // <--- ¡AGREGA ESTA LÍNEA ARRIBA!
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return view('welcome');
});

// RUTA INTELIGENTE DEL DASHBOARD
// RUTA DEL DASHBOARD (CON DATOS REALES)
Route::get('/dashboard', function () {
    
    // 1. Calculamos las estadísticas según el rol
    if (auth()->user()->role === 'technician') {
        // El TÉCNICO ve el conteo GLOBAL de todo el sistema
        $totalTickets = Ticket::count();
        $openTickets = Ticket::where('status', 'open')->count();
        $inProgressTickets = Ticket::where('status', 'in_progress')->count();
        $closedTickets = Ticket::where('status', 'closed')->count();
    } else {
        // El USUARIO NORMAL ve solo SUS propios tickets
        $totalTickets = auth()->user()->tickets()->count();
        $openTickets = auth()->user()->tickets()->where('status', 'open')->count();
        $inProgressTickets = auth()->user()->tickets()->where('status', 'in_progress')->count();
        $closedTickets = auth()->user()->tickets()->where('status', 'closed')->count();
    }

    // 2. Enviamos esos números a la vista
    return view('dashboard', compact('totalTickets', 'openTickets', 'inProgressTickets', 'closedTickets'));

})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
});


// Grupo de rutas protegidas (Solo usuarios logueados pueden entrar aquí)
Route::middleware(['auth'])->group(function () {
    // Ruta para VER el formulario (GET)
    Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');

    // Ruta para GUARDAR el ticket (POST)
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');

    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    
    Route::get('/technician/tickets', [TicketController::class, 'indexAll'])->name('tickets.all');

    // Ruta para ver el detalle del ticket (¡ESTA ES LA QUE FALTABA!)
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');

    // Ruta para ver el formulario de edición
    Route::get('/tickets/{ticket}/edit', [TicketController::class, 'edit'])->name('tickets.edit');

    // Ruta para guardar los cambios
    Route::patch('/tickets/{ticket}', [TicketController::class, 'update'])->name('tickets.update');
    // Ruta para ELIMINAR un ticket (¡Añade esta!)
    Route::delete('/tickets/{ticket}', [TicketController::class, 'destroy'])->name('tickets.destroy');
    // Ruta para procesar la calificación del ticket
    Route::post('/tickets/{ticket}/rate', [TicketController::class, 'rate'])->name('tickets.rate');

    Route::get('/reportes', [ReportController::class, 'index'])->middleware('auth')->name('reports.index');
    
    // Ruta AJAX para la IA
    Route::post('/tickets/analyze-priority', [TicketController::class, 'analyzePriority'])->name('tickets.analyze');
});

require __DIR__.'/auth.php';
