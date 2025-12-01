<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight hidden">{{ __('Trigger Parameter') }}</h2>
    </x-slot>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');
        body { background-color: #0F172A !important; color: #f8fafc !important; font-family: 'Plus Jakarta Sans', sans-serif; }
        
        .trigger-card {
            background: linear-gradient(145deg, rgba(30, 41, 59, 0.7), rgba(15, 23, 42, 0.9));
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            padding: 1.5rem;
            transition: all 0.3s ease;
        }
        
        .trigger-card:hover {
            border-color: rgba(255, 255, 255, 0.1);
            box-shadow: 0 10px 20px rgba(0,0,0,0.5);
        }
        
        .trigger-card.active {
            border: 1px solid rgba(16, 185, 129, 0.3);
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.1);
        }
        
        .trigger-card.idle {
            opacity: 0.6;
            border-style: dashed;
        }
        
        .input-dark {
            background-color: #0B1120;
            border: 1px solid #334155;
            color: white;
            border-radius: 12px;
            padding: 12px;
            width: 100%;
            outline: none;
            transition: all 0.2s;
        }
        
        .input-dark:focus {
            border-color: #10B981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
        }
        
        select.input-dark {
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%2394a3b8' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.5rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
            padding-right: 2.5rem;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #10B981 0%, #059669 100%);
            color: white;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            font-size: 0.875rem;
        }
        
        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(239, 68, 68, 0.3);
        }
        
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .badge-success {
            background: rgba(16, 185, 129, 0.2);
            color: #10B981;
        }
        
        .badge-danger {
            background: rgba(239, 68, 68, 0.2);
            color: #EF4444;
        }
        
        .badge-warning {
            background: rgba(245, 158, 11, 0.2);
            color: #F59E0B;
        }
        
        .parameter-info {
            background: rgba(15, 23, 42, 0.5);
            padding: 12px;
            border-radius: 8px;
            margin-top: 8px;
            font-size: 0.875rem;
        }
    </style>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-white mb-2">
                    <i class="fa-solid fa-sliders mr-3 text-green-500"></i>
                    Trigger Parameter
                </h1>
                <p class="text-gray-400">Pilih meja dan parameter yang ingin di-trigger untuk melebihi atau kurang dari range optimal</p>
            </div>
            
            <!-- Grid Devices -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                @for ($i = 1; $i <= 8; $i++)
                    @php
                        $device = $devices[$i] ?? null;
                        $batch = $device['batch'] ?? null;
                        $trigger = $device['trigger'] ?? null;
                        $ranges = $device['parameter_ranges'] ?? null;
                    @endphp
                    
                    <div class="trigger-card {{ $batch ? 'active' : 'idle' }}" id="device-card-{{ $i }}">
                        <div class="flex justify-between items-center mb-3">
                            <span class="bg-gray-700 text-white text-xs font-bold px-2 py-1 rounded">#{{ $i }}</span>
                            @if ($trigger)
                                <span class="badge badge-danger">
                                    <i class="fa-solid fa-bolt mr-1"></i> Trigger Aktif
                                </span>
                            @endif
                        </div>
                        
                        <h3 class="text-lg font-bold mb-2 {{ $batch ? 'text-white' : 'text-gray-500' }}">
                            {{ $batch ? $batch->jenis_tanaman : 'Tidak Aktif' }}
                        </h3>
                        
                        @if ($trigger)
                            <div class="parameter-info">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-gray-400">Parameter:</span>
                                    <span class="font-bold text-white uppercase">{{ $trigger->parameter }}</span>
                                </div>
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-gray-400">Tipe:</span>
                                    <span class="badge {{ $trigger->trigger_type === 'tinggi' ? 'badge-danger' : 'badge-warning' }}">
                                        {{ $trigger->trigger_type === 'tinggi' ? 'Tinggi' : 'Rendah' }}
                                    </span>
                                </div>
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-gray-400">Target:</span>
                                    <span class="font-bold text-white">{{ $trigger->target_value }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-400">Sisa:</span>
                                    <span class="font-bold text-green-400" id="remaining-{{ $i }}" data-expires="{{ $trigger->expires_at->timestamp }}">
                                        <span id="time-{{ $i }}">{{ max(0, now()->diffInSeconds($trigger->expires_at)) }}s</span>
                                    </span>
                                </div>
                                <button 
                                    onclick="cancelTrigger({{ $trigger->id }}, {{ $i }})"
                                    class="btn-danger w-full mt-3">
                                    <i class="fa-solid fa-times mr-1"></i> Batalkan
                                </button>
                            </div>
                        @elseif ($batch)
                            <button 
                                onclick="openTriggerModal({{ $i }})"
                                class="btn-primary w-full mt-3">
                                <i class="fa-solid fa-play mr-2"></i> Buat Trigger
                            </button>
                        @else
                            <p class="text-sm text-gray-500 text-center mt-3">Alat tidak aktif</p>
                        @endif
                    </div>
                @endfor
            </div>
        </div>
    </div>

    <!-- Modal Trigger -->
    <div id="triggerModal" class="modal-overlay hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
        <div class="bg-gray-800 rounded-2xl p-6 max-w-md w-full mx-4 transform transition-all">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold text-white">Buat Trigger Parameter</h2>
                <button onclick="closeTriggerModal()" class="text-gray-400 hover:text-white">
                    <i class="fa-solid fa-times text-xl"></i>
                </button>
            </div>
            
            <form id="triggerForm" onsubmit="submitTrigger(event)">
                <input type="hidden" id="trigger-tool-number" name="tool_number">
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-300 mb-2">Parameter</label>
                    <select name="parameter" id="trigger-parameter" class="input-dark" required>
                        <option value="">Pilih Parameter</option>
                        <option value="ph">pH Air</option>
                        <option value="tds">TDS</option>
                        <option value="suhu">Suhu</option>
                        <option value="level_air">Level Air (%)</option>
                        <option value="cahaya">Cahaya</option>
                    </select>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-300 mb-2">Tipe Trigger</label>
                    <select name="trigger_type" id="trigger-type" class="input-dark" required>
                        <option value="">Pilih Tipe</option>
                        <option value="tinggi">Tinggi (Melebihi Range Optimal)</option>
                        <option value="rendah">Rendah (Kurang dari Range Optimal)</option>
                    </select>
                    <p class="text-xs text-gray-400 mt-1">
                        <i class="fa-solid fa-info-circle mr-1"></i>
                        Trigger akan otomatis selesai dalam 1 menit dan parameter kembali ke range optimal
                    </p>
                </div>
                
                <div id="parameter-info" class="parameter-info mb-4 hidden">
                    <p class="text-xs text-gray-400 mb-1">Range Optimal:</p>
                    <p id="range-info" class="text-sm text-white font-mono"></p>
                </div>
                
                <div class="flex gap-3">
                    <button type="button" onclick="closeTriggerModal()" class="flex-1 px-4 py-3 bg-gray-700 text-white rounded-xl hover:bg-gray-600 transition">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 btn-primary">
                        <i class="fa-solid fa-play mr-2"></i> Aktifkan Trigger
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let currentDeviceNumber = null;
        let devicesData = @json($devices);
        
        function openTriggerModal(deviceNumber) {
            currentDeviceNumber = deviceNumber;
            const device = devicesData[deviceNumber];
            
            if (!device || !device.batch) {
                alert('Alat tidak aktif');
                return;
            }
            
            document.getElementById('trigger-tool-number').value = deviceNumber;
            document.getElementById('trigger-parameter').value = '';
            document.getElementById('trigger-type').value = '';
            document.getElementById('parameter-info').classList.add('hidden');
            
            // Update parameter info when parameter is selected
            document.getElementById('trigger-parameter').addEventListener('change', function() {
                updateParameterInfo();
            });
            
            document.getElementById('triggerModal').classList.remove('hidden');
        }
        
        function closeTriggerModal() {
            document.getElementById('triggerModal').classList.add('hidden');
        }
        
        function updateParameterInfo() {
            const deviceNumber = parseInt(document.getElementById('trigger-tool-number').value);
            const parameter = document.getElementById('trigger-parameter').value;
            const device = devicesData[deviceNumber];
            
            if (!device || !device.parameter_ranges || !parameter) {
                document.getElementById('parameter-info').classList.add('hidden');
                return;
            }
            
            const ranges = device.parameter_ranges[parameter];
            if (ranges) {
                document.getElementById('range-info').textContent = 
                    `Min: ${ranges.min} | Optimal: ${ranges.optimal} | Max: ${ranges.max}`;
                document.getElementById('parameter-info').classList.remove('hidden');
            } else {
                document.getElementById('parameter-info').classList.add('hidden');
            }
        }
        
        async function submitTrigger(event) {
            event.preventDefault();
            
            const formData = new FormData(event.target);
            const data = Object.fromEntries(formData);
            
            try {
                const response = await fetch('{{ route("parameter-trigger.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                
                if (result.status === 'success') {
                    alert(result.message);
                    closeTriggerModal();
                    location.reload();
                } else {
                    alert(result.message || 'Terjadi kesalahan');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat membuat trigger');
            }
        }
        
        async function cancelTrigger(triggerId, deviceNumber) {
            if (!confirm('Yakin ingin membatalkan trigger ini?')) {
                return;
            }
            
            try {
                const response = await fetch(`/parameter-trigger/${triggerId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                });
                
                const result = await response.json();
                
                if (result.status === 'success') {
                    alert(result.message);
                    location.reload();
                } else {
                    alert(result.message || 'Terjadi kesalahan');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat membatalkan trigger');
            }
        }
        
        // Update remaining time for active triggers
        function updateRemainingTimes() {
            // Loop melalui semua device (1-8)
            for (let i = 1; i <= 8; i++) {
                const timeElem = document.getElementById('time-' + i);
                const expiresElem = document.getElementById('remaining-' + i);
                
                if (expiresElem && timeElem) {
                    const expiresTimestamp = parseInt(expiresElem.getAttribute('data-expires')) || 0;
                    
                    if (expiresTimestamp > 0) {
                        const now = Math.floor(Date.now() / 1000);
                        const diff = Math.max(0, expiresTimestamp - now);
                        
                        if (diff > 0) {
                            const minutes = Math.floor(diff / 60);
                            const seconds = diff % 60;
                            if (minutes > 0) {
                                timeElem.textContent = minutes + 'm ' + String(seconds).padStart(2, '0') + 's';
                            } else {
                                timeElem.textContent = diff + 's';
                            }
                            timeElem.style.color = '#10B981'; // green-400
                        } else {
                            timeElem.textContent = 'Selesai';
                            timeElem.style.color = '#6B7280'; // gray-500
                        }
                    }
                }
            }
        }
        
        // Update every second with smoother timing
        setInterval(updateRemainingTimes, 1000);
        // Initial call
        updateRemainingTimes();
        
        // Auto reload halaman jika semua trigger selesai (setiap 5 detik cek sekali)
        setInterval(() => {
            let hasActiveTrigger = false;
            for (let i = 1; i <= 8; i++) {
                const expiresElem = document.getElementById('remaining-' + i);
                if (expiresElem) {
                    const expiresTimestamp = parseInt(expiresElem.getAttribute('data-expires')) || 0;
                    if (expiresTimestamp > 0) {
                        const now = Math.floor(Date.now() / 1000);
                        if (expiresTimestamp > now) {
                            hasActiveTrigger = true;
                            break;
                        }
                    }
                }
            }
            // Jika tidak ada trigger aktif, reload setelah 3 detik
            if (!hasActiveTrigger && document.querySelector('[data-expires]')) {
                setTimeout(() => {
                    location.reload();
                }, 3000);
            }
        }, 5000);
        
        // Close modal when clicking outside
        document.getElementById('triggerModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeTriggerModal();
            }
        });
    </script>
</x-app-layout>
