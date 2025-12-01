@foreach($messages as $msg)
    @php
        // Pesan Saya = Jika BUKAN balasan admin
        // is_admin_reply: 0 -> Saya (True)
        // is_admin_reply: 1 -> Admin (False)
        $isMe = !$msg->is_admin_reply;
    @endphp

    <div class="flex w-full {{ $isMe ? 'justify-end' : 'justify-start' }} mb-4">
        
        <div class="relative max-w-[80%] rounded-2xl px-4 py-3 shadow-sm 
                    {{ $isMe ? 'bg-green-100 text-gray-800 rounded-tr-none' : 'bg-white border border-gray-200 text-gray-800 rounded-tl-none' }}">
            
            @if(!$isMe)
                <div class="flex items-center gap-2 mb-1">
                    <span class="bg-blue-100 text-blue-700 text-[10px] font-bold px-1.5 py-0.5 rounded">ADMIN SUPPORT</span>
                </div>
            @endif
            
            <p class="text-sm leading-relaxed">{{ $msg->message }}</p>
            
            <span class="text-[10px] {{ $isMe ? 'text-green-700/60' : 'text-gray-400' }} block text-right mt-1">
                {{ $msg->created_at->format('H:i') }}
            </span>
        </div>
    </div>
@endforeach