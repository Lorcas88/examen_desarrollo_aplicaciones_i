@extends('layouts.app')

@section('title', 'Detalle del Cliente')

@section('content')
<div class="w-full max-w-3xl mx-auto">
    <div class="form-container">
        <h2 class="text-2xl font-bold text-amber-600 mb-6 text-center">{{ $cliente->razon_social }}</h2>

        <div class="space-y-4 text-lg">
            <p><strong class="text-gray-700 dark:text-gray-300">R.U.T:</strong> <span class="font-medium">{{ $cliente->rut }}</span></p>
            <p><strong class="text-gray-700 dark:text-gray-300">Rubro:</strong> <span class="font-medium">{{ $cliente->rubro }}</span></p>
            <p><strong class="text-gray-700 dark:text-gray-300">Razon Social:</strong> <span class="font-medium">{{ $cliente->razon_social }}</span></p>
            <p><strong class="text-gray-700 dark:text-gray-300">Telefono:</strong> <span class="font-medium">{{ $cliente->telefono }}</span></p>
            <p><strong class="text-gray-700 dark:text-gray-300">Direccion:</strong> <span class="font-medium">{{ $cliente->direccion }}</span></p>
            <p><strong class="text-gray-700 dark:text-gray-300">Contacto:</strong> <span class="font-medium">{{ $cliente->nombre_contacto }}</span></p>
            <p><strong class="text-gray-700 dark:text-gray-300">Email:</strong> <span class="font-medium">{{ $cliente->email_contacto }}</span></p>
            <p><strong class="text-gray-700 dark:text-gray-300">Fecha de Creación:</strong> <span>{{ $cliente->created_at ? date('d/m/Y', strtotime($cliente->created_at)) : 'Sin fecha' }}</span></p>
        </div>

        <div class="mt-8 text-center">
            <a href="/clientes" class="primary-button">Volver a la lista</a>
        </div>
    </div>
</div>
@endsection