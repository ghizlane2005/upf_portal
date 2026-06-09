{{-- ═══════════════════════════════════════════════
     ASSISTANT IA PÉDAGOGIQUE — Widget professeur
     Correction TP/TD, génération de sujets, conseils
════════════════════════════════════════════════ --}}
<div x-data="assistantPro()" class="fixed bottom-6 right-6 z-50 font-sans select-none">

    {{-- ── Bouton d'ouverture ── --}}
    <button @click="toggle()"
            class="relative w-14 h-14 rounded-2xl text-white shadow-xl transition-all duration-300 flex items-center justify-center group"
            style="background:linear-gradient(135deg,#254ab3,#00a36c)"
            :class="isOpen ? 'scale-90' : 'hover:scale-110'">
        <svg x-show="!isOpen" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
        </svg>
        <svg x-show="isOpen" style="display:none" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
        </svg>
        {{-- Badge notification --}}
        <span x-show="!isOpen && unread > 0" style="display:none"
              class="absolute -top-1 -right-1 w-5 h-5 rounded-full bg-red-500 border-2 border-white text-white text-[9px] font-black flex items-center justify-center"
              x-text="unread"></span>
    </button>

    {{-- ── Fenêtre de chat ── --}}
    <div x-show="isOpen"
         x-transition:enter="transition ease-out duration-300 transform"
         x-transition:enter-start="opacity-0 translate-y-4 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0 scale-95"
         style="display:none; bottom:4.5rem"
         class="absolute right-0 w-[380px] sm:w-[440px] bg-white rounded-2xl shadow-2xl border border-gray-100 flex flex-col overflow-hidden"
         :style="{ height: winH + 'px' }">

        {{-- Header --}}
        <div class="flex items-center justify-between px-4 py-3.5 text-white flex-shrink-0"
             style="background:linear-gradient(135deg,#1c2f5e,#254ab3)">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0"
                     style="background:rgba(255,255,255,.15)">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-black text-sm leading-none">Assistant IA Pédagogique</p>
                    <p class="text-[10px] text-white/60 mt-0.5">Correction · Sujets · Conseils</p>
                </div>
            </div>
            <div class="flex items-center gap-1">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <button @click="toggle()"
                        class="w-7 h-7 rounded-lg flex items-center justify-center hover:bg-white/15 transition-colors text-white/70 hover:text-white ml-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Messages --}}
        <div id="assistant-messages"
             class="overflow-y-auto p-4 space-y-3"
             style="flex:1 1 0%; min-height:0; background:#f8faff; scroll-behavior:smooth">

            {{-- Message de bienvenue --}}
            <div class="flex gap-2.5 items-end">
                <div class="w-7 h-7 rounded-full flex-shrink-0 flex items-center justify-center"
                     style="background:linear-gradient(135deg,#254ab3,#00a36c)">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                    </svg>
                </div>
                <div class="bg-white rounded-2xl rounded-bl-sm px-4 py-3 text-sm text-gray-800 shadow-sm border border-gray-100 max-w-[85%] leading-relaxed">
                    Bonjour ! Je suis votre assistant pédagogique.<br><br>
                    Je peux vous aider à :<br>
                    • Corriger des TP/TD/DS<br>
                    • Générer des sujets d'exercices<br>
                    • Donner des conseils pédagogiques<br>
                    • Analyser les résultats de vos classes
                </div>
            </div>

            {{-- Quick chips --}}
            <div class="flex flex-wrap gap-1.5 pl-9" id="assistant-chips">
                @foreach([
                    ['label'=>'Corriger un TP SQL',           'msg'=>'corriger TD bases de données SQL'],
                    ['label'=>'Générer TP Algo',              'msg'=>'génère un TP algorithmique de tri'],
                    ['label'=>'Sujet TD Marketing',           'msg'=>'génère un TD marketing mix 4P'],
                    ['label'=>'Conseils pédagogiques',        'msg'=>'conseils pédagogiques améliorer cours'],
                    ['label'=>'Stats de mes classes',         'msg'=>'statistiques notes de mes modules'],
                    ['label'=>'TP Réseaux',                   'msg'=>'génère un TP réseaux adressage IP'],
                ] as $chip)
                <button onclick="assistantSend('{{ $chip['msg'] }}')"
                        class="chip text-xs font-semibold px-3 py-1.5 rounded-full border transition-colors bg-white hover:bg-blue-50 border-slate-200 hover:border-blue-300 text-slate-600 hover:text-blue-700">
                    {{ $chip['label'] }}
                </button>
                @endforeach
            </div>

            {{-- Dynamic messages --}}
            <template x-for="(msg, i) in messages" :key="i">
                <div class="flex w-full"
                     :class="msg.role === 'user' ? 'justify-end' : 'justify-start gap-2.5 items-end'">

                    {{-- Bot avatar --}}
                    <div x-show="msg.role === 'bot'"
                         class="w-7 h-7 rounded-full flex-shrink-0 flex items-center justify-center"
                         style="background:linear-gradient(135deg,#254ab3,#00a36c)">
                        <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                        </svg>
                    </div>

                    {{-- Bubble --}}
                    <div class="px-4 py-3 rounded-2xl text-sm max-w-[85%] leading-relaxed shadow-sm"
                         :class="msg.role === 'user'
                            ? 'text-white rounded-br-sm'
                            : 'bg-white border border-gray-100 text-gray-800 rounded-bl-sm'"
                         :style="msg.role === 'user' ? 'background:linear-gradient(135deg,#254ab3,#1c2f5e)' : ''"
                         x-html="msg.role === 'bot' ? formatMsg(msg.content) : escapeHtml(msg.content)">
                    </div>
                </div>
            </template>

            {{-- Loading --}}
            <div x-show="loading" class="flex gap-2.5 items-end">
                <div class="w-7 h-7 rounded-full flex-shrink-0 flex items-center justify-center"
                     style="background:linear-gradient(135deg,#254ab3,#00a36c)">
                    <svg class="w-3.5 h-3.5 text-white animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                </div>
                <div class="bg-white px-4 py-3 rounded-2xl rounded-bl-sm shadow-sm border border-gray-100 flex items-center gap-1">
                    <span class="w-1.5 h-1.5 bg-slate-400 rounded-full animate-bounce" style="animation-delay:0ms"></span>
                    <span class="w-1.5 h-1.5 bg-slate-400 rounded-full animate-bounce" style="animation-delay:150ms"></span>
                    <span class="w-1.5 h-1.5 bg-slate-400 rounded-full animate-bounce" style="animation-delay:300ms"></span>
                </div>
            </div>
        </div>

        {{-- Input --}}
        <div class="px-3 py-3 border-t border-gray-100 flex-shrink-0 bg-white">
            <form @submit.prevent="send()" class="flex items-end gap-2">
                <textarea x-model="input"
                          @keydown.enter.prevent="if(!$event.shiftKey) send()"
                          rows="1"
                          placeholder="Posez votre question ou décrivez le TP à corriger..."
                          class="flex-1 resize-none text-sm text-gray-800 bg-gray-50 border border-gray-200 rounded-xl px-3 py-2.5 outline-none focus:ring-2 focus:border-blue-400 transition-all placeholder-gray-400 max-h-24"
                          style="--tw-ring-color:rgba(37,74,179,.15)"
                          x-ref="textarea"
                          @input="$el.style.height='auto'; $el.style.height=$el.scrollHeight+'px'"></textarea>
                <button type="submit"
                        :disabled="!input.trim() || loading"
                        class="w-9 h-9 rounded-xl flex items-center justify-center text-white transition-all flex-shrink-0 disabled:opacity-40"
                        style="background:#254ab3">
                    <svg class="w-4 h-4 ml-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function assistantPro() {
    return {
        isOpen: false,
        messages: [],
        input: '',
        loading: false,
        unread: 0,
        winH: Math.min(window.innerHeight * 0.75, 600),

        toggle() {
            this.isOpen = !this.isOpen;
            if (this.isOpen) {
                this.unread = 0;
                // recalculate height on open
                this.winH = Math.min(window.innerHeight * 0.78, 620);
                this.$nextTick(() => this.scrollBottom());
            }
        },

        async send() {
            const msg = this.input.trim();
            if (!msg || this.loading) return;

            this.messages.push({ role: 'user', content: msg });
            this.input = '';
            this.loading = true;

            // Hide chips
            const chips = document.getElementById('assistant-chips');
            if (chips) chips.style.display = 'none';

            this.$nextTick(() => this.scrollBottom());

            try {
                const res = await fetch('{{ route("professeur.assistant.message") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ message: msg }),
                });
                const data = await res.json();
                this.messages.push({ role: 'bot', content: data.reply || 'Désolé, une erreur est survenue.' });
                if (!this.isOpen) this.unread++;
            } catch(e) {
                this.messages.push({ role: 'bot', content: 'Erreur de connexion. Veuillez réessayer.' });
            } finally {
                this.loading = false;
                this.$nextTick(() => this.scrollBottom());
            }
        },

        scrollBottom() {
            this.$nextTick(() => {
                const el = document.getElementById('assistant-messages');
                if (el) el.scrollTop = el.scrollHeight + 9999;
            });
        },

        escapeHtml(text) {
            return String(text)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/\n/g, '<br>');
        },

        formatMsg(text) {
            if (!text) return '';
            let h = String(text)
                .replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
            // Bold **text**
            h = h.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
            // Code `inline`
            h = h.replace(/`([^`]+)`/g, '<code style="background:#f0f4ff;color:#254ab3;padding:.1rem .3rem;border-radius:.25rem;font-size:.85em">$1</code>');
            // Horizontal rule
            h = h.replace(/---/g, '<hr style="border:none;border-top:1px solid #e8edf5;margin:.5rem 0">');
            // Bullet points
            h = h.replace(/^[•·]\s(.+)$/gm, '<span style="display:flex;gap:.4rem"><span style="color:#254ab3;flex-shrink:0">•</span><span>$1</span></span>');
            // Numbered
            h = h.replace(/^(\d+[\.\)]\d*)\s(.+)$/gm, '<span style="display:flex;gap:.4rem"><span style="color:#254ab3;font-weight:700;flex-shrink:0">$1</span><span>$2</span></span>');
            // Headers
            h = h.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
            // Newlines
            h = h.replace(/\n/g, '<br>');
            return h;
        }
    };
}

// Global helper for chip buttons
function assistantSend(msg) {
    const el = document.querySelector('[x-data*="assistantPro"]');
    if (!el) return;
    const comp = Alpine.$data(el);
    comp.input = msg;
    if (!comp.isOpen) comp.toggle();
    setTimeout(() => comp.send(), 100);
}
</script>
