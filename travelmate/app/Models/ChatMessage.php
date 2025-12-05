<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatMessage extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'chat_messages';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'session_id',
        'sender_type',
        'message',
        'ip_address',
        'user_agent',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relación con el usuario (si está autenticado)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope para obtener mensajes de una sesión específica
     */
    public function scopeBySession($query, string $sessionId)
    {
        return $query->where('session_id', $sessionId)
                    ->orderBy('created_at', 'asc');
    }

    /**
     * Scope para obtener mensajes de un usuario autenticado
     */
    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId)
                    ->orderBy('created_at', 'asc');
    }

    /**
     * Verifica si el mensaje es del usuario
     */
    public function isUserMessage(): bool
    {
        return $this->sender_type === 'user';
    }

    /**
     * Verifica si el mensaje es de la IA
     */
    public function isAiMessage(): bool
    {
        return $this->sender_type === 'ai';
    }
}
