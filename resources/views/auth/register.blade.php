@extends('layouts.app')

@section('title', 'Registro de Usuario')

@section('content')
<x-nav-menu />
<div 
    class="scale-100 p-6 bg-white dark:bg-gray-800/50 dark:bg-linear-to-bl from-gray-700/50 via-transparent dark:ring-1 dark:ring-inset dark:ring-white/5 rounded-lg shadow-2xl shadow-gray-500/20 dark:shadow-none flex motion-safe:hover:scale-[1.01] transition-all duration-250 focus:outline-2 focus:outline-pink-500 max-w-md mx-auto"
>
    <div class="w-full">
        <h1 class="mt-6 text-xl font-semibold text-gray-900 dark:text-white text-center">Registro Usuario</h1>
        <form action="/register" method="POST" class="space-y-6" novalidate>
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
                <button type="submit" class="primary-button w-36 text-center">Registrar</button>

                <a href="/" class="secondary-button w-36 text-center">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
