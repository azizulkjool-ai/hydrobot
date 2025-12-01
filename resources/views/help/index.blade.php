<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight hidden">{{ __('Help Center') }}</h2>
    </x-slot>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');
        body { background-color: #0F172A !important; font-family: 'Plus Jakarta Sans', sans-serif; }

        /* Background Pattern */
        .bg-tech-pattern {
            background-color: #0F172A;
            background-image: radial-gradient(#1e293b 1px, transparent 1px);
            background-size: 24px 24px;
        }

        /* Animasi Masuk (Slide Up) */
        @keyframes slideUpFade {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .animate-entry { opacity: 0; animation: slideUpFade 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }

        /* Scrollbar Halus */
        .chat-scroll::-webkit-scrollbar { width: 6px; }
        .chat-scroll::-webkit-scrollbar-track { background: transparent; }
        .chat-scroll::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }
        .chat-scroll::-webkit-scrollbar-thumb:hover { background: #475569; }

        /* Glass Header */
        .glass-header {
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
    </style>

    <div class="py-6 h-[calc(100vh-80px)] flex flex-col bg-tech-pattern relative overflow-hidden">
        
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[600px] h-[400px] bg-green-600/10 rounded-full blur-[100px] pointer-events-none"></div>

        <div class="max-w-5xl mx-auto w-full flex-1 flex flex-col px-4 sm:px-6 lg:px-8 relative z-10">
            
            <div class="flex-1 flex flex-col bg-[#151e32]/80 border border-gray-700/50 rounded-3xl shadow-2xl overflow-hidden animate-entry">
                
                <div class="glass-header px-6 py-5 flex justify-between items-center z-20">
                    <div class="flex items-center gap-4">
                        <div class="relative">
                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-green-500 to-emerald-700 flex items-center justify-center text-white shadow-lg shadow-green-500/20 animate-entry delay-100">
                                <i class="fa-solid fa-headset text-xl"></i>
                            </div>
                            <span class="absolute -bottom-1 -right-1 w-3.5 h-3.5 bg-green-400 border-2 border-[#151e32] rounded-full animate-pulse"></span>
                        </div>
                        <div class="animate-entry delay-200">
                            <h3 class="font-bold text-lg text-white tracking-wide">Customer Support</h3>
                            <p class="text-xs text-gray-400">Online • Respons rata-rata 5 menit</p>
                        </div>
                    </div>
                    
                    <div class="hidden sm:flex items-center gap-2 bg-white/5 px-3 py-1.5 rounded-full border border-white/10 animate-entry delay-300">
                        <span class="w-2 h-2 rounded-full bg-green-500"></span>
                        <span class="text-xs font-medium text-gray-300">Connected</span>
                    </div>
                </div>

                <div id="chat-box" class="flex-1 overflow-y-auto p-6 space-y-4 chat-scroll bg-[#0B1120]/50">
                    <div class="flex flex-col items-center justify-center h-full text-gray-500 space-y-3 animate-pulse">
                        <i class="fa-solid fa-circle-notch fa-spin text-3xl text-green-500/50"></i>
                        <p class="text-sm font-medium">Menghubungkan ke server...</p>
                    </div>
                </div>

                <div class="p-5 bg-[#151e32] border-t border-gray-700/50 z-20">
                    <form id="chat-form" class="relative flex items-center gap-3 animate-entry delay-300">
                        @csrf
                        
                        <div class="flex-1 relative group">
                            <div class="absolute -inset-0.5 bg-gradient-to-r from-green-500 to-emerald-600 rounded-2xl opacity-20 group-hover:opacity-40 transition duration-500 blur"></div>
                            <input type="text" name="message" id="message-input" 
                                class="relative w-full bg-[#0F172A] border border-gray-700 text-white placeholder-gray-500 text-sm rounded-xl focus:ring-2 focus:ring-green-500/50 focus:border-green-500 block p-4 pr-12 transition-all"
                                placeholder="Ketik pesan kendala Anda di sini..." autocomplete="off">
                            
                            <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-white transition">
                                <i class="fa-solid fa-paperclip"></i>
                            </button>
                        </div>

                        <button type="submit" class="w-12 h-12 rounded-xl bg-gradient-to-br from-green-500 to-emerald-600 text-white flex items-center justify-center shadow-lg shadow-green-500/20 hover:scale-105 active:scale-95 transition-all duration-200 group">
                            <i class="fa-solid fa-paper-plane text-lg group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform"></i>
                        </button>
                    </form>
                    <p class="text-[10px] text-center text-gray-600 mt-3">
                        <i class="fa-solid fa-lock mr-1"></i> Pesan Anda terenkripsi end-to-end dan hanya dilihat oleh Admin.
                    </p>
                </div>

            </div>
        </div>
    </div>

    <script>
        const chatBox = document.getElementById('chat-box');
        const chatForm = document.getElementById('chat-form');
        const messageInput = document.getElementById('message-input');
        let isFirstLoad = true;

        // 1. FETCH MESSAGES (AJAX POLLING)
        async function fetchMessages() {
            try {
                const response = await fetch("{{ route('help.messages') }}");
                const html = await response.text();
                
                // Simpan posisi scroll sebelum update
                const scrollDiff = chatBox.scrollHeight - chatBox.scrollTop;
                const isAtBottom = scrollDiff <= chatBox.clientHeight + 100;

                chatBox.innerHTML = html;

                // Scroll ke bawah jika ini load pertama atau user sedang di bawah
                if (isFirstLoad || isAtBottom) {
                    chatBox.scrollTo({ top: chatBox.scrollHeight, behavior: isFirstLoad ? 'auto' : 'smooth' });
                    isFirstLoad = false;
                }
            } catch (error) { console.error('Connection error'); }
        }

        // 2. SEND MESSAGE
        chatForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const message = messageInput.value.trim();
            if(!message) return;

            // UI Feedback (Langsung kosongkan input biar cepet)
            const oldVal = messageInput.value;
            messageInput.value = '';
            messageInput.focus();

            // Tambah pesan sementara (Optimistic UI - Opsional, disini kita tunggu server aja biar aman)
            // Tapi kita kasih efek loading di tombol kirim kalau mau.
            
            try {
                await fetch("{{ route('help.store') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({ message: message })
                });
                
                await fetchMessages(); // Refresh chat
                chatBox.scrollTop = chatBox.scrollHeight; // Paksa scroll bawah

            } catch (error) {
                alert('Gagal mengirim pesan. Cek koneksi Anda.');
                messageInput.value = oldVal; // Kembalikan teks kalau gagal
            }
        });

        // Jalankan
        fetchMessages();
        setInterval(fetchMessages, 3000); // Update tiap 3 detik
    </script>
</x-app-layout>