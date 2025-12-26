<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Productos;
use App\Http\Requests\StoreProductosRequest;
use App\Http\Requests\UpdateProductosRequest;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $productos = Productos::all();
        
        return response()->json(['success' => true, 'data' => $productos], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductosRequest $request)
    {
        $data = $request->validated();

        // Laravel ya controla errores si es que no se
        // entregan todos los datos requeridos, pero se controla
        // excepción con fines académicos en el Handler
        /**
         * @see \App\Exceptions\Handler
        */
        
        // Calcular IVA (19%) - precio neto = precio_venta / 1.19
        $precioVenta = (float) $data['precio_venta'];
        $precioNeto = (int) round($precioVenta / 1.19);

        $stockActual = isset($data['stock_actual']) ? (int) $data['stock_actual'] : 0;

        $data['precio_neto'] = $precioNeto;
        $data['stock_bajo'] = $stockActual;
        $data['stock_alto'] = $stockActual;

        $producto = Productos::create($data);

        return response()->json(['success' => true, 'data' => $producto], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Productos $producto)
    {
        return response()->json(['success' => true, 'data' => $producto], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductosRequest $request, Productos $producto)
    {
        $data = $request->validated();

        if (isset($data['precio_venta'])) {
            // Calcular IVA (19%) - precio neto = precio_venta / 1.19
            $precioVenta = (float) $data['precio_venta'];
            $precioNeto = (int) round($precioVenta / 1.19);

            $data['precio_neto'] = $precioNeto;
        }

        if (isset($data['stock_actual'])) {
            $stockActual = isset($data['stock_actual']) ? (int) $data['stock_actual'] : 0;

            $data['stock_bajo'] = $stockActual;
            $data['stock_alto'] = $stockActual;
        }

        $producto->update($data);

        // $changes = $producto->getChanges();

        return response()->json([
                'success' => true,
                'message' => "Producto con id $producto->id actualizado correctamente",
                'data' => $producto,
                // 'updated_fields' => $changes,
            ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Productos $producto)
    {
        $producto->delete();

        return response()->noContent(); // 204 No Content, sin cuerpo
    }
}
