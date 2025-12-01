<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.inbox.index') }}" class="text-gray-400 hover:text-white transition">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <h2 class="font-semibold text-xl text-white leading-tight">
                Chat dengan {{ $targetUser->name }}
            </h2>
        </div>
    </x-slot>

    <div class="py-6 h-[calc(100vh-80px)] flex flex-col">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 w-full flex-1 flex flex-col">
            
            <div class="glass-card flex-1 flex flex-col relative overflow-hidden">
                
                <div class="px-6 py-4 border-b border-gray-700 bg-white/5 flex justify-between items-center">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-blue-500 to-purple-600 flex items-center justify-center text-white font-bold">
                            {{ substr($targetUser->name, 0, 1) }}
                        </div>
                        <div>
                            <h3 class="font-bold text-white text-sm">{{ $targetUser->name }}</h3>
                            <p class="text-xs text-gray-400">{{ $targetUser->email }}</p>
                        </div>
                    </div>
                </div>

                <div id="chat-box" class="flex-1 overflow-y-auto p-6 scroll-smooth bg-[#0B1120]">
                    <div class="text-center text-gray-500 mt-10 text-sm">Memuat riwayat chat...</div>
                </div>

                <div class="p-4 border-t border-gray-700 bg-[#0F172A]">
                    <form id="chat-form" class="flex gap-2 items-center">
                        @csrf
                        <input type="text" name="message" id="message-input" 
                            class="flex-1 rounded-xl border-gray-600 bg-gray-800 text-white focus:border-blue-500 focus:ring-blue-500 px-4 py-3 placeholder-gray-500"
                            placeholder="Ketik balasan Anda..." autocomplete="off">
                        
                        <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white rounded-xl w-12 h-12 flex items-center justify-center shadow-lg transition-transform active:scale-90">
                            <i class="fa-solid fa-paper-plane"></i>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <script>
        const chatBox = document.getElementById('chat-box');
        const chatForm = document.getElementById('chat-form');
        const messageInput = document.getElementById('message-input');
        const targetUserId = "{{ $targetUser->id }}";

        async function fetchMessages() {
            try {
                const response = await fetch(`/admin/inbox/${targetUserId}/messages`);
                const html = await response.text();
                
                const isUserReading = chatBox.scrollHeight - chatBox.scrollTop > chatBox.clientHeight + 100;
                chatBox.innerHTML = html;

                if (!isUserReading) chatBox.scrollTop = chatBox.scrollHeight;
            } catch (error) { console.error('Error chat'); }
        }

        chatForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const message = messageInput.value.trim();
            if(!message) return;

            // UI Loading
            const btn = chatForm.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';

            try {
                await fetch(`/admin/inbox/${targetUserId}/reply`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({ message: message })
                });
                
                messageInput.value = '';
                await fetchMessages();
                chatBox.scrollTop = chatBox.scrollHeight;

            } catch (error) {
                alert('Gagal mengirim pesan.');
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa-solid fa-paper-plane"></i>';
                messageInput.focus();
            }
        });

        fetchMessages();
        setInterval(fetchMessages, 3000);
    </script>
</x-app-layout>