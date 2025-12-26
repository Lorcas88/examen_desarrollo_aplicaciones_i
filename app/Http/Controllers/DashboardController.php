<?php

namespace App\Http\Controllers;

use App\Models\Clientes;
use App\Models\Productos;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request and show dashboard view with counts.
     */
    public function __invoke(Request $request)
    {
        $usuario = auth()->user();
        
        $productos = Productos::count();
        $clientes = Clientes::count();
        $usuarios = null;

        // Solo admin puede ver la cantidad de usuarios
        if ($usuario->rol->nombre === 'admin') {
            $usuarios = User::count();
        }

        return view('auth.dashboard', compact('usuarios', 'productos', 'clientes', 'usuario'));
    }
}
