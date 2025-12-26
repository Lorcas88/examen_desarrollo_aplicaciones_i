@extends('layouts.app')

@section('title', 'Crear Producto')

@section('content')
<div class="w-full max-w-3xl mx-auto">
    <div class="form-container">
        <h2 class="text-3xl font-bold text-amber-600 mb-6 text-center">Nuevo Producto</h2>

        <form action="/productos" method="POST" class="space-y-6" enctype="multipart/form-data" novalidate>
            @csrf

            <!-- SKU -->
            <x-input-field label="SKU" name="sku" required />

            <!-- Nombre -->
            <x-input-field label="Nombre" name="nombre" required />

            <!-- Descripción corta -->
            <x-input-field label="Descripción corta" name="descripcion_corta" />

            <!-- Descripción larga -->
            <x-input-field label="Descripción larga" name="descripcion_larga" type="textarea" />

            <!-- Imagen -->
            <x-input-field label="Imagen" name="imagen_producto" type="file" accept="image/*" />

            <!-- Precio neto (calculado por IVA 19%) -->
            @php
                $computedNeto = old('precio_neto') ?? (old('precio_venta') ? round(old('precio_venta') / 1.19) : '');
            @endphp
            <x-input-field type="number" label="Precio neto" name="precio_neto" :value="$computedNeto" step="1" readonly />
            <input type="hidden" id="precio_neto_hidden" name="precio_neto" value="{{ $computedNeto }}">

            <!-- Precio venta -->
            <x-input-field type="number" label="Precio venta" name="precio_venta" id="precio_venta" step="1" required />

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
            <x-input-field type="number" label="Stock actual" name="stock_actual" required />

            <!-- Stock mínimo -->
            <x-input-field type="number" label="Stock mínimo" name="stock_minimo" required />

            <!-- Botones -->
            <div class="flex justify-center gap-4 pt-4">
                <button type="submit" class="primary-button">Guardar Producto</button>
                <a href="/productos" class="secondary-button">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection