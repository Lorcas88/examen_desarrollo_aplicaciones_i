@extends('layouts.app')

@section('title', 'Editar Producto')

@section('content')
<div class="w-full max-w-3xl mx-auto">
    <div class="form-container">
        <h2 class="text-3xl font-bold text-amber-600 mb-6 text-center">Editar Producto</h2>

        <form action="/productos/{{ $producto->id }}" method="POST" class="space-y-6" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')

            <!-- SKU -->
            <x-input-field label="SKU" name="sku" :value="$producto->sku" required />

            <!-- Nombre -->
            <x-input-field label="Nombre" name="nombre" :value="$producto->nombre" required />

            <!-- Descripción corta -->
            <x-input-field label="Descripción corta" name="descripcion_corta" :value="$producto->descripcion_corta" />

            <!-- Descripción larga -->
            <x-input-field label="Descripción larga" name="descripcion_larga" type="textarea" :value="$producto->descripcion_larga" />

            <!-- Imagen -->
            <x-input-field type="file" label="Imagen" name="imagen_producto" />

            <!-- Precio neto (calculado por IVA 19%) -->
            @php
                $computedNetoEdit = old('precio_neto', old('precio_venta') ? round(old('precio_venta') / 1.19) : $producto->precio_neto);
            @endphp
            <x-input-field type="number" label="Precio neto" name="precio_neto" :value="$computedNetoEdit" step="1" readonly />
            <input type="hidden" id="precio_neto_hidden" name="precio_neto" value="{{ $computedNetoEdit }}">

            <!-- Precio venta -->
            <x-input-field type="number" label="Precio venta" name="precio_venta" id="precio_venta" :value="$producto->precio_venta" step="1" required />

            <script>
                (function() {
                    const venta = document.getElementById('precio_venta');
                    const neto = document.getElementById('precio_neto');
                    const netoHidden = document.getElementById('precio_neto_hidden');

                    function compute() {
                        const val = parseFloat(venta?.value || 0);
                        const net = (!isNaN(val) && val > 0) ? Math.round(val / 1.19) : 0;
                        if (neto) neto.value = net;
                        if (netoHidden) netoHidden.value = net;
                    }

                    if (venta) {
                        venta.addEventListener('input', compute);
                        compute();
                    }
                })();
            </script>

            <!-- Stock actual -->
            <x-input-field type="number" label="Stock actual" name="stock_actual" :value="$producto->stock_actual" required />

            <!-- Stock mínimo -->
            <x-input-field type="number" label="Stock mínimo" name="stock_minimo" :value="$producto->stock_minimo" required />

            <div class="flex justify-center gap-4 pt-4">
                <button type="submit" class="primary-button">Actualizar</button>
                <a href="/productos" class="secondary-button">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection