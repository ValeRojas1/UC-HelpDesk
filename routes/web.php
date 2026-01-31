<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TicketController; 
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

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

    // Ruta para ver el detalle/edición del ticket (Usamos {ticket} para pasar el ID)
    Route::get('/tickets/{ticket}/edit', [TicketController::class, 'edit'])->name('tickets.edit');

    // Ruta para guardar los cambios (PATCH se usa para actualizaciones parciales)
    Route::patch('/tickets/{ticket}', [TicketController::class, 'update'])->name('tickets.update');
});

require __DIR__.'/auth.php';
