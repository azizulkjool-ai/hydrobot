<div class="devices-grid">
    @php
        // Pastikan $activeTriggers ada, jika tidak set sebagai collection kosong
        $activeTriggers = $activeTriggers ?? collect();
    @endphp
    @for ($i = 1; $i <= 8; $i++)
        @php
            $batch = $batches[$i] ?? null;
            $isRunning = $batch ? true : false;
            
            // DATA SENSOR
            // Jika batch ada tapi belum ada data sensor, $sensor akan null (tampilkan "-")
            // Jika sudah ada data sensor (dari sistem simulation), tampilkan nilainya
            $sensor = $monitoringData[$i] ?? null;
            $hasSensorData = $sensor !== null;
            
            // Cek apakah ada trigger aktif untuk meja ini
            if (is_object($activeTriggers) && method_exists($activeTriggers, 'get')) {
                $trigger = $activeTriggers->get($i);
            } else {
                $trigger = $activeTriggers[$i] ?? null;
            }
            
            $usiaTanam = 0;
            if ($isRunning) {
                $usiaTanam = round(\Carbon\Carbon::parse($batch->tanggal_tanam)->startOfDay()->diffInDays(now()->startOfDay()));
            }
            
            // Mapping parameter untuk display
            $paramLabels = [
                'ph' => 'pH',
                'tds' => 'PPM',
                'suhu' => 'Suhu',
                'level_air' => 'Air',
                'cahaya' => 'Cahaya'
            ];
        @endphp

        <div class="device-card {{ $isRunning ? 'active' : 'idle' }}">
            <div class="flex justify-between items-center mb-4">
                <div class="flex items-center gap-2">
                    <span class="bg-gray-700 text-white text-xs font-bold px-2 py-1 rounded">#{{ $i }}</span>
                    <h3 class="text-lg font-bold {{ $isRunning ? 'text-white' : 'text-gray-500' }}">
                        {{ $isRunning ? $batch->jenis_tanaman : 'Siap Pakai' }}
                    </h3>
                </div>
                
                <div class="flex items-center gap-3">
                    <a href="{{ route('devices.detail', $i) }}" class="text-gray-400 hover:text-blue-400 transition p-1" title="Lihat Detail">
                        <i class="fa-regular fa-eye text-lg"></i>
                    </a>

                    <span class="relative flex h-3 w-3">
                        @if($isRunning)
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                        @else
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-gray-600"></span>
                        @endif
                    </span>
                </div>
            </div>

            @if ($isRunning)
                <div class="space-y-3">
                    <div class="flex justify-between text-xs text-gray-400 border-b border-gray-700 pb-2">
                        <span>Mulai: {{ \Carbon\Carbon::parse($batch->tanggal_tanam)->format('d M') }}</span>
                        <span class="text-green-400 font-bold">{{ $usiaTanam == 0 ? 'Hari ke-1' : $usiaTanam . ' Hari' }}</span>
                    </div>
                    
                    <div class="grid grid-cols-3 gap-2 text-center">
                        @php
                            $params = [
                                'ph' => ['color' => 'text-green-400', 'format' => '1', 'unit' => '', 'label' => 'pH'],
                                'tds' => ['color' => 'text-yellow-400', 'format' => '0', 'unit' => '', 'label' => 'PPM'],
                                'suhu' => ['color' => 'text-red-400', 'format' => '1', 'unit' => '°', 'label' => 'Suhu'],
                                'level_air' => ['color' => 'text-blue-400', 'format' => '0', 'unit' => '%', 'label' => 'Air'],
                                'cahaya' => ['color' => 'text-orange-400', 'format' => '0', 'unit' => '', 'label' => 'Cahaya (lm)', 'span' => 2]
                            ];
                        @endphp
                        
                        @foreach($params as $paramKey => $paramData)
                            @php
                                // Selalu gunakan nilai sensor aktual untuk display
                                if ($paramKey === 'cahaya') {
                                    // Handle cahaya khusus
                                    if ($hasSensorData && isset($sensor['cahaya'])) {
                                        $cahayaLumens = (($sensor['cahaya'] ?? 0) > 0 && ($sensor['cahaya'] ?? 0) <= 100) ? round(($sensor['cahaya'] ?? 0) * 100) : round($sensor['cahaya'] ?? 0);
                                        $displayValue = $cahayaLumens;
                                        $hasValue = true;
                                    } else {
                                        $displayValue = null;
                                        $hasValue = false;
                                    }
                                } else {
                                    $displayValue = $sensor[$paramKey] ?? null;
                                    $hasValue = $hasSensorData && $displayValue !== null;
                                }
                            @endphp
                            <div class="bg-white/5 p-1.5 rounded-lg border border-white/5 {{ isset($paramData['span']) ? 'col-span-' . $paramData['span'] : '' }}">
                                <div class="{{ $paramData['color'] }} font-bold text-sm">
                                    @if($hasValue)
                                        @if($paramData['format'] === '1')
                                            {{ number_format($displayValue, 1) }}{{ $paramData['unit'] }}
                                        @else
                                            {{ number_format($displayValue, 0) }}{{ $paramData['unit'] }}
                                        @endif
                                    @else
                                        <span class="text-gray-500">-</span>
                                    @endif
                                </div>
                                <div class="text-[9px] text-gray-500 uppercase">{{ $paramData['label'] }}</div>
                            </div>
                        @endforeach
                    </div>

                    <button onclick="openManageModal({{ $i }}, '{{ $batch->jenis_tanaman }}', '{{ route('plant-batches.update', $batch->id) }}')" 
                        class="w-full bg-gray-700 hover:bg-gray-600 text-white text-xs font-bold py-2.5 rounded-xl transition flex items-center justify-center gap-2 group border border-gray-500/30 mt-2">
                        <i class="fa-solid fa-gear"></i> KELOLA MEJA
                    </button>
                </div>
            @else
                <div class="flex flex-col items-center justify-center h-40 space-y-4">
                    <button onclick="openModal({{ $i }})" class="w-full bg-gradient-to-r from-green-600 to-green-500 hover:from-green-500 hover:to-green-400 text-white font-bold py-3 px-4 rounded-xl transition-all duration-300 flex items-center justify-center gap-2 shadow-lg shadow-green-500/20 hover:shadow-green-500/40 hover:scale-105">
                        <i class="fa-solid fa-seedling text-xl"></i>
                        <span>Mulai Tanam</span>
                    </button>
                </div>
            @endif
        </div>
    @endfor
</div>