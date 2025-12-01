@foreach($messages as $msg)
    @php
        // Cek apakah ini pesan saya
        $isMe = intval($msg->user_id) === intval($currentUserId);
        $senderName = $msg->user->name ?? 'User Tak Dikenal';
        
        // Cek apakah user yang login adalah Admin
        $isAdmin = Auth::user()->role === 'admin';
    @endphp

    <div class="flex w-full {{ $isMe ? 'justify-end' : 'justify-start' }} mb-4 group">
        
        <div class="relative max-w-[75%] rounded-2xl px-4 py-2 shadow-sm 
                    {{ $isMe ? 'bg-green-100 text-gray-800 rounded-tr-sm' : 'bg-white text-gray-800 border border-gray-200 rounded-tl-sm' }}">
            
            @if(!$isMe)
                <div class="flex items-center gap-2 mb-1">
                    <p class="text-[11px] font-bold text-orange-600 leading-tight">
                        {{ $senderName }}
                    </p>
                    @if($msg->user && $msg->user->role === 'admin')
                        <span class="bg-red-100 text-red-600 text-[9px] px-1 rounded border border-red-200 font-bold">ADMIN</span>
                    @endif
                </div>
            @endif
            
            @if($msg->file_type == 'image')
                <div class="mb-2 mt-1">
                    <a href="{{ asset('storage/' . $msg->file_path) }}" target="_blank">
                        <img src="{{ asset('storage/' . $msg->file_path) }}" alt="Foto" class="rounded-lg max-h-60 border border-gray-300 hover:opacity-90 transition">
                    </a>
                </div>
            @endif

            @if($msg->file_type == 'document')
                <div class="mb-2 mt-1">
                    <a href="{{ asset('storage/' . $msg->file_path) }}" download class="flex items-center gap-3 p-3 bg-white/80 rounded-lg border border-gray-300 hover:bg-gray-50 transition-colors">
                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600">
                            @if(Str::endsWith($msg->original_name, ['xls', 'xlsx']))
                                <i class="fa-solid fa-file-excel text-green-600"></i>
                            @elseif(Str::endsWith($msg->original_name, ['pdf']))
                                <i class="fa-solid fa-file-pdf text-red-600"></i>
                            @else
                                <i class="fa-solid fa-file"></i>
                            @endif
                        </div>
                        <div class="overflow-hidden text-left">
                            <p class="text-xs font-bold text-gray-700 truncate w-32">{{ $msg->original_name }}</p>
                            <p class="text-[10px] text-blue-500 font-medium">Klik unduh</p>
                        </div>
                    </a>
                </div>
            @endif

            @if($msg->message)
                <p class="text-sm leading-snug break-words whitespace-pre-wrap">{{ $msg->message }}</p>
            @endif
            
            <div class="flex items-center justify-end gap-2 mt-1 select-none">
                <span class="text-[10px] {{ $isMe ? 'text-green-700/60' : 'text-gray-400' }}">
                    {{ $msg->created_at->format('H:i') }}
                </span>

                @if($isMe || $isAdmin)
                    <button onclick="deleteMessage({{ $msg->id }})" 
                            class="ml-1 opacity-0 group-hover:opacity-100 transition-opacity text-red-400 hover:text-red-600 p-1 cursor-pointer"
                            title="{{ $isAdmin && !$isMe ? 'Hapus sebagai Admin' : 'Hapus Pesan' }}">
                        <i class="fa-solid fa-trash text-[10px]"></i>
                    </button>
                @endif
            </div>

        </div>
    </div>
@endforeach