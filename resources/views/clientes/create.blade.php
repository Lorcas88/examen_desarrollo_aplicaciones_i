@extends('layouts.app')

@section('title', 'Crear Cliente')

@section('content')
<div class="w-full max-w-3xl mx-auto">
    <div class="form-container">
        <h2 class="text-3xl font-bold text-amber-600 mb-6 text-center">Nuevo Cliente</h2>

        <form action="/clientes" method="POST" class="space-y-6" novalidate>
            @csrf

            <!-- RUT -->
            <x-input-field label="R.U.T Empresa" name="rut" required />

            <!-- Rubro -->
            <x-input-field label="Rubro" name="rubro" />

            <!-- Razón social -->
            <x-input-field label="Razón social" name="razon_social" required />

            <!-- Telefono -->
            <x-input-field label="Telefono" name="telefono" type="phone" required />

            <!-- Direccion -->
            <x-input-field label="Dirección" name="direccion" required />

            <!-- Nombre contacto -->
            <x-input-field label="Nombre contacto" name="nombre_contacto" />

            <!-- Email contacto -->
            <x-input-field type="email" label="Email contacto" name="email_contacto" />

            <div class="flex justify-center gap-4 pt-4">
                <button type="submit" class="primary-button">Guardar Cliente</button>
                <a href="/clientes" class="secondary-button">Cancelar</a>
            </div>

        </form>
    </div>
</div>
@endsection