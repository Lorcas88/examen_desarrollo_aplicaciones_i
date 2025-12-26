<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;

class UserController extends Controller
{
    /**
     * Create the controller instance.
     */
    public function __construct()
    {
        $this->authorizeResource(User::class, 'usuario');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $usuarios = User::all();
        
        return response()->json(['success' => true, 'data' => $usuarios], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();
        $usuario = User::create($data);

        // Laravel ya controla errores si es que no se
        // entregan todos los datos requeridos, pero se controla
        // excepción con fines académicos en el Handler
        /**
         * @see \App\Exceptions\Handler
        */

        return response()->json(['success' => true, 'data' => $usuario], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $usuario)
    {
        return response()->json(['success' => true, 'data' => $usuario], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $usuario)
    {
        $data = $request->validated();

        $usuario->update($data);

        // $changes = $usuario->getChanges();

        return response()->json([
                'success' => true,
                'message' => "Usuario con id $usuario->id actualizado correctamente",
                'data' => $usuario,
                // 'updated_fields' => $changes,
            ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $usuario)
    {
        $usuario->delete();

        return response()->noContent(); // 204 No Content, sin cuerpo
    }
}
