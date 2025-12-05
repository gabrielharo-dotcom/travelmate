<nav class="flex justify-between items-center px-10 py-6 bg-white/80 backdrop-blur-md 
            shadow-sm fixed top-0 left-0 w-full z-50">

    <h1 class="text-3xl font-extrabold text-indigo-600">
        TravelMate <span class="text-gray-900">AI</span>
    </h1>

    <!-- NAV desktop -->
    <div class="hidden md:flex gap-8 text-lg font-medium">
        <a href="#features" class="hover:text-indigo-600 transition">Características</a>
        <a href="#destinos" class="hover:text-indigo-600 transition">Destinos</a>
        <a href="#planes" class="hover:text-indigo-600 transition">Planes</a>
    </div>

    <!-- ACTIONS -->
    <div class="hidden md:flex gap-4">
        <a href="/login" class="text-indigo-600 font-medium hover:text-indigo-800">Login</a>
        <a href="/register"
           class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg shadow-md">
            Crear cuenta
        </a>
    </div>

    <!-- MOBILE button -->
    <button id="menuToggle" class="md:hidden text-3xl text-gray-700">
        ☰
    </button>
</nav>

<!-- MOBILE MENU -->
<div id="mobileMenu"
     class="hidden fixed top-0 right-0 w-64 h-full bg-white shadow-xl z-50 p-6 space-y-6 animate-slideLeft">

    <button id="closeMenu" class="text-2xl font-bold mb-8">✕</button>

    <a href="#features" class="block text-xl font-semibold">Características</a>
    <a href="#destinos" class="block text-xl font-semibold">Destinos</a>
    <a href="#planes" class="block text-xl font-semibold">Planes</a>
    <a href="/login" class="block text-xl text-indigo-600 font-semibold mt-6">Login</a>
</div>
