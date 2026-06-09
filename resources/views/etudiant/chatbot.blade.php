<!-- Chatbot Widget -->
<div x-data="chatbot()" class="fixed bottom-6 right-6 z-50 font-sans">
    
    <!-- Chat Button -->
    <button @click="toggleChat()" 
            class="bg-[#254ab3] hover:bg-blue-800 text-white rounded-full p-4 shadow-2xl transition-transform hover:scale-110 focus:outline-none flex items-center justify-center relative">
        <svg x-show="!isOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
        <svg x-show="isOpen" class="w-6 h-6" style="display: none;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        <!-- Unread Badge -->
        <span x-show="unreadCount > 0 && !isOpen" class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full border-2 border-white" x-text="unreadCount" style="display:none;"></span>
    </button>

    <!-- Chat Window -->
    <div x-show="isOpen" 
         x-transition:enter="transition ease-out duration-300 transform"
         x-transition:enter-start="opacity-0 translate-y-4 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-200 transform"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-4 scale-95"
         class="absolute bottom-16 right-0 w-[350px] sm:w-[400px] bg-white rounded-2xl shadow-2xl overflow-hidden border border-gray-100 flex flex-col h-[500px] max-h-[80vh]"
         style="display: none;">
        
        <!-- Header -->
        <div class="bg-[#254ab3] text-white p-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="relative">
                    <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center overflow-hidden border-2 border-blue-400">
                        <img src="https://api.dicebear.com/7.x/bottts/svg?seed=UPF" alt="Bot Avatar" class="w-8 h-8">
                    </div>
                    <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-400 border-2 border-[#254ab3] rounded-full"></span>
                </div>
                <div>
                    <h3 class="font-bold leading-tight">Assistant IA UPF</h3>
                    <p class="text-[10px] text-blue-200 font-medium">Orientation & Support</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <button @click="toggleVoice()" class="text-blue-200 hover:text-white transition-colors p-1" :class="{'text-white': voiceEnabled}" title="Activer/Désactiver la synthèse vocale">
                    <svg x-show="voiceEnabled" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"></path></svg>
                    <svg x-show="!voiceEnabled" class="w-5 h-5" style="display:none;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2"></path></svg>
                </button>
                <button @click="toggleChat()" class="text-blue-200 hover:text-white transition-colors p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        </div>

        <!-- Messages Area -->
        <div id="chatbot-messages" class="flex-1 overflow-y-auto p-4 bg-[#f0f4f8] flex flex-col gap-4">
            <!-- Default Welcome Message -->
            <div class="flex gap-2 items-end">
                <div class="w-7 h-7 bg-white rounded-full flex-shrink-0 flex items-center justify-center mb-1 border border-blue-200 overflow-hidden shadow-sm">
                    <img src="https://api.dicebear.com/7.x/bottts/svg?seed=UPF" class="w-5 h-5">
                </div>
                <div class="bg-white px-4 py-3 rounded-2xl rounded-bl-sm shadow-sm border border-gray-100 text-sm text-gray-800 max-w-[85%] whitespace-pre-wrap leading-relaxed">Bonjour ! 👋
Je suis l'assistant IA de l'UPF. 

Je peux analyser vos notes actuelles et vous conseiller sur votre orientation et les spécialités possibles. Comment puis-je vous aider ?</div>
            </div>

            <!-- Quick action chips -->
            <div class="flex flex-wrap gap-1.5 pl-9" id="quick-chips">
                <button onclick="sendQuick('mes notes')" class="chip-btn text-xs font-semibold px-3 py-1.5 rounded-full border border-blue-200 bg-white text-blue-700 hover:bg-blue-50 transition-colors">📊 Mes notes</button>
                <button onclick="sendQuick('mes absences')" class="chip-btn text-xs font-semibold px-3 py-1.5 rounded-full border border-red-200 bg-white text-red-600 hover:bg-red-50 transition-colors">❌ Absences</button>
                <button onclick="sendQuick('mes cours')" class="chip-btn text-xs font-semibold px-3 py-1.5 rounded-full border border-purple-200 bg-white text-purple-700 hover:bg-purple-50 transition-colors">📚 Classroom</button>
                <button onclick="sendQuick('révision')" class="chip-btn text-xs font-semibold px-3 py-1.5 rounded-full border border-green-200 bg-white text-green-700 hover:bg-green-50 transition-colors">🗓️ Planning révision</button>
                <button onclick="sendQuick('mon planning')" class="chip-btn text-xs font-semibold px-3 py-1.5 rounded-full border border-amber-200 bg-white text-amber-700 hover:bg-amber-50 transition-colors">📅 Mon planning</button>
            </div>

            <!-- Loop over messages -->
            <template x-for="(msg, index) in messages" :key="index">
                <div class="flex w-full" :class="msg.role === 'user' ? 'justify-end' : 'justify-start gap-2 items-end'">
                    
                    <!-- Bot Avatar -->
                    <div x-show="msg.role === 'bot'" class="w-7 h-7 bg-white rounded-full flex-shrink-0 flex items-center justify-center mb-1 border border-blue-200 overflow-hidden shadow-sm">
                        <img src="https://api.dicebear.com/7.x/bottts/svg?seed=UPF" class="w-5 h-5">
                    </div>

                    <!-- Message Bubble -->
                    <div class="px-4 py-3 shadow-sm text-sm max-w-[85%] leading-relaxed"
                         :class="msg.role === 'user' 
                            ? 'bg-[#254ab3] text-white rounded-2xl rounded-br-sm whitespace-pre-wrap' 
                            : (msg.isError ? 'bg-red-50 border border-red-100 text-red-800 rounded-2xl rounded-bl-sm whitespace-pre-wrap' : 'bg-white border border-gray-100 text-gray-800 rounded-2xl rounded-bl-sm')"
                         x-html="msg.role === 'bot' && !msg.isError ? formatBotMessage(msg.content) : msg.content">
                    </div>
                </div>
            </template>

            <!-- Loading Indicator -->
            <div x-show="isLoading" class="flex gap-2 items-end">
                <div class="w-7 h-7 bg-white rounded-full flex-shrink-0 flex items-center justify-center mb-1 border border-blue-200 overflow-hidden shadow-sm">
                    <img src="https://api.dicebear.com/7.x/bottts/svg?seed=UPF" class="w-5 h-5">
                </div>
                <div class="bg-white px-4 py-4 rounded-2xl rounded-bl-sm shadow-sm border border-gray-100 flex items-center gap-1">
                    <div class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0ms;"></div>
                    <div class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 150ms;"></div>
                    <div class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 300ms;"></div>
                </div>
            </div>
        </div>

        <!-- Input Area -->
        <div class="p-3 bg-white border-t border-gray-100">
            <form @submit.prevent="sendMessage" class="flex items-end gap-2 relative bg-gray-50 p-1.5 pl-3 pr-1.5 rounded-2xl border border-gray-200 focus-within:border-blue-400 focus-within:ring-1 focus-within:ring-blue-400 transition-all shadow-inner">
                
                <textarea x-model="inputText" 
                          @keydown.enter.prevent="if(!event.shiftKey) sendMessage()"
                          class="flex-1 max-h-24 bg-transparent border-none focus:ring-0 resize-none py-2 text-sm text-gray-800 placeholder-gray-400 outline-none" 
                          rows="1" 
                          placeholder="Posez votre question..."></textarea>
                
                <!-- Mic Button -->
                <button type="button" 
                        @click="toggleMic" 
                        class="p-2 rounded-xl transition-colors flex-shrink-0"
                        :class="isListening ? 'bg-red-100 text-red-500 animate-pulse' : 'text-gray-400 hover:text-blue-500 hover:bg-blue-50'"
                        title="Dicter au microphone">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"></path></svg>
                </button>

                <!-- Send Button -->
                <button type="submit" 
                        :disabled="!inputText.trim() && !isListening"
                        class="p-2 rounded-xl bg-[#254ab3] text-white flex-shrink-0 disabled:opacity-50 transition-all hover:bg-blue-800 shadow-sm"
                        title="Envoyer">
                    <svg class="w-5 h-5 ml-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                </button>
            </form>
            <div x-show="isListening" class="text-center mt-2 text-xs text-red-500 font-medium animate-pulse" style="display:none;">
                Écoute en cours... Parlez maintenant.
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('chatbot', () => ({
        isOpen: false,
        unreadCount: 0,
        messages: [],
        inputText: '',
        isLoading: false,
        isListening: false,
        voiceEnabled: true,
        recognition: null,
        synth: window.speechSynthesis,

        init() {
            // Setup Speech Recognition if supported
            if ('webkitSpeechRecognition' in window || 'SpeechRecognition' in window) {
                const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
                this.recognition = new SpeechRecognition();
                this.recognition.lang = 'fr-FR';
                this.recognition.continuous = false;
                this.recognition.interimResults = false;

                this.recognition.onresult = (event) => {
                    const transcript = event.results[0][0].transcript;
                    this.inputText = transcript;
                    this.isListening = false;
                    this.sendMessage(); // Auto send on dictation finish
                };

                this.recognition.onerror = (event) => {
                    console.error('Speech recognition error', event.error);
                    this.isListening = false;
                    alert("Erreur de microphone: " + event.error);
                };

                this.recognition.onend = () => {
                    this.isListening = false;
                };
            }
        },

        toggleChat() {
            this.isOpen = !this.isOpen;
            if (this.isOpen) {
                this.unreadCount = 0;
                this.scrollToBottom();
            }
        },

        toggleVoice() {
            this.voiceEnabled = !this.voiceEnabled;
            if (!this.voiceEnabled && this.synth) {
                this.synth.cancel();
            }
        },

        toggleMic() {
            if (!this.recognition) {
                alert("Votre navigateur ne supporte pas la reconnaissance vocale.");
                return;
            }

            if (this.isListening) {
                this.recognition.stop();
            } else {
                this.inputText = '';
                this.isListening = true;
                this.recognition.start();
            }
        },

        speak(text) {
            if (!this.voiceEnabled || !this.synth) return;
            
            this.synth.cancel(); // Stop any current speech
            
            // Clean up text for speech (remove markdown asterisks, etc.)
            const cleanText = text.replace(/\*/g, '').replace(/#/g, '');
            
            const utterance = new SpeechSynthesisUtterance(cleanText);
            utterance.lang = 'fr-FR';
            utterance.rate = 1.0;
            utterance.pitch = 1.0;
            
            // Try to find a good French voice
            const voices = this.synth.getVoices();
            const frVoice = voices.find(v => v.lang.startsWith('fr') && v.name.includes('Google')) 
                         || voices.find(v => v.lang.startsWith('fr'));
            if (frVoice) {
                utterance.voice = frVoice;
            }
            
            this.synth.speak(utterance);
        },

        scrollToBottom() {
            setTimeout(() => {
                const container = document.getElementById('chatbot-messages');
                if (container) {
                    container.scrollTop = container.scrollHeight;
                }
            }, 50);
        },

        async sendMessage() {
            if (!this.inputText.trim()) return;

            const userMessage = this.inputText.trim();
            this.messages.push({ role: 'user', content: userMessage });
            this.inputText = '';
            this.isLoading = true;
            // Hide chips after first message
            const chips = document.getElementById('quick-chips');
            if (chips) chips.style.display = 'none';
            this.scrollToBottom();

            try {
                const response = await fetch('{{ route("etudiant.chatbot.message") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ message: userMessage })
                });

                const data = await response.json();
                
                if (response.ok) {
                    this.messages.push({ role: 'bot', content: data.reply });
                    if (!this.isOpen) this.unreadCount++;
                    this.speak(data.reply);
                } else {
                    this.messages.push({ role: 'bot', content: 'Désolé, ' + (data.error || 'une erreur s\'est produite.'), isError: true });
                }
            } catch (error) {
                console.error("Chatbot Error:", error);
                this.messages.push({ role: 'bot', content: 'Erreur de connexion au serveur.', isError: true });
            } finally {
                this.isLoading = false;
                this.scrollToBottom();
            }
        }
    }));
    
    // Load voices on page load so they are ready
    if (window.speechSynthesis) {
        window.speechSynthesis.onvoiceschanged = function() {
            window.speechSynthesis.getVoices();
        };
    }
});

// Quick chip handler (outside Alpine)
function sendQuick(text) {
    const chatbot = Alpine.$data(document.querySelector('[x-data*="chatbot"]'));
    if (chatbot) {
        chatbot.inputText = text;
        chatbot.sendMessage();
    }
}

// Format bot messages: bold (**text**), links ([text](url)), preserve newlines
function formatBotMessage(text) {
    if (!text) return '';
    // Escape HTML first
    let escaped = text
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;');

    // Bold: **text**
    escaped = escaped.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');

    // Links: [text](url)
    escaped = escaped.replace(
        /\[(.+?)\]\((https?:\/\/[^\)]+)\)/g,
        '<a href="$2" class="inline-flex items-center gap-1 text-blue-600 font-bold hover:underline" target="_self">$1 →</a>'
    );

    // Bullet points: • or -
    escaped = escaped.replace(/^[•\-] (.+)$/gm, '<span class="flex items-start gap-1.5"><span class="text-blue-400 mt-0.5">•</span><span>$1</span></span>');

    // Newlines
    escaped = escaped.replace(/\n/g, '<br>');

    return escaped;
}
</script>
