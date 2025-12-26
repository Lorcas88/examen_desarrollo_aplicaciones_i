@extends('layouts.app')

@section('title', 'Editar Cliente')

@section('content')
<div class="w-full max-w-3xl mx-auto">
    <div class="form-container">
        <h2 class="text-3xl font-bold text-amber-600 mb-6 text-center">Editar Cliente</h2>

        <form action="/clientes/{{ $cliente->id }}" method="POST" class="space-y-6" novalidate>
            @csrf
            @method('PUT')

            <!-- RUT -->
            <x-input-field label="R.U.T Empresa" name="rut" :value="$cliente->rut" required />

            <!-- Rubro -->
            <x-input-field label="Rubro" name="rubro" :value="$cliente->rubro" />

            <!-- Razón social -->
            <x-input-field label="Razón social" name="razon_social" :value="$cliente->razon_social" required />

            <!-- Telefono -->
            <x-input-field label="Telefono" name="telefono" :value="$cliente->telefono" required />

            <!-- Direccion -->
            <x-input-field label="Dirección" name="direccion" :value="$cliente->direccion" required />

            <!-- Nombre contacto -->
            <x-input-field label="Nombre contacto" name="nombre_contacto" :value="$cliente->nombre_contacto" />

            <!-- Email contacto -->
            <x-input-field type="email" label="Email contacto" name="email_contacto" :value="$cliente->email_contacto" />

            <div class="flex justify-center gap-4 pt-4">
                <button type="submit" class="primary-button">Actualizar</button>
                <a href="/clientes" class="secondary-button">Cancelar</a>
            </div>

        </form>
    </div>
</div>
@endsection