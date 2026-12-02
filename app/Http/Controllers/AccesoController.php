<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AccesoController extends Controller
{
    public function index(): View
    {
        return view('public.login');
    }

    public function create(): View
    {
        return view('public.register');
    }

    public function ingresar(Request $request): RedirectResponse
    {
        $request->merge(['email' => User::normalizarCorreo($request->input('email'))]);
        $datos = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:72'],
        ]);
        $intentos = 'login:'.hash('sha256', $datos['email'].'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($intentos, 5)) {
            $espera = RateLimiter::availableIn($intentos);
            throw ValidationException::withMessages(['email' => "Esperá {$espera} segundos antes de volver a intentar."]);
        }

        if (! Auth::attempt($datos + ['activo' => true])) {
            RateLimiter::hit($intentos);

            throw ValidationException::withMessages(['email' => 'El correo o la contraseña son incorrectos.']);
        }

        RateLimiter::clear($intentos);
        $request->session()->regenerate();

        return $request->user()->puedeAdministrar()
            ? redirect()->intended(route('admin.dashboard'))
            : to_route('home');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['email' => User::normalizarCorreo($request->input('email'))]);
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', Rule::unique(User::class)],
            'password' => ['required', 'string', 'max:72', 'confirmed', Password::min(8)],
        ]);

        try {
            $usuario = User::create([
                'name' => $datos['nombre'],
                'email' => $datos['email'],
                'password' => $datos['password'],
            ]);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['email' => 'Ya existe una cuenta con ese correo.']);
        }

        Auth::login($usuario);
        $request->session()->regenerate();

        return to_route('home')->with('success', 'Tu cuenta fue creada.');
    }

    public function salir(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('home');
    }
}
