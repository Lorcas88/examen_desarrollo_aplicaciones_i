<div class="sm:fixed sm:top-0 sm:right-0 p-6 text-right z-10">
    @auth
        <nav class="flex items-center gap-4">
            <a href="{{ url('/dashboard') }}" class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline-2 focus:rounded-sm focus:outline-pink-500">Dashboard</a>

            @if(auth()->user()->rol && auth()->user()->rol->nombre === 'admin')
                <a href="{{ url('/usuarios') }}" class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline-2 focus:rounded-sm focus:outline-pink-500">Usuarios</a>
            @endif

            <a href="{{ url('/productos') }}" class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline-2 focus:rounded-sm focus:outline-pink-500">Productos</a>
            <a href="{{ url('/clientes') }}" class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline-2 focus:rounded-sm focus:outline-pink-500">Clientes</a>

            <form method="POST" action="{{ route('logout') }}" class="inline-block ml-2">
                @csrf
                <button type="submit" aria-label="Cerrar sesión" class="inline-block bg-pink-600 hover:bg-pink-700 dark:bg-pink-700 dark:hover:bg-pink-800 text-white font-semibold px-4 py-2 rounded-md shadow-sm transition focus:outline-none focus:ring-4 focus:ring-pink-200 dark:focus:ring-pink-900 cursor-pointer">Cerrar sesión</button>
            </form>
        </nav>
    @else
        <div>
            <a href="{{ route('login') }}" class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline-2 focus:rounded-sm focus:outline-pink-500">Iniciar sesión</a>
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="ml-4 font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline-2 focus:rounded-sm focus:outline-pink-500">Registro</a>
            @endif
        </div>
    @endauth
</div>