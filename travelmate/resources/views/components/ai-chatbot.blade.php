<!-- Bot flotante de IA -->
<div x-data="{
    open: false,
    messages: [],
    userMessage: '',
    isTyping: false,
    sessionId: null,
    init() {
        // Obtener o crear session_id desde localStorage
        this.sessionId = localStorage.getItem('chatbot_session_id');
        if (!this.sessionId) {
            this.sessionId = this.generateSessionId();
            localStorage.setItem('chatbot_session_id', this.sessionId);
        }

        this.messages.push({
            type: 'bot',
            text: '¡Hola! Soy tu asistente virtual de TravelMate. ¿En qué puedo ayudarte hoy?',
            time: new Date().toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' })
        });
    },
    generateSessionId() {
        return 'chat_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
    },
    async sendMessage() {
        if (!this.userMessage.trim()) return;

        const message = this.userMessage.trim();
        this.messages.push({
            type: 'user',
            text: message,
            time: new Date().toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' })
        });

        this.userMessage = '';
        this.isTyping = true;

        // Scroll al final
        this.$nextTick(() => {
            const chatBox = this.$refs.chatBox;
            if (chatBox) chatBox.scrollTop = chatBox.scrollHeight;
        });

        try {
            const response = await fetch('{{ route('ai.chat') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    message: message,
                    session_id: this.sessionId
                })
            });

            const data = await response.json();

            // Actualizar session_id si el servidor devuelve uno nuevo
            if (data.session_id) {
                this.sessionId = data.session_id;
                localStorage.setItem('chatbot_session_id', data.session_id);
            }

            this.messages.push({
                type: 'bot',
                text: data.response,
                time: new Date().toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' })
            });
        } catch (error) {
            this.messages.push({
                type: 'bot',
                text: 'Lo siento, hubo un error al procesar tu mensaje. Por favor, intenta de nuevo.',
                time: new Date().toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' })
            });
        } finally {
            this.isTyping = false;
            this.$nextTick(() => {
                const chatBox = this.$refs.chatBox;
                if (chatBox) chatBox.scrollTop = chatBox.scrollHeight;
            });
        }
    }
}"
class="fixed bottom-6 right-6 z-50">

    <!-- Ventana de chat -->
    <div x-show="open"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform scale-90"
         x-transition:enter-end="opacity-100 transform scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 transform scale-100"
         x-transition:leave-end="opacity-0 transform scale-90"
         class="mb-4 w-96 bg-white rounded-2xl shadow-2xl overflow-hidden"
         style="display: none;">

        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 p-4 text-white">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg">Asistente TravelMate</h3>
                        <p class="text-xs text-blue-100">En línea</p>
                    </div>
                </div>
                <button @click="open = false" class="text-white hover:bg-white/20 rounded-full p-1 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Chat messages -->
        <div x-ref="chatBox" class="h-96 overflow-y-auto p-4 space-y-4 bg-gray-50">
            <template x-for="(msg, index) in messages" :key="index">
                <div :class="msg.type === 'user' ? 'flex justify-end' : 'flex justify-start'">
                    <div :class="msg.type === 'user'
                        ? 'bg-blue-600 text-white rounded-l-2xl rounded-tr-2xl'
                        : 'bg-white text-gray-800 rounded-r-2xl rounded-tl-2xl shadow-md'"
                        class="max-w-xs px-4 py-3">
                        <p class="text-sm" x-text="msg.text"></p>
                        <p class="text-xs mt-1 opacity-70" x-text="msg.time"></p>
                    </div>
                </div>
            </template>

            <!-- Typing indicator -->
            <div x-show="isTyping" class="flex justify-start">
                <div class="bg-white text-gray-800 rounded-r-2xl rounded-tl-2xl shadow-md px-4 py-3">
                    <div class="flex space-x-2">
                        <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0s"></div>
                        <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                        <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.4s"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Input area -->
        <div class="border-t border-gray-200 p-4 bg-white">
            <form @submit.prevent="sendMessage" class="flex space-x-2">
                <input
                    x-model="userMessage"
                    type="text"
                    placeholder="Escribe tu mensaje..."
                    class="flex-1 px-4 py-2 border border-gray-300 rounded-full focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    :disabled="isTyping">
                <button
                    type="submit"
                    :disabled="isTyping || !userMessage.trim()"
                    class="bg-blue-600 text-white rounded-full p-2 hover:bg-blue-700 transition disabled:opacity-50 disabled:cursor-not-allowed">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                    </svg>
                </button>
            </form>
        </div>
    </div>

    <!-- Botón flotante -->
    <button @click="open = !open"
            class="bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-full w-16 h-16 shadow-2xl hover:shadow-3xl transition-all duration-300 flex items-center justify-center hover:scale-110 focus:outline-none focus:ring-4 focus:ring-blue-300">
        <svg x-show="!open" class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
        </svg>
        <svg x-show="open" class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
    </button>
</div>

<!-- Agregar Alpine.js si no está incluido -->
@push('scripts')
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endpush
