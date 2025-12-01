@if(count($alerts) > 0)
    @foreach($alerts as $alert)
        @if($alert['tipe'] == 'danger' || $alert['tipe'] == 'success')
            <div class="p-3 mb-2 text-sm rounded-lg border flex justify-between items-start animate-fade-in-down {{ $alert['tipe'] == 'danger' ? 'text-white' : 'bg-green-100 text-green-800 border-green-200' }}" role="alert" style="{{ $alert['tipe'] == 'danger' ? 'background-color: #8B0000 !important; border-color: #6B0000 !important;' : 'background-color: #d1fae5 !important;' }}">
                <div class="flex items-start gap-2">
                    @if($alert['tipe'] == 'danger')
                        <i class="fa-solid fa-triangle-exclamation mt-1"></i>
                    @else
                        <i class="fa-solid fa-check-circle mt-1"></i>
                    @endif
                    <div>
                        <span class="font-bold block">Alat #{{ $alert['alat'] }}</span>
                        <span>{{ $alert['pesan'] }}</span>
                    </div>
                </div>

                <div class="text-xs font-mono px-2 py-1 rounded ml-2 whitespace-nowrap {{ $alert['tipe'] == 'danger' ? 'text-white' : 'bg-green-200 text-green-800' }}" style="{{ $alert['tipe'] == 'danger' ? 'background-color: #6B0000 !important;' : 'background-color: #a7f3d0 !important; color: #065f46 !important;' }}">
                    {{ $alert['waktu'] }}
                </div>
            </div>
        @endif
    @endforeach
@else
    <div class="text-center text-gray-400 py-12 flex flex-col items-center justify-center h-full">
        <div class="w-16 h-16 bg-green-500/20 rounded-full flex items-center justify-center mb-3">
            <i class="fa-solid fa-check text-green-400 text-2xl"></i>
        </div>
        <p class="font-medium text-gray-300">Semua sistem normal.</p>
        <p class="text-xs mt-1 text-gray-500">Update: {{ date('H:i:s') }}</p>
    </div>
@endif