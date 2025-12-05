@extends('layouts.app')

@section('title', 'Login Administrador - TravelMate AI')

@section('content')
<!-- Login de Administrador -->
<div class="admin-login-screen" style="display: flex;">
    <div class="admin-login-container">
        <div class="text-center text-white mb-4">
            <i class="fas fa-user-cog fa-3x mb-3"></i>
            <h3>Panel de Administración</h3>
            <p>Acceso restringido al personal autorizado</p>
        </div>
        <form method="POST" action="{{ route('admin.login') }}">
            @csrf

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <p class="mb-0">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="mb-3">
                <label class="form-label text-white">Email Admin</label>
                <input type="email" class="form-control" name="email" value="{{ old('email') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label text-white">Contraseña</label>
                <input type="password" class="form-control" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Acceder</button>
        </form>
        <a href="{{ route('home') }}" class="btn btn-outline-light w-100 mt-3">
            <i class="fas fa-arrow-left me-2"></i>Volver al Inicio
        </a>
    </div>
</div>
@endsection
