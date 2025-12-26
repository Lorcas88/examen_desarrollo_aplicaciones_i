@extends('layouts.app')

@section('title', 'Crear Usuario')

@section('content')
<div class="w-full max-w-3xl mx-auto">
    <div class="form-container">
        <h2 class="text-3xl font-bold text-amber-600 mb-6 text-center">Nuevo Usuario</h2>

        <form action="/usuarios" method="POST" class="space-y-6" novalidate>
            @csrf

            <!-- Rut -->
            <x-input-field label="R.U.T" name="rut" required />

            <!-- Nombre -->
            <x-input-field label="Nombre" name="nombre" required />

            <!-- Apellido -->
            <x-input-field label="Apellido" name="apellido" required />

            <!-- Correo -->
            <x-input-field type="email" label="Correo electrónico" name="email" autocomplete="new-email" required/>

            <!-- Rol -->
            <x-input-field 
                type="select" 
                label="Rol" 
                name="roles_id" 
                :options="[
                    1 => 'Admin',
                    2 => 'Usuario',
                ]"
                :value="$usuario->roles_id ?? null"
                required
            />

            <!-- Contraseña -->
            <x-input-field type="password" label="Contraseña" name="password" autocomplete="new-password" required/>

            <!-- Confirmar Contraseña -->
            <x-input-field type="password" label="Confirmar contraseña" name="password_confirmation" required/>

            <!-- Botones -->
            <div class="flex justify-center gap-4 pt-4">
                <button type="submit"
                    class="primary-button">
                    Guardar Usuario
                </button>

                <a href="/usuarios"
                   class="secondary-button">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
