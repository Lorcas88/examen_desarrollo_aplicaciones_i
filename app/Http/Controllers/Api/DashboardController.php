<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Clientes;
use App\Models\Productos;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $user = auth()->user();

        $data = [
            'productos' => Productos::count(),
            'clientes' => Clientes::count(),
        ];

        // Solo admin puede ver la cantidad de usuarios
        if ($user->rol->nombre === 'admin') {
            $data['usuarios'] = User::count();
        }

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
}
