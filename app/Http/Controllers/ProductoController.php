<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductosRequest;
use App\Http\Requests\UpdateProductosRequest;
use App\Models\Productos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $productos = Productos::all();
        
        $usuario = auth()->user();
        
        return view('productos.index', compact('productos', 'usuario'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('productos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductosRequest $request)
    {
        $data = $request->validated();

        // Manejar archivo de imagen si existe
        if ($request->hasFile('imagen_producto') && $request->file('imagen_producto')->isValid()) {
            $path = $request->file('imagen_producto')->store('productos', 'public'); 
            // 'productos' es la carpeta dentro de storage/app/public
            $data['imagen_producto'] = $path;
        }

        // Calcular IVA (19%) - precio neto = precio_venta / 1.19
        $precioVenta = (float) $data['precio_venta'];
        $precioNeto = (int) round($precioVenta / 1.19);

        $stockActual = isset($data['stock_actual']) ? (int) $data['stock_actual'] : 0;

        $data['precio_neto'] = $precioNeto;
        $data['stock_bajo'] = $stockActual;
        $data['stock_alto'] = $stockActual;

        Productos::create($data);

        return redirect('/productos')->with('success', 'Producto creado correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Productos $producto)
    {
        return view('productos.show', compact('producto'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Productos $producto)
    {
        return view('productos.edit', ['producto' => $producto]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductosRequest $request, Productos $producto)
    {
        $data = $request->validated();

        if ($request->hasFile('imagen_producto') && $request->file('imagen_producto')->isValid()) {
            // Eliminar imagen anterior
            if ($producto->imagen_producto && \Illuminate\Support\Facades\Storage::disk('public')->exists($producto->imagen_producto)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($producto->imagen_producto);
            }

            // Guardar nueva imagen
            $path = $request->file('imagen_producto')->store('productos', 'public');
            $data['imagen_producto'] = $path;
        }

        // Recalcular precio neto y stocks si hay cambios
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

        return redirect('/productos')->with('success', 'Producto actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Productos $producto)
    {
        $producto->delete();

        return redirect('/productos')->with('success', 'Producto eliminado correctamente');
    }
}
