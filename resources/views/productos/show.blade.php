@extends('layouts.app')

@section('title', 'Detalle del Producto')

@section('content')
<div class="w-full max-w-3xl mx-auto">
    <div class="form-container">
        <h2 class="text-2xl font-bold text-amber-600 mb-6 text-center">{{ $producto->nombre }}</h2>

        <div class="grid grid-cols-2 gap-6 items-start text-lg">
            <!-- Left column: datos -->
            <div class="space-y-4">
                <p><strong class="text-gray-700 dark:text-gray-300">SKU:</strong> <span class="font-medium">{{ $producto->sku }}</span></p>
                <p><strong class="text-gray-700 dark:text-gray-300">Precio venta:</strong> <span class="font-medium">${{ number_format($producto->precio_venta, 0, ',', '.') }}</span></p>
                <p><strong class="text-gray-700 dark:text-gray-300">Precio neto:</strong> <span class="font-medium">${{ number_format($producto->precio_neto, 0, ',', '.') }}</span></p>

                <p><strong class="text-gray-700 dark:text-gray-300">Stock actual:</strong> <span class="font-medium">{{ $producto->stock_actual }}</span></p>
                <p><strong class="text-gray-700 dark:text-gray-300">Stock mínimo:</strong> <span class="font-medium">{{ $producto->stock_minimo ?? '—' }}</span></p>
                <p><strong class="text-gray-700 dark:text-gray-300">Stock bajo:</strong> <span class="font-medium">{{ $producto->stock_bajo ?? '—' }}</span></p>
                <p><strong class="text-gray-700 dark:text-gray-300">Stock alto:</strong> <span class="font-medium">{{ $producto->stock_alto ?? '—' }}</span></p>

                <p><strong class="text-gray-700 dark:text-gray-300">Descripción corta:</strong> <span class="font-medium">{{ $producto->descripcion_corta }}</span></p>
                <p><strong class="text-gray-700 dark:text-gray-300">Descripción larga:</strong> <span class="font-medium">{{ $producto->descripcion_larga }}</span></p>
            </div>

            <!-- Right column: imagen -->
            <div class="flex items-start justify-center">
                @if($producto->imagen_producto)
                    <img src="{{ asset('storage/' . $producto->imagen_producto) }}" alt="{{ $producto->nombre }}">
                @else
                    <div class="w-full h-64 flex items-center justify-center rounded-md border border-dashed border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-[#111] text-gray-500">
                        Sin imagen
                    </div>
                @endif
            </div>
        </div>

        <div class="mt-8 text-center">
            <a href="/productos" class="primary-button">Volver a la lista</a>
        </div>
    </div>
</div>
@endsection