@extends('layouts.app')

@section('title', 'Editar Usuario')

@section('content')
<div class="w-full max-w-3xl mx-auto">
    <!-- Tarjeta principal -->
    <div class="form-container">
        <h2 class="text-3xl font-bold text-amber-600 mb-6 text-center">Editar Usuario</h2>

        <form action="/usuarios/{{ $usuario->id }}" method="POST" class="space-y-6" novalidate>
            @csrf
            @method('PUT')

            <!-- RUT -->
            <x-input-field label="R.U.T" name="rut" :value="$usuario->rut" />

            <!-- Nombre -->
            <x-input-field label="Nombre" name="nombre" :value="$usuario->nombre" />

            <!-- Apellido -->
            <x-input-field label="Apellido" name="apellido" :value="$usuario->apellido" />

            <!-- Correo -->
            <x-input-field type="email" label="Correo electrónico" name="email" :value="$usuario->email" autocomplete="email" />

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
            <x-input-field type="password" label="Contraseña" name="password" autocomplete="new-password" />

            <!-- Confirmar Contraseña -->
            <x-input-field type="password" label="Confirmar contraseña" name="password_confirmation" />

            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Deja ambos campos de contraseña en blanco para mantener la contraseña actual.</p>

            <div class="flex justify-center gap-4 pt-4">
                <button type="submit"
                    class="primary-button">
                    Actualizar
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
