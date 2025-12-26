@extends('layouts.app')

@section('title', 'Detalle del Proyecto')

@section('content')
<div class="w-full max-w-3xl mx-auto">
    <!-- Tarjeta principal -->
    <div class="form-container">
        <h2 class="text-2xl font-bold text-amber-600 mb-6 text-center">{{ $usuario->nombre }} {{ $usuario->apellido }}</h2>

        <div class="space-y-4 text-lg">
            <p>
                <strong class="text-gray-700 dark:text-gray-300">R.U.T:</strong>
                <span class="font-medium">{{ $usuario->rut_formateado ?? 'No asignado' }}</span>
            </p>

            <p>
                <strong class="text-gray-700 dark:text-gray-300">Correo:</strong>
                <span class="font-medium">{{ $usuario->email ?? 'No asignado' }}</span>
            </p>

            <p>
                <strong class="text-gray-700 dark:text-gray-300">Rol:</strong>
                <span class="font-medium">{{ $usuario->rol->descripcion ?? 'No asignado' }}</span>
            </p>

            <p>
                <strong class="text-gray-700 dark:text-gray-300">Fecha de Creación:</strong>
                <span>{{ $usuario->created_at ? date('d/m/Y', strtotime($usuario->created_at)) : 'Sin fecha' }}</span>
            </p>
        </div>

        <!-- Botón volver -->
        <div class="mt-8 text-center">
            <a href="/usuarios"
               class="primary-button">
                Volver a la lista
            </a>
        </div>
    </div>
</div>
@endsection
