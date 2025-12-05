@extends('layouts.app')

@section('content')
<!-- Interfaz de Usuario -->
<div class="app-interface active">
    <!-- Sidebar -->
    <div class="sidebar" id="clientSidebar">
        <div class="sidebar-header">
            <h4><i class="fas fa-user-tie me-2"></i>TravelMate AI</h4>
            <p class="mb-0">Bienvenido, <span id="client-name">{{ Auth::user()->name }}</span></p>
        </div>
        <nav class="sidebar-nav">
            <ul>
                <li><a href="{{ route('user.dashboard') }}" class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}"><i class="fas fa-tachometer-alt"></i>Dashboard</a></li>
                <li><a href="{{ route('user.explore') }}" class="nav-link {{ request()->routeIs('user.explore') ? 'active' : '' }}"><i class="fas fa-search"></i>Explorar Destinos</a></li>
                <li><a href="{{ route('user.planner') }}" class="nav-link {{ request()->routeIs('user.planner') ? 'active' : '' }}"><i class="fas fa-route"></i>Planificador IA</a></li>
                <li><a href="{{ route('user.trips') }}" class="nav-link {{ request()->routeIs('user.trips') ? 'active' : '' }}"><i class="fas fa-suitcase"></i>Mis Viajes</a></li>
                <li><a href="{{ route('user.bookings') }}" class="nav-link {{ request()->routeIs('user.bookings') ? 'active' : '' }}"><i class="fas fa-calendar-check"></i>Reservas</a></li>
                <li><a href="{{ route('user.plans') }}" class="nav-link {{ request()->routeIs('user.plans') ? 'active' : '' }}"><i class="fas fa-crown"></i>Mis Planes</a></li>
                <li><a href="{{ route('user.profile') }}" class="nav-link {{ request()->routeIs('user.profile') ? 'active' : '' }}"><i class="fas fa-user-edit"></i>Mi Perfil</a></li>
            </ul>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content with-sidebar" id="clientMainContent">
        <div class="app-header">
            <div class="d-flex align-items-center">
                <button class="sidebar-toggle" id="clientSidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="app-title">TravelMate AI</h1>
            </div>
            <div class="header-actions">
                <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</div>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-sign-out-alt me-1"></i>Salir
                    </button>
                </form>
            </div>
        </div>

        <div class="content-area">
            @yield('user-content')
        </div>
    </div>
</div>
@endsection
