<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TravelMate AI - Cliente</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

    <div class="flex min-h-screen">

        {{-- SIDEBAR DEL CLIENTE --}}
        @include('components.sidebar-client')

        {{-- CONTENIDO PRINCIPAL --}}
        <main class="flex-1 p-6">
            @yield('content')
        </main>

    </div>

    {{-- CHATBOT DE IA FLOTANTE --}}
    <x-ai-chatbot />

    @stack('scripts')

</body>
</html>
