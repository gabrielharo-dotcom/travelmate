# Chatbot de IA - TravelMate

## Descripción General

El chatbot de IA es un asistente virtual flotante que ayuda a los usuarios con información sobre reservas, destinos, precios, cancelaciones y gestión de cuenta. Todas las conversaciones se almacenan en la base de datos para análisis posterior.

## Características Principales

### 1. **Botón Flotante Interactivo**
- Ubicación: Esquina inferior derecha de todas las páginas
- Diseño moderno con gradiente azul-morado
- Animaciones suaves de apertura/cierra
- Responsive para móviles y escritorio

### 2. **Sistema de Conversación Inteligente**
El chatbot puede responder preguntas sobre:
- **Reservas**: Cómo hacer reservas, proceso de booking
- **Destinos**: Información sobre lugares disponibles
- **Precios**: Información de costos y opciones de pago
- **Cancelaciones**: Políticas de cancelación y reembolsos
- **Cuenta/Perfil**: Gestión de información personal
- **Saludos y despedidas**: Respuestas amigables
- **Ayuda general**: Orientación sobre el uso de la plataforma

### 3. **Almacenamiento de Conversaciones**

#### Base de Datos: Tabla `chat_messages`

Campos almacenados:
- `id`: Identificador único del mensaje
- `user_id`: ID del usuario (null para invitados)
- `session_id`: ID único de la sesión de conversación
- `sender_type`: Tipo de emisor ('user' o 'ai')
- `message`: Contenido del mensaje
- `ip_address`: Dirección IP del usuario
- `user_agent`: Navegador y sistema operativo
- `created_at`: Fecha y hora de creación
- `updated_at`: Fecha y hora de actualización

#### Características del Almacenamiento:
- **Persistencia completa**: Guarda tanto mensajes del usuario como respuestas de la IA
- **Sesiones únicas**: Cada conversación tiene un `session_id` único
- **Usuarios autenticados y no autenticados**: Funciona para ambos tipos
- **Trazabilidad**: Incluye IP y user agent para análisis

## Arquitectura Técnica

### Archivos Principales

1. **Componente Visual**
   - `resources/views/components/ai-chatbot.blade.php`
   - Usa Alpine.js para interactividad
   - Maneja localStorage para persistir session_id

2. **Controlador**
   - `app/Http/Controllers/AiChatController.php`
   - Métodos principales:
     - `chat()`: Procesa mensajes y genera respuestas
     - `history()`: Muestra historial completo (admin)
     - `sessionHistory()`: Muestra conversación específica (admin)

3. **Modelo**
   - `app/Models/ChatMessage.php`
   - Scopes disponibles:
     - `bySession($sessionId)`: Filtra por sesión
     - `byUser($userId)`: Filtra por usuario
   - Métodos helper:
     - `isUserMessage()`: Verifica si es mensaje del usuario
     - `isAiMessage()`: Verifica si es respuesta de IA

4. **Migración**
   - `database/migrations/2025_12_02_000656_create_chat_messages_table.php`

### Rutas

```php
// Ruta pública para el chatbot
POST /ai/chat

// Rutas de administrador
GET /admin/chat-history
GET /admin/chat-history/{sessionId}
```

## Panel de Administración

Los administradores pueden acceder al historial completo de conversaciones desde el sidebar del panel de administración.

### Funcionalidades del Panel

1. **Vista General** (`/admin/chat-history`)
   - Estadísticas generales:
     - Total de mensajes
     - Mensajes de usuarios
     - Respuestas de IA
     - Sesiones únicas
   - Tabla con todos los mensajes
   - Paginación de 50 mensajes por página
   - Filtrado por usuario, tipo, fecha

2. **Vista de Sesión** (`/admin/chat-history/{sessionId}`)
   - Conversación completa de una sesión
   - Información del usuario
   - Timestamps detallados
   - IP Address y User Agent
   - Diseño tipo chat para fácil lectura

## Uso del Sistema

### Para Usuarios

1. Hacer clic en el botón flotante (esquina inferior derecha)
2. Escribir un mensaje en el campo de texto
3. Presionar Enter o el botón de enviar
4. La IA responderá automáticamente

### Para Administradores

1. Iniciar sesión como administrador
2. Ir al sidebar y hacer clic en "Chat IA"
3. Ver estadísticas y mensajes recientes
4. Hacer clic en "Ver Sesión" para ver conversación completa

## Configuración

### Instalación

La funcionalidad ya está integrada en los siguientes layouts:
- `layouts/admin.blade.php`
- `layouts/client.blade.php`
- `layouts/app.blade.php`
- `landing.blade.php`

### Requisitos

- PHP 8.1+
- Laravel 10+
- Alpine.js (CDN incluido)
- Base de datos (MySQL, PostgreSQL, SQLite)

### Migración

Para crear la tabla en la base de datos:
```bash
php artisan migrate
```

## Personalización

### Agregar Nuevas Respuestas

Editar el método `generateResponse()` en `AiChatController.php`:

```php
// Ejemplo: Agregar respuesta sobre horarios
if (preg_match('/horario|horarios|tiempo|cuando/', $message)) {
    return 'Nuestro servicio está disponible 24/7. Puedes hacer reservas en cualquier momento.';
}
```

### Modificar Diseño del Chatbot

Editar `resources/views/components/ai-chatbot.blade.php`:
- Cambiar colores en las clases de Tailwind
- Ajustar tamaño del botón flotante
- Personalizar mensajes iniciales

## Mantenimiento

### Limpieza de Datos Antiguos

Para eliminar mensajes antiguos (ejemplo: más de 6 meses):

```php
ChatMessage::where('created_at', '<', now()->subMonths(6))->delete();
```

### Análisis de Datos

Consultas útiles:

```php
// Mensajes por día
ChatMessage::selectRaw('DATE(created_at) as date, COUNT(*) as total')
    ->groupBy('date')
    ->orderBy('date', 'desc')
    ->get();

// Temas más consultados
ChatMessage::where('sender_type', 'user')
    ->where('message', 'like', '%reserva%')
    ->count();
```

## Seguridad

- Validación de entrada (máximo 500 caracteres)
- Protección CSRF en todas las peticiones
- Almacenamiento de IP para detección de spam
- Middleware de autenticación para rutas de admin

## Mejoras Futuras Sugeridas

1. Integración con API de IA real (OpenAI, Claude)
2. Análisis de sentimiento de usuarios
3. Respuestas basadas en Machine Learning
4. Soporte multiidioma
5. Exportación de conversaciones a PDF
6. Dashboard de métricas en tiempo real
7. Notificaciones push para administradores
8. Sistema de tickets desde el chat

## Soporte

Para reportar problemas o sugerencias, contactar al equipo de desarrollo.

---

**Versión**: 1.0
**Fecha**: Diciembre 2025
**Desarrollado por**: Team TravelMate
