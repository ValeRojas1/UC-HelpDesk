<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Título del problema (ej: "No imprime la Epson")
            $table->text('description'); // Detalle completo
            $table->enum('status', ['open', 'in_progress', 'closed'])->default('open'); // Estado
            $table->enum('priority', ['low', 'medium', 'high'])->default('low'); // Prioridad

            // CLAVES FORÁNEAS (Relaciones)
            // 1. Quién creó el ticket (usuario empleado)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // 2. A quién se le asignó (usuario técnico) - Puede ser nulo al inicio
            $table->foreignId('assigned_to')->nullable()->constrained('users')->onDelete('set null');

            $table->timestamps(); // Crea 'created_at' y 'updated_at' automáticos
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
