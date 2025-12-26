<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Firebase\JWT\JWT;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

// No se agrega metodo logout, ya que una apistateless
// no puede invalidar un token JWT desde el servidor,
// a menos que se implemente un sistema de blacklist
class AuthController extends Controller
{
    public function login(LoginRequest $request)
    {
        // Se usa esta forma de autenticación manual, para evitar
        // combinar metodos que usan creacion de sesiones (laravel)
        // con metodos que usan tokens JWT (stateless)
        $user = User::where('email', $request->email)->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['error' => 'Credenciales inválidas'], 401);
        }

        // expira en 1 hora, pero solo por temas academicos, ya que 
        // si no hay un sistema de renovacion, ni de blacklist, no
        // hay forma de invalidar el token antes de que expire, por
        // lo que debería ser un tiempo corto.
        $payload = [
            'sub'  => $user->id,
            // 'name' => $user->name,
            // 'role' => $user->roles,
            'iat'  => time(),
            'exp'  => time() + (60 * 60)
        ];

        $jwt = JWT::encode($payload, config('app.jwt_secret'), 'HS256');

        return response()->json([
            'success' => true, 
            'message' => 'Sesión iniciada correctamente.', 
            'token' => $jwt,
            'type' => 'Bearer',
        ], 200);
    }

    public function me(Request $request)
    {
        $userId = $request->attributes->get('user_id');
        $user = User::find($userId);

        if (!$user) {
            return response()->json(['error' => 'Usuario no encontrado'], 404);
        }

        return response()->json([
            'id'       => $user->id,
            'nombre'   => $user->nombre,
            'apellido' => $user->apellido,
            'email'    => $user->email,
            'role'     => $user->rol->nombre,
        ]);
    }

    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'rut'      => $request->rut,
            'nombre'   => $request->nombre,
            'apellido' => $request->apellido,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return response()->json(['success' => true, 'user' => $user], 201);
    }
}