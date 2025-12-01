<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight hidden">{{ __('Dashboard') }}</h2>
    </x-slot>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');
        body { background-color: #0F172A !important; color: #f8fafc !important; font-family: 'Plus Jakarta Sans', sans-serif; }
        .modern-card {
            background: linear-gradient(127.09deg, rgba(6, 11, 40, 0.94) 19.41%, rgba(10, 14, 35, 0.49) 76.65%);
            backdrop-filter: blur(20px); border-radius: 24px; border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); transition: all 0.3s ease;
        }
        .welcome-banner {
            background: linear-gradient(135deg, #064e3b 0%, #065f46 50%, #047857 100%);
            color: white !important; border-radius: 24px; position: relative; overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .device-card {
            background: linear-gradient(127.09deg, rgba(6, 11, 40, 0.94) 19.41%, rgba(10, 14, 35, 0.49) 76.65%);
            backdrop-filter: blur(20px); border-radius: 20px; border: 1px solid rgba(255, 255, 255, 0.08);
            padding: 1.5rem; transition: all 0.3s ease;
        }
        .device-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.5);
        }
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 12px;
            font-size: 0.875rem;
            font-weight: 600;
        }
        .status-optimal {
            background-color: rgba(16, 185, 129, 0.2);
            color: #10B981;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }
        .status-warning {
            background-color: rgba(220, 38, 38, 0.2);
            color: #DC2626;
            border: 1px solid rgba(220, 38, 38, 0.3);
        }
        .custom-scroll::-webkit-scrollbar { width: 4px; }
        .custom-scroll::-webkit-scrollbar-track { background: #1e293b; }
        .custom-scroll::-webkit-scrollbar-thumb { background: #475569; border-radius: 4px; }
        .sort-select {
            background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255,255,255,0.1);
            color: #94a3b8; font-size: 0.75rem; padding: 4px 8px; border-radius: 8px; outline: none; cursor: pointer;
        }
    </style>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            <div class="welcome-banner p-6 shadow-lg flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="relative z-10">
                    <h3 class="text-2xl font-bold mb-1 tracking-tight text-white">Halo, {{ Auth::user()->name }}! 👋</h3>
                    <p class="text-green-100 text-sm opacity-90">Data sensor diperbarui setiap 15 detik.</p>
                </div>
                <a href="{{ route('devices.index') }}" class="relative z-10 bg-white/10 backdrop-blur-md border border-white/20 text-white px-6 py-2 rounded-xl font-bold hover:bg-white/20 transition text-sm flex items-center gap-2">
                    <i class="fa-solid fa-layer-group"></i> Kelola Perangkat
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                
                <div class="lg:col-span-3 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @forelse($batchesData as $toolNumber => $data)
                            @php
                                $batch = $data['batch'];
                                $sensor = $data['sensor'];
                                $mlPredictions = $data['ml_predictions'];
                                $hasOutOfRange = $data['has_out_of_range'];
                                $parameterRanges = $data['parameter_ranges'];
                                
                                $usiaTanam = round(\Carbon\Carbon::parse($batch->tanggal_tanam)->startOfDay()->diffInDays(now()->startOfDay()));
                            @endphp
                            
                            <div class="device-card">
                                <div class="mb-4">
                                    <div>
                                        <div class="flex items-center gap-2 mb-2">
                                            <span class="bg-gray-700 text-white text-xs font-bold px-2 py-1 rounded">#{{ $toolNumber }}</span>
                                            <h3 class="text-lg font-bold text-white">{{ $batch->jenis_tanaman }}</h3>
                                        </div>
                                        <div class="flex items-center gap-2 text-xs text-gray-400">
                                            <span>Meja: {{ \Carbon\Carbon::parse($batch->tanggal_tanam)->format('d M') }}</span>
                                            <span class="px-2 py-0.5 rounded {{ $hasOutOfRange ? 'bg-red-500/20 text-red-400' : 'bg-green-500/20 text-green-400' }}">
                                                Hari ke-{{ $usiaTanam == 0 ? 1 : $usiaTanam }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                
                                @if($hasOutOfRange)
                                    <div class="status-badge status-warning mb-4 w-full justify-center">
                                        <i class="fa-solid fa-triangle-exclamation"></i>
                                        <span>▲ Ada parameter di luar range</span>
                                    </div>
                                @else
                                    <div class="status-badge status-optimal mb-4 w-full justify-center">
                                        <i class="fa-solid fa-check"></i>
                                        <span>✓ Semua parameter optimal</span>
                                    </div>
                                @endif
                                
                                @if($sensor)
                                    <div class="space-y-3 mb-4">
                                        <button 
                                            onclick="loadMLPrediction({{ $toolNumber }}, this)" 
                                            class="w-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold py-2 rounded-lg transition flex items-center justify-center gap-2"
                                            id="ml-btn-{{ $toolNumber }}">
                                            <i class="fa-solid fa-brain"></i> Perbandingan Data Real & Prediksi
                                        </button>
                                        
                                        <div id="ml-result-{{ $toolNumber }}" class="hidden">
                                            <h4 class="text-xs font-bold text-gray-400 uppercase mb-2">AI Prediksi ML vs Real</h4>
                                            
                                            <!-- pH Comparison -->
                                            <div class="bg-white/5 rounded-lg p-3 border border-white/5 mb-2">
                                                <div class="text-xs text-gray-400 mb-2">pH</div>
                                                <div class="flex justify-between items-center mb-1">
                                                    <span class="text-sm text-gray-300">Real:</span>
                                                    <span class="text-sm font-bold text-white" id="ph-real-{{ $toolNumber }}">{{ number_format($sensor['ph'], 2) }}</span>
                                                </div>
                                                <div class="flex justify-between items-center mb-1">
                                                    <span class="text-sm text-gray-300">Prediksi:</span>
                                                    <span class="text-sm font-bold text-white" id="ph-pred-{{ $toolNumber }}">-</span>
                                                </div>
                                                <div class="flex justify-between items-center pt-2 border-t border-white/5">
                                                    <span class="text-xs text-gray-400">Delta:</span>
                                                    <span class="text-xs font-bold" id="ph-delta-{{ $toolNumber }}">-</span>
                                                </div>
                                            </div>
                                            
                                            <!-- TDS Comparison -->
                                            <div class="bg-white/5 rounded-lg p-3 border border-white/5">
                                                <div class="text-xs text-gray-400 mb-2">TDS (ppm)</div>
                                                <div class="flex justify-between items-center mb-1">
                                                    <span class="text-sm text-gray-300">Real:</span>
                                                    <span class="text-sm font-bold text-white" id="tds-real-{{ $toolNumber }}">{{ number_format($sensor['tds'], 0) }}</span>
                                                </div>
                                                <div class="flex justify-between items-center mb-1">
                                                    <span class="text-sm text-gray-300">Prediksi:</span>
                                                    <span class="text-sm font-bold text-white" id="tds-pred-{{ $toolNumber }}">-</span>
                                                </div>
                                                <div class="flex justify-between items-center pt-2 border-t border-white/5">
                                                    <span class="text-xs text-gray-400">Delta:</span>
                                                    <span class="text-xs font-bold" id="tds-delta-{{ $toolNumber }}">-</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="text-center text-gray-500 text-sm py-4">
                                        Menunggu data sensor...
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="lg:col-span-3 text-center text-gray-400 py-12">
                                <i class="fa-solid fa-seedling text-4xl mb-4"></i>
                                <p>Tidak ada perangkat aktif. Mulai tanam untuk melihat data.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="lg:col-span-1 flex flex-col gap-6">
                    <div class="modern-card h-full">
                        <div class="p-5 border-b border-gray-700 flex flex-col gap-3">
                            <div class="flex justify-between items-center">
                                <h3 class="text-sm font-bold text-gray-300 uppercase"><i class="fa-solid fa-clock-rotate-left text-gray-400"></i> Riwayat Panen</h3>
                                <a href="{{ route('export.data') }}" class="text-[10px] bg-gray-700 hover:bg-green-600 text-white px-2 py-1 rounded transition" title="Export">
                                    <i class="fa-solid fa-download"></i>
                                </a>
                            </div>
                            <select id="harvestSort" onchange="fetchHarvestHistory()" class="sort-select w-full">
                                <option value="terbaru">Terbaru</option>
                                <option value="terlama">Terlama</option>
                            </select>
                        </div>
                        <div id="harvest-list-body" class="overflow-y-auto flex-1 custom-scroll max-h-[600px]">
                            @include('partials.harvest-history', ['history' => $harvestHistory])
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Sorting History
        async function fetchHarvestHistory() {
            try {
                const sort = document.getElementById('harvestSort').value;
                const response = await fetch(`{{ route('dashboard.harvest-history') }}?sort=${sort}`);
                const html = await response.text();
                document.getElementById('harvest-list-body').innerHTML = html;
            } catch (e) {
                console.error('Error fetching harvest history:', e);
            }
        }

        // Load ML Prediction via AJAX
        async function loadMLPrediction(toolNumber, button) {
            const resultDiv = document.getElementById(`ml-result-${toolNumber}`);
            const btn = button;
            
            // Disable button dan show loading
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Memproses...';
            
            try {
                const response = await fetch(`/dashboard/ml-prediction/${toolNumber}`);
                const data = await response.json();
                
                if (data.success) {
                    // Update pH
                    const phReal = parseFloat(document.getElementById(`ph-real-${toolNumber}`).textContent);
                    const phPred = data.predictions.ph;
                    const phDelta = phReal - phPred;
                    
                    document.getElementById(`ph-pred-${toolNumber}`).textContent = phPred.toFixed(2);
                    const phDeltaEl = document.getElementById(`ph-delta-${toolNumber}`);
                    phDeltaEl.textContent = (phDelta >= 0 ? '▲' : '▼') + ' ' + Math.abs(phDelta).toFixed(2);
                    phDeltaEl.className = `text-xs font-bold ${phDelta >= 0 ? 'text-green-400' : 'text-red-400'}`;
                    
                    // Update TDS
                    const tdsReal = parseFloat(document.getElementById(`tds-real-${toolNumber}`).textContent);
                    const tdsPred = data.predictions.tds;
                    const tdsDelta = tdsReal - tdsPred;
                    
                    document.getElementById(`tds-pred-${toolNumber}`).textContent = Math.round(tdsPred);
                    const tdsDeltaEl = document.getElementById(`tds-delta-${toolNumber}`);
                    tdsDeltaEl.textContent = (tdsDelta >= 0 ? '▲' : '▼') + ' ' + Math.abs(tdsDelta);
                    tdsDeltaEl.className = `text-xs font-bold ${tdsDelta >= 0 ? 'text-green-400' : 'text-red-400'}`;
                    
                    // Show result
                    resultDiv.classList.remove('hidden');
                    
                    // Hide button
                    btn.style.display = 'none';
                } else {
                    alert('Gagal mendapatkan prediksi: ' + (data.message || 'Unknown error'));
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fa-solid fa-brain"></i> Perbandingan Data Real & Prediksi';
                }
            } catch (e) {
                console.error('Error loading ML prediction:', e);
                alert('Error: ' + e.message);
                btn.disabled = false;
                btn.innerHTML = '<i class="fa-solid fa-brain"></i> Perbandingan Data Real & Prediksi';
            }
        }
    </script>
</x-app-layout>
