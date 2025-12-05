@extends('layouts.admin')

@section('content')
<div class="container mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Historial de Conversaciones del Chatbot</h1>
        </div>

        <!-- Estadísticas rápidas -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-blue-50 p-4 rounded-lg">
                <h3 class="text-sm text-gray-600 mb-1">Total de Mensajes</h3>
                <p class="text-2xl font-bold text-blue-600">{{ $messages->total() }}</p>
            </div>
            <div class="bg-green-50 p-4 rounded-lg">
                <h3 class="text-sm text-gray-600 mb-1">Mensajes de Usuarios</h3>
                <p class="text-2xl font-bold text-green-600">{{ \App\Models\ChatMessage::where('sender_type', 'user')->count() }}</p>
            </div>
            <div class="bg-purple-50 p-4 rounded-lg">
                <h3 class="text-sm text-gray-600 mb-1">Respuestas de IA</h3>
                <p class="text-2xl font-bold text-purple-600">{{ \App\Models\ChatMessage::where('sender_type', 'ai')->count() }}</p>
            </div>
            <div class="bg-orange-50 p-4 rounded-lg">
                <h3 class="text-sm text-gray-600 mb-1">Sesiones Únicas</h3>
                <p class="text-2xl font-bold text-orange-600">{{ \App\Models\ChatMessage::distinct('session_id')->count('session_id') }}</p>
            </div>
        </div>

        <!-- Tabla de mensajes -->
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Usuario</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mensaje</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($messages as $message)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $message->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            @if($message->user)
                                <span class="text-blue-600 font-medium">{{ $message->user->name }}</span>
                                <br>
                                <span class="text-xs text-gray-500">{{ $message->user->email }}</span>
                            @else
                                <span class="text-gray-400 italic">Invitado</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($message->sender_type === 'user')
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">Usuario</span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">IA</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">
                            <div class="max-w-xs truncate" title="{{ $message->message }}">
                                {{ Str::limit($message->message, 80) }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $message->ip_address }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $message->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <a href="{{ route('admin.chat.session', $message->session_id) }}"
                               class="text-indigo-600 hover:text-indigo-900 font-medium">
                                Ver Sesión
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                            No hay mensajes registrados todavía.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Paginación -->
        <div class="mt-6">
            {{ $messages->links() }}
        </div>
    </div>
</div>
@endsection
