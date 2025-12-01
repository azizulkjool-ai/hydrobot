@forelse($history as $item)
    <div class="p-4 border-b border-gray-700 hover:bg-white/5 transition group relative">
        
        <div class="flex justify-between items-start mb-1">
            <div>
                <p class="text-sm font-bold text-white group-hover:text-green-400 transition">{{ $item->jenis_tanaman }}</p>
                <p class="text-xs text-gray-500">Alat #{{ $item->tool_number }}</p>
            </div>
            
            <div class="flex items-center gap-2">
                <span class="text-[10px] bg-green-500/20 text-green-400 px-2 py-0.5 rounded border border-green-500/30">Selesai</span>
                
                <button onclick="deleteHarvest('{{ route('plant-batches.destroy', $item->id) }}')" 
                        class="text-gray-600 hover:text-red-500 transition opacity-0 group-hover:opacity-100" 
                        title="Hapus Riwayat">
                    <i class="fa-solid fa-trash text-xs"></i>
                </button>
            </div>
        </div>

        <div class="flex justify-between items-end mt-2">
            <div>
                <p class="text-[10px] text-gray-400">Panen:</p>
                <p class="text-xs text-gray-300">{{ $item->updated_at->format('d M Y') }}</p>
            </div>
            <div class="text-right">
                <p class="text-[10px] text-gray-400">Durasi:</p>
                <p class="text-xs text-gray-300">
                    {{ round(\Carbon\Carbon::parse($item->tanggal_tanam)->diffInDays($item->updated_at)) }} Hari
                </p>
            </div>
        </div>
    </div>
@empty
    <div class="text-center py-12 text-gray-500">
        <i class="fa-solid fa-basket-shopping text-3xl mb-2 opacity-50"></i>
        <p class="text-xs">Belum ada data panen.</p>
    </div>
@endforelse

<div class="p-4 text-xs flex justify-center">
    {{ $history->links('pagination::simple-tailwind') }}
</div>