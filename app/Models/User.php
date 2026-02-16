<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Ticket;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // <--- ¡AGREGA ESTA LÍNEA! Si no está, siempre será 'employee'
        'location', // Si usas ubicación en el perfil
        'avatar',   // Si usas fotos de perfil
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // Laravel se encarga de hashear la contraseña
            'name' => 'encrypted',  // <--- ESTA LÍNEA ES LA CLAVE. Encripta el nombre automáticamente.
        ];
    }
    
    // Relación: Un usuario tiene muchos Tickets
    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}
