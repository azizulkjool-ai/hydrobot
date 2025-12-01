@foreach($messages as $msg)
    @php
        // Pesan Saya (Admin) = Jika is_admin_reply TRUE
        $isMe = $msg->is_admin_reply;
        
        // Nama Petani (Ambil dari variabel $targetUser yang dikirim controller)
        $petaniName = $targetUser->name ?? 'Petani';
    @endphp

    <div class="flex w-full {{ $isMe ? 'justify-end' : 'justify-start' }} mb-4">
        
        <div class="relative max-w-[80%] rounded-2xl px-4 py-3 shadow-sm 
                    {{ $isMe ? 'bg-blue-600 text-white rounded-tr-none' : 'bg-gray-700 text-gray-200 border border-gray-600 rounded-tl-none' }}">
            
            @if(!$isMe)
                <p class="text-[11px] font-bold text-green-400 mb-1">{{ $petaniName }}</p>
            @endif
            
            <p class="text-sm leading-relaxed">{{ $msg->message }}</p>
            
            <span class="text-[10px] {{ $isMe ? 'text-blue-200' : 'text-gray-400' }} block text-right mt-1">
                {{ $msg->created_at->format('H:i') }}
            </span>
        </div>
    </div>
@endforeach