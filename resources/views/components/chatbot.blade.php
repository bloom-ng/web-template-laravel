<div x-data="{ open: false, messages: [] }" class="fixed bottom-8 right-8 z-50">
    <!-- Chat Button -->
    <button 
        @click="open = !open" 
        class="bg-slate-900 hover:bg-slate-700 text-white w-14 h-14 rounded-full flex items-center justify-center shadow-lg transition-transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-900"
    >
        <svg x-show="!open" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
        </svg>
        <svg x-show="open" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>

    <!-- Chat Window -->
    <div 
        x-show="open" 
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 scale-95"
        class="absolute bottom-20 right-0 w-80 sm:w-96 bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden"
        x-cloak
    >
        <!-- Header -->
        <div class="bg-slate-900 p-4 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-pink-500 to-violet-600 flex items-center justify-center text-white text-xs font-bold">
                    BM
                </div>
                <div>
                    <h3 class="text-white font-medium text-sm">Bloom Assistant</h3>
                    <p class="text-slate-400 text-xs">Online</p>
                </div>
            </div>
        </div>

        <!-- Messages Area -->
        <div class="h-80 overflow-y-auto p-4 bg-slate-50 space-y-4">
            <!-- Welcome Message -->
            <div class="flex items-start">
                <div class="bg-white border border-slate-200 rounded-2xl rounded-tl-none p-3 text-sm text-slate-700 shadow-sm max-w-[85%]">
                    Hello! I'm the Bloom Media assistant. How can I help you build your next project?
                </div>
            </div>
            
            <!-- User Messages (Dynamic) -->
            <template x-for="(msg, index) in messages" :key="index">
                <div class="flex" :class="msg.isUser ? 'justify-end' : 'justify-start'">
                    <div 
                        :class="msg.isUser ? 'bg-slate-900 text-white rounded-tr-none' : 'bg-white border border-slate-200 text-slate-700 rounded-tl-none'"
                        class="rounded-2xl p-3 text-sm shadow-sm max-w-[85%]" 
                        x-text="msg.text"
                    ></div>
                </div>
            </template>
        </div>

        <!-- Input Area -->
        <div class="p-4 bg-white border-t border-slate-100">
            <form @submit.prevent="if($refs.input.value.trim()){ messages.push({text: $refs.input.value, isUser: true}); $refs.input.value = ''; setTimeout(() => { messages.push({text: 'Thanks for your message! This is a demo chatbot.', isUser: false}) }, 1000) }">
                <div class="flex items-center space-x-2">
                    <input 
                        x-ref="input"
                        type="text" 
                        placeholder="Type a message..." 
                        class="flex-1 bg-slate-50 border-0 rounded-full px-4 py-2 text-sm focus:ring-2 focus:ring-pink-500 placeholder-slate-400"
                    >
                    <button type="submit" class="p-2 text-pink-600 hover:text-pink-700 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" />
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
