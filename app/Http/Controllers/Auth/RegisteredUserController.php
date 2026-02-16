<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:'.User::class,
                // 1. VALIDACIÓN DEL DOMINIO CONTINENTAL
                'regex:/^[a-zA-Z0-9._%+-]+@continental\.edu\.pe$/i',
            ],
            'password' => [
                'required',
                'confirmed',
                // 2. VALIDACIÓN DE CONTRASEÑA SEGURA (ISO 25000)
                Rules\Password::min(8)
                    ->mixedCase()       // Mayúsculas y minúsculas
                    ->numbers()         // Números
                    ->symbols(),        // Símbolos
            ],
        ], [
            // Mensajes personalizados para que el usuario entienda por qué falla
            'email.regex' => 'El correo debe ser institucional (@continental.edu.pe).',
            'password' => 'La contraseña debe tener mín. 8 caracteres, una mayúscula, un número y un símbolo.',
        ]);

        // Creación del usuario (Aquí aplicamos la encriptación automática que configuraremos en el Modelo)
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
