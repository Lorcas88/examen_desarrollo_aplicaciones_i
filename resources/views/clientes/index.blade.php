@extends('layouts.app')

@section('title', 'Lista de Clientes')
@section('header', 'Lista de Clientes')

@section('content')
    @if($usuario)
        <div class="sm:fixed sm:top-0 sm:left-0 p-6 text-left z-10">
            <div>Bienvenido, {{ $usuario->nombre }}</div>
        </div>
    @endif

    <x-nav-menu />

    <div class="flex justify-between w-full items-center my-6">
        <a class="primary-button" href="/clientes/create">Nuevo Cliente</a>
    </div>

    @if (session('success'))
        <div class="mb-6 rounded-md bg-gray-100 dark:bg-gray-900/30 border border-gray-300 dark:border-gray-700 p-4 text-gray-800 dark:text-gray-200">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-hidden rounded-2xl border border-amber-600 shadow-md w-full transition-all hover:shadow-amber-400/20">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-amber-600 text-white text-left *:py-4 *:px-4 *:text-lg *:font-semibold">
                    <th>R.U.T</th>
                    <th>Razón social</th>
                    <th>Contacto</th>
                    <th>Email</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse ($clientes as $cliente)
                    <tr class="hover:bg-amber-50 dark:hover:bg-teal-700 transition-colors">
                        <td class="py-3 px-4 font-medium">{{ $cliente->rut }}</td>
                        <td class="py-3 px-4">{{ $cliente->razon_social }}</td>
                        <td class="py-3 px-4">{{ $cliente->nombre_contacto }}</td>
                        <td class="py-3 px-4">{{ $cliente->email_contacto }}</td>
                        <td class="py-3 px-4 flex items-center gap-3 relative">
                            <a href="/clientes/{{ $cliente->id }}" class="relative">
                                <x-heroicon-o-document class="peer/view size-5 cursor-pointer text-gray-700 dark:text-gray-300 hover:text-amber-600 transition-colors" />
                                <span class="absolute invisible peer-hover/view:visible bg-amber-600 text-white text-xs py-1 px-2 rounded top-6 -left-4 shadow-md z-2 text-center">Ver detalle</span>
                            </a>

                            <a href="/clientes/{{ $cliente->id }}/edit" class="relative">
                                <x-heroicon-o-pencil-square class="peer/edit size-5 cursor-pointer text-gray-700 dark:text-gray-300 hover:text-amber-600 transition-colors" />
                                <span class="absolute invisible peer-hover/edit:visible bg-amber-600 text-white text-xs py-1 px-2 rounded top-6 -left-3 shadow-md z-2 text-center">Editar</span>
                            </a>

                            <dialog id="modal-{{ $cliente->id }}" class="rounded-xl shadow-2xl p-6 backdrop:bg-white backdrop:opacity-50 fixed inset-0 m-auto max-w-md w-[90%] bg-white dark:bg-gray-900">
                                <h2 class="text-gray-600 dark:text-gray-300 text-lg font-semibold mb-3">¿Eliminar cliente?</h2>
                                <p class="text-gray-600 dark:text-gray-300 mb-6">Esta acción no se puede deshacer. ¿Estás seguro de eliminar <b>{{ $cliente->razon_social }}</b>?</p>

                                <form method="POST" action="/clientes/{{ $cliente->id }}" class="flex justify-end gap-3">
                                    @csrf
                                    @method('DELETE')

                                    <button type="button" onclick="closeModal('{{ $cliente->id }}')" class="px-4 py-2 rounded-lg border border-gray-400 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-[#222] transition">Cancelar</button>

                                    <button type="submit" class="px-4 py-2 rounded-lg bg-amber-600 text-white hover:bg-amber-700 transition">Eliminar</button>
                                </form>
                            </dialog>

                            <button type="button" onclick="openModal('{{ $cliente->id }}')" class="relative">
                                <x-heroicon-o-trash class="peer/delete size-5 cursor-pointer text-gray-700 dark:text-gray-300 hover:text-amber-600 transition-colors" />
                                <span class="absolute invisible peer-hover/delete:visible bg-amber-600 text-white text-xs py-1 px-2 rounded top-6 -left-4 shadow-md z-2 text-center">Eliminar</span>
                            </button>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-6 text-center text-gray-500 dark:text-gray-400">No hay clientes registrados</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

<script>
    function openModal(id) {
        const dialog = document.getElementById(`modal-${id}`);
        if (dialog) dialog.showModal();
    }

    function closeModal(id) {
        const dialog = document.getElementById(`modal-${id}`);
        if (dialog) dialog.close();
    }
</script>