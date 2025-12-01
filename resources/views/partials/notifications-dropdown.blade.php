@if(count($alerts) > 0)
    @foreach($alerts as $alert)
        @if($alert['tipe'] == 'danger' || $alert['tipe'] == 'success')
            <div class="px-4 py-3 hover:bg-gray-700 border-b border-gray-600 transition-colors">
                <div class="flex items-start gap-3">
                    <div class="flex-shrink-0 w-8 h-8 rounded-full flex items-center justify-center {{ $alert['tipe'] == 'danger' ? 'bg-red-500/20 text-red-400' : 'bg-green-500/20 text-green-400' }}">
                        @if($alert['tipe'] == 'danger')
                            <i class="fa-solid fa-triangle-exclamation text-xs"></i>
                        @else
                            <i class="fa-solid fa-check-circle text-xs"></i>
                        @endif
                    </div>
                    <div>
                        <p class="text-sm font-bold text-white">Alat #{{ $alert['alat'] }}</p>
                        <p class="text-xs text-gray-300">{{ $alert['pesan'] }}</p>
                        <p class="text-[10px] text-gray-500 mt-1">{{ $alert['waktu'] }}</p>
                    </div>
                </div>
            </div>
        @endif
    @endforeach
@else
    <div class="p-4 text-center text-gray-500 text-xs">
        <i class="fa-solid fa-check-circle text-2xl mb-2 text-green-500"></i>
        <p>Semua alat aman.</p>
    </div>
@endif
<input type="hidden" id="alert-count-val" value="{{ count($alerts) }}">