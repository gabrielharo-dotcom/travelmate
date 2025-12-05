<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChatMessage;
use Illuminate\Support\Str;

class AiChatController extends Controller
{
    /**
     * Procesa los mensajes del chatbot y genera respuestas inteligentes
     */
    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:500',
            'session_id' => 'nullable|string|max:100'
        ]);

        // Obtener o generar session_id
        $sessionId = $request->input('session_id', $this->generateSessionId($request));

        // Obtener información del usuario
        $userId = auth()->check() ? auth()->id() : null;
        $ipAddress = $request->ip();
        $userAgent = $request->userAgent();

        // Guardar el mensaje del usuario
        ChatMessage::create([
            'user_id' => $userId,
            'session_id' => $sessionId,
            'sender_type' => 'user',
            'message' => $request->message,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
        ]);

        // Generar respuesta de la IA
        $userMessage = strtolower(trim($request->message));
        $response = $this->generateResponse($userMessage);

        // Guardar la respuesta de la IA
        ChatMessage::create([
            'user_id' => $userId,
            'session_id' => $sessionId,
            'sender_type' => 'ai',
            'message' => $response,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
        ]);

        return response()->json([
            'response' => $response,
            'session_id' => $sessionId,
            'timestamp' => now()->toIso8601String()
        ]);
    }

    /**
     * Genera un ID de sesión único para usuarios no autenticados
     */
    private function generateSessionId(Request $request): string
    {
        // Generar un ID único basado en IP + User Agent + timestamp
        $unique = $request->ip() . '|' . $request->userAgent() . '|' . now()->timestamp;
        return 'chat_' . hash('sha256', $unique);
    }

    /**
     * Muestra el historial de todas las conversaciones (solo para admins)
     */
    public function history()
    {
        $messages = ChatMessage::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        return view('admin.chat-history', compact('messages'));
    }

    /**
     * Muestra las conversaciones de una sesión específica
     */
    public function sessionHistory($sessionId)
    {
        $messages = ChatMessage::bySession($sessionId)
            ->with('user')
            ->get();

        return view('admin.chat-session', compact('messages', 'sessionId'));
    }

    /**
     * Genera una respuesta basada en el mensaje del usuario
     */
    private function generateResponse($message)
    {
        // Respuestas sobre reservas
        if (preg_match('/reserva|reservar|booking/', $message)) {
            return '¡Claro! Para hacer una reserva, puedes explorar nuestros destinos disponibles en el dashboard. Selecciona tu destino favorito y haz clic en "Reservar". ¿Te gustaría que te mostrara algunos destinos populares?';
        }

        // Respuestas sobre destinos
        if (preg_match('/destino|destinos|lugar|lugares|viajar|viaje/', $message)) {
            return 'Contamos con una amplia variedad de destinos increíbles. Desde playas paradisíacas hasta ciudades históricas. ¿Buscas algo específico como playa, montaña o ciudad?';
        }

        // Respuestas sobre precios
        if (preg_match('/precio|costo|cuanto|pagar|pagos/', $message)) {
            return 'Los precios varían según el destino y la temporada. Puedes ver los precios detallados en cada destino. Ofrecemos opciones de pago flexibles y descuentos especiales para reservas anticipadas.';
        }

        // Respuestas sobre cancelaciones
        if (preg_match('/cancelar|cancelacion|reembolso/', $message)) {
            return 'Nuestra política de cancelación permite cancelaciones gratuitas hasta 48 horas antes del viaje. Para cancelaciones posteriores, consulta los términos específicos de tu reserva en "Mis Reservas".';
        }

        // Respuestas sobre cuenta/perfil
        if (preg_match('/cuenta|perfil|datos|informacion personal/', $message)) {
            return 'Puedes gestionar tu cuenta y actualizar tus datos personales desde el menú de "Perfil". Allí podrás cambiar tu contraseña, actualizar información de contacto y más.';
        }

        // Respuestas sobre ayuda general
        if (preg_match('/ayuda|help|como|necesito/', $message)) {
            return 'Estoy aquí para ayudarte. Puedo asistirte con: reservas, destinos, precios, cancelaciones, y gestión de cuenta. ¿Qué necesitas saber?';
        }

        // Saludos
        if (preg_match('/hola|buenos dias|buenas tardes|buenas noches|hey|hi/', $message)) {
            return '¡Hola! Bienvenido a TravelMate. Soy tu asistente virtual y estoy aquí para ayudarte con cualquier duda sobre tus viajes. ¿En qué puedo ayudarte?';
        }

        // Despedidas
        if (preg_match('/adios|chao|hasta luego|bye/', $message)) {
            return '¡Hasta pronto! Espero haberte ayudado. Si necesitas más información, no dudes en volver a escribirme. ¡Buen viaje!';
        }

        // Agradecimientos
        if (preg_match('/gracias|thanks|muchas gracias/', $message)) {
            return '¡De nada! Es un placer ayudarte. Si tienes alguna otra pregunta, estoy aquí para asistirte. 😊';
        }

        // Respuesta por defecto
        return 'Gracias por tu mensaje. ¿Podrías darme más detalles sobre lo que necesitas? Puedo ayudarte con reservas, destinos, precios, cancelaciones o información sobre tu cuenta.';
    }
}
