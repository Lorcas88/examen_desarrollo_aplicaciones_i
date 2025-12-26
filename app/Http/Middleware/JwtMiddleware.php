<?php

namespace App\Http\Middleware;

use Closure;
use Exception;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class JwtMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Se usa null collescing para que, si el token está en el header, 
        // se use ese; si no, se busca en la sesión
        $jwt = $request->bearerToken() ?? Session::get('jwt_token');

        if (!$jwt) {
            return $request->expectsJson()
                ? response()->json(['error' => 'Token no proporcionado'], 401)
                : redirect()->route('login')->with('error', 'Por favor, inicia sesión para continuar.');
        }

        try {
            JWT::$leeway = 60;
            $decoded = JWT::decode(
                $jwt,
                new Key(env('JWT_SECRET'), 'HS256')
            );

            $request->attributes->set('user_id', $decoded->sub);
            // $request->attributes->set('user_role', $decoded->role);

            $user = \App\Models\User::find($decoded->sub);

            if (!$user) {
                return response()->json(['error' => 'Usuario no encontrado'], 401);
            }

            // 🔑 ESTA LÍNEA ES LA CLAVE
            \Illuminate\Support\Facades\Auth::setUser($user);
        } catch (Exception $e) {
            if (! $request->expectsJson()) Session::forget('jwt_token');
            
            return request()->expectsJson()
                ? response()->json(['error' => 'Token inválido o expirado'], 401)
                : redirect()->route('login')->with('error', 'Tu sesión ha expirado.');
        }

        return $next($request);
    }
}
