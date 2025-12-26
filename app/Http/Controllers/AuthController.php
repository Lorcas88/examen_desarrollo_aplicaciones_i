<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request)
    {
        if (! Auth::attempt($request->validated(), $request->boolean('remember'))) {
            return redirect()->back()
                ->withErrors(['general' => 'Credenciales inválidas.'])
                ->onlyInput('email');
        }
        
        // Generar el token JWT y almacenarlo en la sesión
        $user = Auth::user();
        
        $payload = [
            'sub' => $user->id,
            'name' => $user->name,
            'role' => $user->roles,
            'iat' => time(),
            'exp' => time() + (15 * 60) // expira en
        ];

        $token = \Firebase\JWT\JWT::encode($payload, config('app.jwt_secret'), 'HS256');
        session(['jwt_token' => $token]);

        return redirect()->intended('/dashboard')->with('success', 'Sesión iniciada correctamente.');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create($data);

        return redirect()->route('login')->with('success', 'Registro exitoso. Por favor, inicia sesión.');
    }

    public function destroy(Request $request)
    {
        Session::forget('jwt_token');
        
        Auth::logout();

        return redirect()->route('login')->with('messsage', 'Has cerrado sesión.');
    }
}
