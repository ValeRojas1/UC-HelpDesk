<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    // ESTA ES LA PARTE CLAVE. SI FALTA 'attachment', NO SE GUARDA NADA.
    protected $fillable = [
        'title',
        'description',
        'status',
        'priority',
        'location',
        'user_id',
        'attachment', // <--- ¡ESTE CAMPO ES EL QUE FALTABA!
        'rating',
        'feedback_comment'
    ];

    // Relación: Un ticket pertenece a un usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}