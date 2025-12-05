<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>TravelMate AI</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>

<body class="bg-gray-50 text-gray-800">

    {{-- NAVBAR --}}
    @include('components.navbar')

    <!-- HERO -->
    <section class="pt-32 px-10 pb-20 grid md:grid-cols-2 gap-10 items-center reveal">

        <div class="space-y-6 animate-fadeIn">
            <h2 class="text-5xl font-extrabold leading-tight">
                Tu compañero inteligente para planificar viajes.
            </h2>

            <p class="text-lg text-gray-600">
                TravelMate AI combina tecnología avanzada con un diseño intuitivo para ayudarte
                a planificar tus viajes de forma rápida, personalizada y sin complicaciones.
            </p>

            <a href="/register"
               class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white text-lg font-semibold px-6 py-3 rounded-lg shadow-md transition">
                Comienza Gratis
            </a>
        </div>

        <div class="animate-float">
            <img src="https://images.unsplash.com/photo-1500048993953-d23a436266cf?auto=format&fit=crop&w=800&q=60"
                 class="rounded-3xl shadow-xl">
        </div>

    </section>

    <!-- FEATURES -->
    <section id="features" class="py-20 bg-white px-10 reveal">
        <h3 class="text-4xl font-bold text-center mb-16">
            ¿Qué puedes hacer con <span class="text-indigo-600">TravelMate AI</span>?
        </h3>

        <div class="grid md:grid-cols-3 gap-10">

            <div class="p-8 shadow-lg hover:shadow-xl rounded-2xl transition bg-gray-50">
                <h4 class="text-2xl font-bold mb-3">Planificador con IA</h4>
                <p class="text-gray-600">Genera itinerarios completos basados en tus gustos, presupuesto y tiempo.</p>
            </div>

            <div class="p-8 shadow-lg hover:shadow-xl rounded-2xl transition bg-gray-50">
                <h4 class="text-2xl font-bold mb-3">Explora Destinos</h4>
                <p class="text-gray-600">Miles de lugares destacados con fotos, actividades y reseñas reales.</p>
            </div>

            <div class="p-8 shadow-lg hover:shadow-xl rounded-2xl transition bg-gray-50">
                <h4 class="text-2xl font-bold mb-3">Control de Reservas</h4>
                <p class="text-gray-600">Administra todos tus viajes en un solo panel moderno y ordenado.</p>
            </div>

        </div>
    </section>

    <!-- DESTINOS -->
    <section id="destinos" class="py-20 px-10 bg-gray-100 reveal">
        <h3 class="text-4xl font-bold text-center mb-16">Destinos Destacados</h3>

        <div class="grid md:grid-cols-3 gap-10">

            @php
                $destinos = [
                    ['París', 'La ciudad del amor.', 'https://images.unsplash.com/photo-1505761671935-60b3a7427bad?auto=format&fit=crop&w=800&q=60'],
                    ['Tokio', 'Tecnología y cultura.', 'https://images.unsplash.com/photo-1526481280695-3c720685208b?auto=format&fit=crop&w=800&q=60'],
                    ['Cusco', 'Maravilla del mundo.', 'https://images.unsplash.com/photo-1493558103817-58b2924bce98?auto=format&fit=crop&w=800&q=60'],
                ];
            @endphp

            @foreach ($destinos as $destino)
            <div class="rounded-2xl overflow-hidden shadow-lg hover:scale-[1.02] transition">
                <img src="{{ $destino[2] }}">
                <div class="p-6 bg-white">
                    <h4 class="text-xl font-bold">{{ $destino[0] }}</h4>
                    <p class="text-gray-600 text-sm mt-2">{{ $destino[1] }}</p>
                </div>
            </div>
            @endforeach

        </div>
    </section>

    <!-- PLANES -->
    <section id="planes" class="py-20 px-10 bg-white reveal">
        <h3 class="text-4xl font-bold text-center mb-16">Planes y Suscripciones</h3>

        <div class="grid md:grid-cols-3 gap-10">

            <div class="p-8 border rounded-2xl shadow hover:shadow-xl transition text-center">
                <h4 class="text-2xl font-bold mb-4">Free</h4>
                <p class="text-4xl font-extrabold mb-4">S/ 0</p>
                <ul class="text-gray-600 space-y-2">
                    <li>5 itinerarios IA por mes</li>
                    <li>5 reservas por mes</li>
                    <li>Acceso a destinos básicos</li>
                </ul>
                <a href="/register" class="mt-6 block bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-lg">Comenzar</a>
            </div>

            <div class="p-8 border-2 border-indigo-600 rounded-2xl shadow-xl transition text-center bg-indigo-50">
                <h4 class="text-2xl font-bold mb-4">Pro</h4>
                <p class="text-4xl font-extrabold mb-4">S/ 19.90</p>
                <ul class="text-gray-800 space-y-2 font-medium">
                    <li>Itinerarios IA ilimitados</li>
                    <li>Reservas ilimitadas</li>
                    <li>Destinos premium</li>
                </ul>
                <a href="/register" class="mt-6 block bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-lg">Elegir Pro</a>
            </div>

            <div class="p-8 border rounded-2xl shadow hover:shadow-xl transition text-center">
                <h4 class="text-2xl font-bold mb-4">Ultimate</h4>
                <p class="text-4xl font-extrabold mb-4">S/ 39.90</p>
                <ul class="text-gray-600 space-y-2">
                    <li>Atención prioritaria</li>
                    <li>Beneficios exclusivos</li>
                    <li>Acceso anticipado a nuevas funciones</li>
                </ul>
                <a href="/register" class="mt-6 block bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-lg">Elegir Ultimate</a>
            </div>

        </div>
    </section>

    <!-- FOOTER -->
    <footer class="text-center py-10 bg-gray-800 text-gray-300">
        TravelMate AI © {{ date('Y') }} — Todos los derechos reservados.
    </footer>

    {{-- CHATBOT DE IA FLOTANTE --}}
    <x-ai-chatbot />

    @stack('scripts')

</body>
</html>
