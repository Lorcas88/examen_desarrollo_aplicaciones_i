<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClientesRequest;
use App\Http\Requests\UpdateClientesRequest;
use App\Models\Clientes;

class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clientes = Clientes::all();
        
        return response()->json(['success' => true, 'data' => $clientes], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreClientesRequest $request)
    {
        $data = $request->validated();
        $cliente = Clientes::create($data);

        // Laravel ya controla errores si es que no se
        // entregan todos los datos requeridos, pero se controla
        // excepción con fines académicos en el Handler
        /**
         * @see \App\Exceptions\Handler
        */

        return response()->json(['success' => true, 'data' => $cliente], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Clientes $cliente)
    {
        return response()->json(['success' => true, 'data' => $cliente], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateClientesRequest $request, Clientes $cliente)
    {
        $data = $request->validated();

        $cliente->update($data);

        // $changes = $cliente->getChanges();

        return response()->json([
                'success' => true,
                'message' => "Cliente con id $cliente->id actualizado correctamente",
                'data' => $cliente,
                // 'updated_fields' => $changes,
            ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Clientes $cliente)
    {
        $cliente->delete();

        return response()->noContent(); // 204 No Content, sin cuerpo
    }
}
