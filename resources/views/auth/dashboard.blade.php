@extends('layouts.app')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
    @if($usuario)
        <div class="sm:fixed sm:top-0 sm:left-0 p-6 text-left z-10">
            <div>Bienvenido, {{ $usuario->nombre }}</div>
        </div>
    @endif

    <x-nav-menu />

    <div class="mt-6 text-sm text-gray-500 dark:text-gray-400">
        Elige una opción para navegar entre módulos del sistema.
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 my-8">
        <div class="p-6 bg-white dark:bg-gray-800/50 rounded-lg shadow text-center">
            <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-300">Usuarios</h3>
            <div class="mt-4 text-3xl font-bold text-gray-900 dark:text-white">{{ $usuarios ?? 'No disponible' }}</div>
            @if($usuarios !== null)
                <a href="/usuarios" class="mt-4 inline-block secondary-button">Ir a Usuarios</a>
            @endif
        </div>

        <div class="p-6 bg-white dark:bg-gray-800/50 rounded-lg shadow text-center">
            <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-300">Productos</h3>
            <div class="mt-4 text-3xl font-bold text-gray-900 dark:text-white">{{ $productos }}</div>
            <a href="/productos" class="mt-4 inline-block primary-button">Ir a Productos</a>
        </div>

        <div class="p-6 bg-white dark:bg-gray-800/50 rounded-lg shadow text-center">
            <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-300">Clientes</h3>
            <div class="mt-4 text-3xl font-bold text-gray-900 dark:text-white">{{ $clientes }}</div>
            <a href="/clientes" class="mt-4 inline-block primary-button">Ir a Clientes</a>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-6 rounded-md bg-gray-100 dark:bg-gray-900/30 border border-gray-300 dark:border-gray-700 p-4 text-gray-800 dark:text-gray-200">
            {{ session('success') }}
        </div>
    @endif


@endsection

<script>
    // Small helpers (si quieres añadir confirmaciones u otras acciones, las podemos extender aquí)
</script>

