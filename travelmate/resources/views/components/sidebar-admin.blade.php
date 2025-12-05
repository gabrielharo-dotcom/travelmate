<div class="w-64 bg-gray-900 text-gray-200 p-6">

    <h1 class="text-2xl font-bold mb-8">
        Admin <span class="text-indigo-400">Panel</span>
    </h1>

    <nav class="space-y-4">

        <a href="#" class="block hover:text-white">Dashboard</a>
        <a href="#" class="block hover:text-white">Usuarios</a>
        <a href="#" class="block hover:text-white">Destinos</a>
        <a href="#" class="block hover:text-white">Reservas</a>
        <a href="#" class="block hover:text-white">Finanzas</a>
        <a href="{{ route('admin.chat.history') }}" class="block hover:text-white">
            <svg class="w-4 h-4 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
            </svg>
            Chat IA
        </a>
        <a href="#" class="block hover:text-red-400">Cerrar Sesión</a>

    </nav>

</div>
