<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight hidden">{{ __('Community') }}</h2>
    </x-slot>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');
        body { background-color: #0F172A !important; color: #f8fafc !important; font-family: 'Plus Jakarta Sans', sans-serif; }
        
        /* Animasi Masuk (Slide Up Fade) */
        @keyframes slideUpFade {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .animate-entry { opacity: 0; animation: slideUpFade 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }

        /* Container Chat */
        .chat-wrapper {
            height: calc(100vh - 100px);
            background: #151e32;
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 24px;
            position: relative;
            overflow: hidden;
            display: flex; flex-direction: column;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        }

        /* Area Pesan */
        .chat-body {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            background-image: radial-gradient(#1e293b 1px, transparent 1px);
            background-size: 20px 20px;
        }

        /* Custom Scrollbar */
        .chat-body::-webkit-scrollbar { width: 5px; }
        .chat-body::-webkit-scrollbar-track { background: transparent; }
        .chat-body::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }

        /* Input Area Melayang */
        .input-area {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(10px);
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            padding: 15px 20px;
        }

        /* Input Field */
        .chat-input {
            background: #1e293b; border: 1px solid #334155; color: white;
            border-radius: 15px; padding: 12px 16px; width: 100%;
            transition: all 0.3s;
        }
        .chat-input:focus { border-color: #10B981; box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2); outline: none; }

        /* Tombol */
        .btn-send {
            background: linear-gradient(135deg, #10B981 0%, #059669 100%);
            border-radius: 12px; width: 48px; height: 48px;
            display: flex; align-items: center; justify-content: center;
            color: white; transition: transform 0.2s;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
        }
        .btn-send:hover { transform: scale(1.05); }
        .btn-send:active { transform: scale(0.95); }

        /* Skeleton Loading */
        .skeleton {
            background: linear-gradient(90deg, #1e293b 25%, #334155 50%, #1e293b 75%);
            background-size: 200% 100%; animation: shimmer 1.5s infinite;
            border-radius: 12px; height: 40px; margin-bottom: 10px;
        }
        @keyframes shimmer { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }
    </style>

    <div class="py-6 h-screen">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 h-full pb-20">
            
            <div class="chat-wrapper animate-entry">
                
                <div class="px-6 py-4 border-b border-gray-800 bg-[#0F172A]/90 backdrop-blur flex justify-between items-center z-10 animate-entry delay-100">
                    <div class="flex items-center gap-4">
                        <div class="relative">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-green-500 to-blue-600 flex items-center justify-center text-white text-lg shadow-lg">
                                <i class="fa-solid fa-users"></i>
                            </div>
                            <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-400 border-2 border-[#0F172A] rounded-full animate-pulse"></span>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg text-white">Komunitas Petani</h3>
                            <p class="text-xs text-green-400 flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Online
                            </p>
                        </div>
                    </div>
                    <div class="text-right hidden sm:block">
                        <p class="text-xs text-gray-400">Berbagi Tips & Solusi</p>
                        <p class="text-[10px] text-gray-600">HydroBot Community</p>
                    </div>
                </div>

                <div id="chat-box" class="chat-body scroll-smooth animate-entry delay-200">
                    <div class="w-1/2 p-3 skeleton"></div>
                    <div class="w-2/3 p-3 skeleton ml-auto"></div>
                    <div class="w-1/3 p-3 skeleton"></div>
                </div>

                <div class="input-area animate-entry delay-300">
                    <form id="chat-form" class="flex gap-3 items-end" enctype="multipart/form-data">
                        @csrf
                        
                        <label for="file-upload" class="cursor-pointer text-gray-400 hover:text-white p-3 rounded-xl hover:bg-white/10 transition">
                            <i class="fa-solid fa-paperclip text-xl"></i>
                            <input id="file-upload" type="file" name="attachment" class="hidden" onchange="previewFile()">
                        </label>

                        <div class="flex-1 relative">
                            <div id="file-preview" class="hidden absolute -top-12 left-0 bg-gray-800 text-white text-xs px-4 py-2 rounded-lg border border-gray-700 flex items-center gap-2 shadow-lg animate-bounce">
                                <i class="fa-solid fa-file text-green-400"></i>
                                <span id="file-name" class="max-w-[150px] truncate">file.jpg</span>
                                <button type="button" onclick="clearFile()" class="text-red-400 hover:text-red-300 ml-2"><i class="fa-solid fa-xmark"></i></button>
                            </div>

                            <input type="text" name="message" id="message-input" 
                                class="chat-input" placeholder="Ketik pesan Anda di sini..." autocomplete="off">
                        </div>
                        
                        <button type="submit" class="btn-send">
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
        const fileInput = document.getElementById('file-upload');
        const filePreview = document.getElementById('file-preview');
        const fileNameSpan = document.getElementById('file-name');

        // 1. LOAD MESSAGE
        async function fetchMessages() {
            try {
                const response = await fetch("{{ route('chat.messages') }}");
                const html = await response.text();
                
                const isUserAtBottom = chatBox.scrollHeight - chatBox.scrollTop <= chatBox.clientHeight + 150;

                chatBox.innerHTML = html;

                if (isUserAtBottom) {
                    chatBox.scrollTop = chatBox.scrollHeight;
                }
            } catch (error) { console.error('Chat error'); }
        }

        // 2. HANDLE FILE
        window.previewFile = function() {
            if (fileInput.files.length > 0) {
                fileNameSpan.textContent = fileInput.files[0].name;
                filePreview.classList.remove('hidden');
            }
        }
        window.clearFile = function() {
            fileInput.value = '';
            filePreview.classList.add('hidden');
        }

        // 3. KIRIM PESAN
        chatForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = new FormData(chatForm);
            if(!formData.get('message').trim() && fileInput.files.length === 0) return;

            const btn = chatForm.querySelector('button[type="submit"]');
            btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i>';
            btn.style.opacity = '0.7';

            try {
                await fetch("{{ route('chat.send') }}", {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': "{{ csrf_token() }}" },
                    body: formData
                });
                
                chatForm.reset();
                clearFile();
                await fetchMessages(); 
                chatBox.scrollTop = chatBox.scrollHeight;

            } catch (error) { alert('Gagal kirim.'); }
            finally {
                btn.innerHTML = '<i class="fa-solid fa-paper-plane"></i>';
                btn.style.opacity = '1';
                messageInput.focus();
            }
        });

        // 4. HAPUS PESAN
        window.deleteMessage = async function(id) {
            if(!confirm('Hapus pesan ini?')) return;
            try {
                await fetch(`/community-chat/delete/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}",
                        'Content-Type': 'application/json'
                    }
                });
                fetchMessages();
            } catch (e) { alert('Error'); }
        }

        fetchMessages();
        setInterval(fetchMessages, 2000);
    </script>
</x-app-layout>