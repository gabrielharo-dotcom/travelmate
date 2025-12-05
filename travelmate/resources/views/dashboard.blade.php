<x-app-layout>
    
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard - Cliente
        </h2>
    </x-slot>

    <div class="p-6">
        <!-- Botón para ir al home -->
        <a href="{{ route('home') }}"
           class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700 transition">
            Ir al Home
        </a>
    </div>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <h3 class="text-2xl font-bold mb-4">
                        ¡Bienvenido a TravelMate, {{ Auth::user()->name }}!
                    </h3>

                    <p class="text-gray-600 mb-4">
                        Has iniciado sesión como cliente.
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 p-6 rounded-xl text-white">
                            <h4 class="text-lg font-semibold mb-2">Mis Reservas</h4>
                            <p class="text-3xl font-bold">0</p>
                        </div>

                        <div class="bg-gradient-to-r from-purple-500 to-pink-600 p-6 rounded-xl text-white">
                            <h4 class="text-lg font-semibold mb-2">Mis Viajes</h4>
                            <p class="text-3xl font-bold">0</p>
                        </div>

                        <div class="bg-gradient-to-r from-green-500 to-teal-600 p-6 rounded-xl text-white">
                            <h4 class="text-lg font-semibold mb-2">Destinos Guardados</h4>
                            <p class="text-3xl font-bold">0</p>
                        </div>
                    </div>

                    <div class="mt-8">
                        <h4 class="text-lg font-semibold mb-4">Información de tu cuenta</h4>

                        <ul class="space-y-2">
                            <li><strong>Email:</strong> {{ Auth::user()->email }}</li>
                            <li><strong>Rol:</strong> {{ Auth::user()->role->nombre }}</li>

                            @if(Auth::user()->telefono)
                                <li><strong>Teléfono:</strong> {{ Auth::user()->telefono }}</li>
                            @endif

                            @if(Auth::user()->pais)
                                <li><strong>País:</strong> {{ Auth::user()->pais }}</li>
                            @endif
                        </ul>

                    </div>
                </div>
            </div>

        </div>
    </div>

</x-app-layout>
