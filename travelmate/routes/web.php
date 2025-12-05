<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DestinoController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ReservaController;
use App\Http\Controllers\AiChatController;
use Illuminate\Support\Facades\Route;

// Página de inicio
Route::get('/', function () {
    return view('landing');
})->name('home');

// Rutas de autenticación
require __DIR__.'/auth.php';

// Ruta del chatbot de IA (disponible para usuarios autenticados y no autenticados)
Route::post('/ai/chat', [AiChatController::class, 'chat'])->name('ai.chat');

// Dashboard de cliente
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Rutas de administrador
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Logs
    Route::get('/logs', [DashboardController::class, 'logs'])->name('logs');

    // Gestión de Destinos
    Route::resource('destinos', DestinoController::class);

    // Gestión de Usuarios
    Route::resource('users', UserController::class);

    // Gestión de Reservas
    Route::resource('reservas', ReservaController::class);

    // Historial de conversaciones del chatbot
    Route::get('/chat-history', [AiChatController::class, 'history'])->name('chat.history');
    Route::get('/chat-history/{sessionId}', [AiChatController::class, 'sessionHistory'])->name('chat.session');
});
