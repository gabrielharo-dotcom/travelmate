@extends('layouts.admin')

@section('content')
<div class="container mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Conversación Completa</h1>
                <p class="text-sm text-gray-500 mt-1">Session ID: <code class="bg-gray-100 px-2 py-1 rounded">{{ $sessionId }}</code></p>
            </div>
            <a href="{{ route('admin.chat.history') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition">
                Volver al Historial
            </a>
        </div>

        <!-- Información de la sesión -->
        @php
            $firstMessage = $messages->first();
            $lastMessage = $messages->last();
            $userMessages = $messages->where('sender_type', 'user');
            $aiMessages = $messages->where('sender_type', 'ai');
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-blue-50 p-4 rounded-lg">
                <h3 class="text-sm text-gray-600 mb-1">Usuario</h3>
                <p class="text-lg font-bold text-blue-600">
                    @if($firstMessage && $firstMessage->user)
                        {{ $firstMessage->user->name }}
                    @else
                        Invitado
                    @endif
                </p>
            </div>
            <div class="bg-green-50 p-4 rounded-lg">
                <h3 class="text-sm text-gray-600 mb-1">Total de Mensajes</h3>
                <p class="text-lg font-bold text-green-600">{{ $messages->count() }}</p>
            </div>
            <div class="bg-purple-50 p-4 rounded-lg">
                <h3 class="text-sm text-gray-600 mb-1">Inicio de Conversación</h3>
                <p class="text-sm font-medium text-purple-600">
                    @if($firstMessage)
                        {{ $firstMessage->created_at->format('d/m/Y H:i:s') }}
                    @endif
                </p>
            </div>
            <div class="bg-orange-50 p-4 rounded-lg">
                <h3 class="text-sm text-gray-600 mb-1">Último Mensaje</h3>
                <p class="text-sm font-medium text-orange-600">
                    @if($lastMessage)
                        {{ $lastMessage->created_at->format('d/m/Y H:i:s') }}
                    @endif
                </p>
            </div>
        </div>

        <!-- Chat Container -->
        <div class="bg-gray-50 rounded-lg p-6 max-h-[600px] overflow-y-auto">
            <div class="space-y-4">
                @foreach($messages as $message)
                    @if($message->sender_type === 'user')
                        <!-- Mensaje del Usuario -->
                        <div class="flex justify-end">
                            <div class="max-w-2xl">
                                <div class="bg-blue-600 text-white rounded-l-2xl rounded-tr-2xl px-4 py-3 shadow-md">
                                    <p class="text-sm">{{ $message->message }}</p>
                                </div>
                                <div class="text-right mt-1">
                                    <span class="text-xs text-gray-500">
                                        @if($message->user)
                                            {{ $message->user->name }} •
                                        @else
                                            Invitado •
                                        @endif
                                        {{ $message->created_at->format('H:i:s') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- Mensaje de la IA -->
                        <div class="flex justify-start">
                            <div class="max-w-2xl">
                                <div class="bg-white text-gray-800 rounded-r-2xl rounded-tl-2xl px-4 py-3 shadow-md border border-gray-200">
                                    <div class="flex items-center mb-2">
                                        <svg class="w-5 h-5 text-purple-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                        </svg>
                                        <span class="text-xs font-semibold text-purple-600">Asistente TravelMate</span>
                                    </div>
                                    <p class="text-sm">{{ $message->message }}</p>
                                </div>
                                <div class="text-left mt-1">
                                    <span class="text-xs text-gray-500">
                                        IA • {{ $message->created_at->format('H:i:s') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>

        <!-- Información adicional -->
        <div class="mt-6 bg-gray-100 p-4 rounded-lg">
            <h3 class="font-semibold text-gray-700 mb-2">Información Técnica</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <span class="text-gray-600">IP Address:</span>
                    <span class="font-mono text-gray-800 ml-2">{{ $firstMessage->ip_address ?? 'N/A' }}</span>
                </div>
                <div>
                    <span class="text-gray-600">User Agent:</span>
                    <span class="font-mono text-gray-800 ml-2 text-xs">{{ Str::limit($firstMessage->user_agent ?? 'N/A', 60) }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
