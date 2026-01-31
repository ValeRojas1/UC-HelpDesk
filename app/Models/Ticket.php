<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    // Estos son los campos que permitimos llenar desde un formulario
    protected $fillable = [
        'title',
        'location',    // <-- Lo agregamos hace poco
        'description',
        'priority',
        'status',
        'attachment',  // <-- ¡REVISA QUE ESTE ESTÉ AQUÍ!
        'user_id',
        'assigned_to',
    ];

    // Relación: Un ticket pertenece a un Usuario (Creador)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación: Un ticket pertenece a un Técnico (Asignado)
    public function technician()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
