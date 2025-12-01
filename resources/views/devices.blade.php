<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight hidden">{{ __('Devices') }}</h2>
    </x-slot>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');
        body { background-color: #0F172A !important; color: #f8fafc !important; font-family: 'Plus Jakarta Sans', sans-serif; }
        
        /* Grid Layout */
        .devices-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem; }

        /* Kartu Alat */
        .device-card {
            background: linear-gradient(145deg, rgba(30, 41, 59, 0.7), rgba(15, 23, 42, 0.9));
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 20px; padding: 1.5rem; position: relative; overflow: hidden;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .device-card:hover { transform: translateY(-5px); border-color: rgba(255, 255, 255, 0.1); box-shadow: 0 10px 20px rgba(0,0,0,0.5); }
        
        /* Active State */
        .device-card.active { border: 1px solid rgba(16, 185, 129, 0.3); box-shadow: 0 0 20px rgba(16, 185, 129, 0.05); }
        .device-card.active::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 3px; background: #10B981; }

        /* Idle State */
        .device-card.idle { opacity: 0.7; border-style: dashed; }
        .device-card.idle:hover { opacity: 1; border-style: solid; border-color: #64748b; }

        /* Tombol Power */
        .btn-power {
            background: #334155; color: #94a3b8; width: 60px; height: 60px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center; font-size: 1.5rem;
            transition: all 0.3s ease; box-shadow: 0 4px 6px rgba(0,0,0,0.3); cursor: pointer;
        }
        .device-card.idle:hover .btn-power { background: #10B981; color: white; box-shadow: 0 0 20px rgba(16, 185, 129, 0.6); transform: scale(1.1); }

        /* Modal & Input */
        .modal-overlay { transition: opacity 0.3s ease; }
        .modal-overlay.hidden { pointer-events: none; opacity: 0; }
        .modal-overlay:not(.hidden) { pointer-events: auto; opacity: 1; }

        .input-dark {
            background-color: #0B1120; border: 1px solid #334155; color: white;
            border-radius: 12px; padding: 12px; width: 100%; outline: none; transition: all 0.2s;
        }
        .input-dark:focus { border-color: #10B981; box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2); }
        select.input-dark {
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%2394a3b8' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.5rem center; background-repeat: no-repeat; background-size: 1.5em 1.5em;
        }

        /* Slider untuk Growlight */
        .slider-orange::-webkit-slider-thumb {
            appearance: none;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #f97316;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }
        .slider-orange::-moz-range-thumb {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #f97316;
            cursor: pointer;
            border: none;
            box-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }

        /* Toggle Switch Styling */
        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 44px;
            height: 24px;
        }
        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #475569;
            transition: 0.3s;
            border-radius: 24px;
        }
        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: 0.3s;
            border-radius: 50%;
        }
        input:checked + .toggle-slider {
            background-color: #10B981;
        }
        input:checked + .toggle-slider:before {
            transform: translateX(20px);
        }
        .toggle-slider:hover {
            background-color: #64748b;
        }
        input:checked + .toggle-slider:hover {
            background-color: #059669;
        }
    </style>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-white">Daftar Perangkat</h1>
                    <p class="text-gray-400 text-sm">Kelola 8 slot hidroponik Anda.</p>
                </div>
                <div class="flex items-center gap-2 px-4 py-2 bg-green-500/10 border border-green-500/20 rounded-full text-green-400 text-xs font-bold animate-pulse">
                    <span class="w-2 h-2 rounded-full bg-green-500"></span> SYSTEM LIVE
                </div>
            </div>

            <div id="grid-container">
                @include('partials.dashboard-grid', ['batches' => $activeBatches, 'monitoringData' => $monitoringData])
            </div>
        </div>
    </div>

    <div id="globalModal" class="fixed inset-0 z-50 flex items-center justify-center hidden modal-overlay">
        <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" onclick="closeModal()"></div>
        <div class="relative bg-[#1e293b] border border-gray-700 rounded-2xl shadow-2xl w-full max-w-md p-6 transform transition-all scale-100">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-white flex items-center gap-2">
                    <i class="fa-solid fa-seedling text-green-400"></i> <span id="modalTitle">Mulai Tanam</span>
                </h3>
                <button onclick="closeModal()" class="text-gray-400 hover:text-white"><i class="fa-solid fa-xmark text-xl"></i></button>
            </div>
            <form id="plantForm" action="{{ route('plant-batches.store') }}" method="POST" onsubmit="submitForm(event)">
                @csrf
                <input type="hidden" name="tool_number" id="modalToolNumber">
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Pilih Tanaman</label>
                        <select name="jenis_tanaman" class="input-dark">
                            <option value="Selada">🥬 Selada (±45 hari)</option>
                            <option value="Pakcoy">🥬 Pakcoy (±40 hari)</option>
                            <option value="Bayam">🍃 Bayam (±30 hari)</option>
                            <option value="Kangkung">🌿 Kangkung (±25 hari)</option>
                            <option value="Mint">🌱 Mint (±60 hari)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Tanggal Tanam</label>
                        <input type="date" name="tanggal_tanam" class="input-dark" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>
                
                <!-- Progress Bar (Hidden by default) -->
                <div id="progressContainer" class="mt-6 hidden">
                    <div class="mb-2 flex justify-between items-center">
                        <span id="progressStatus" class="text-xs font-medium text-gray-400">Menyiapkan bibit hidroponik...</span>
                        <span id="progressPercent" class="text-xs font-bold text-green-400">0%</span>
                    </div>
                    <div class="w-full bg-gray-700 rounded-full h-2.5 overflow-hidden">
                        <div id="progressBar" class="bg-gradient-to-r from-green-500 to-green-400 h-2.5 rounded-full transition-all duration-300 ease-out" style="width: 0%"></div>
                    </div>
                </div>
                
                <div class="mt-8 flex gap-3">
                    <button type="button" onclick="closeModal()" class="flex-1 px-4 py-3 bg-gray-700 hover:bg-gray-600 text-white rounded-xl font-bold transition">Batal</button>
                    <button type="submit" id="btnSave" class="flex-1 px-4 py-3 bg-green-600 hover:bg-green-500 text-white rounded-xl font-bold shadow-lg shadow-green-500/20 transition">
                        <i class="fa-solid fa-seedling mr-2"></i> Tanam
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="manageModal" class="fixed inset-0 z-50 flex items-center justify-center hidden modal-overlay">
        <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" onclick="closeManageModal()"></div>
        <div class="relative bg-[#1e293b] border border-gray-600 rounded-2xl shadow-2xl w-full max-w-sm p-6 transform transition-all scale-100">
            
            <div class="flex justify-between items-center mb-6 border-b border-gray-700 pb-4">
                <h3 class="text-lg font-bold text-white">Kelola Meja Air <span id="manageToolNum"></span></h3>
                <button onclick="closeManageModal()" class="text-gray-400 hover:text-white"><i class="fa-solid fa-xmark text-lg"></i></button>
            </div>

            <div class="space-y-3">
                
                <a id="btnDetailLink" href="#" class="block w-full bg-white text-gray-800 font-bold py-3 px-4 rounded-xl text-center hover:bg-gray-200 transition shadow-md no-underline">
                <i class="fa-solid fa-chart-line mr-2"></i> Lihat Data Secara Detail
                </a>

                <a id="btnSensorHistoryLink" href="#" class="block w-full bg-white text-gray-800 font-bold py-3 px-4 rounded-xl text-center hover:bg-gray-200 transition shadow-md no-underline">
                    <i class="fa-solid fa-clock-rotate-left mr-2"></i> Riwayat Data Sensor Meja
                </a>

                <button id="btnManualControl" onclick="openManualControlModal()" class="block w-full bg-white text-gray-800 font-bold py-3 px-4 rounded-xl text-center hover:bg-gray-200 transition shadow-md">
                    <i class="fa-solid fa-sliders mr-2"></i> Kontrol Manual Aktuator
                </button>

                <button id="btnTriggerHarvest" class="block w-full bg-white text-gray-800 font-bold py-3 px-4 rounded-xl text-center hover:bg-gray-200 transition shadow-md">
                    <i class="fa-solid fa-seedling mr-2"></i> Panen
                </button>
            </div>

        </div>
    </div>

    <div id="harvestModal" class="fixed inset-0 z-50 flex items-center justify-center hidden modal-overlay">
        <div class="absolute inset-0 bg-black/90 backdrop-blur-sm" onclick="closeHarvestModal()"></div>
        <div class="relative bg-[#1e293b] border border-orange-500/30 rounded-2xl shadow-2xl w-full max-w-md p-6 transform transition-all scale-100 text-center">
            
            <div class="w-20 h-20 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg shadow-green-500/30">
                <i class="fa-solid fa-seedling text-3xl text-white"></i>
            </div>

            <h3 class="text-2xl font-bold text-white mb-2">Panen Sekarang?</h3>
            <p class="text-gray-400 mb-6">
                Anda akan memanen <strong id="harvestPlantName" class="text-green-400">Tanaman</strong> dari Alat #<span id="harvestToolNum">X</span>.<br>
                Data ini akan dipindahkan ke Riwayat Panen.
            </p>

            <form id="harvestForm" method="POST" onsubmit="submitForm(event)">
                @csrf
                @method('PUT')
                <input type="hidden" name="status" value="selesai">
                
                <!-- Opsi Export Data -->
                <div class="bg-gray-800/50 rounded-xl p-4 border border-gray-700 mb-6 text-left">
                    <label class="block text-sm font-bold text-white mb-3">
                        <i class="fa-solid fa-download mr-2 text-gray-400"></i> Export Data Sensor (Opsional)
                    </label>
                    <div class="space-y-2">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="export_format[]" value="csv" class="w-4 h-4 text-green-600 bg-gray-700 border-gray-600 rounded focus:ring-green-500">
                            <span class="ml-2 text-sm text-gray-300">Export CSV</span>
                        </label>
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="export_format[]" value="excel" class="w-4 h-4 text-green-600 bg-gray-700 border-gray-600 rounded focus:ring-green-500">
                            <span class="ml-2 text-sm text-gray-300">Export Excel</span>
                        </label>
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="export_format[]" value="pdf" class="w-4 h-4 text-red-600 bg-gray-700 border-gray-600 rounded focus:ring-red-500">
                            <span class="ml-2 text-sm text-gray-300">Export PDF</span>
                        </label>
                    </div>
                </div>
                
                <!-- Progress Bar (Hidden by default) -->
                <div id="harvestProgressContainer" class="mb-6 hidden">
                    <div class="mb-2 flex justify-between items-center">
                        <span id="harvestProgressStatus" class="text-xs font-medium text-gray-400">Menyiapkan proses panen...</span>
                        <span id="harvestProgressPercent" class="text-xs font-bold text-orange-400">0%</span>
                    </div>
                    <div class="w-full bg-gray-700 rounded-full h-2.5 overflow-hidden">
                        <div id="harvestProgressBar" class="bg-gradient-to-r from-orange-500 to-orange-400 h-2.5 rounded-full transition-all duration-300 ease-out" style="width: 0%"></div>
                    </div>
                </div>
                
                <div class="flex gap-3">
                    <button type="button" onclick="closeHarvestModal()" class="flex-1 px-4 py-3 bg-gray-700 hover:bg-gray-600 text-white rounded-xl font-bold transition">
                        Batal
                    </button>
                    <button type="submit" id="btnHarvest" class="flex-1 px-4 py-3 bg-gradient-to-r from-orange-600 to-orange-500 hover:from-orange-500 hover:to-orange-400 text-white rounded-xl font-bold shadow-lg shadow-orange-500/20 transition">
                        <i class="fa-solid fa-check mr-2"></i> Ya, Panen!
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Kontrol Manual Aktuator -->
    <div id="manualControlModal" class="fixed inset-0 z-50 flex items-start justify-center hidden modal-overlay overflow-y-auto py-8">
        <div class="fixed inset-0 bg-black/80 backdrop-blur-sm" onclick="closeManualControlModal()"></div>
        <div class="relative bg-[#1e293b] border border-gray-700 rounded-2xl shadow-2xl w-full max-w-2xl p-6 transform transition-all scale-100 my-8 max-h-[calc(100vh-4rem)] overflow-y-auto">
            <div class="flex justify-between items-center mb-6 border-b border-gray-700 pb-4">
                <h3 class="text-xl font-bold text-white flex items-center gap-2">
                    <i class="fa-solid fa-sliders text-blue-400"></i> Kontrol Manual Aktuator - Meja Air <span id="manualControlToolNum"></span>
                </h3>
                <button onclick="closeManualControlModal()" class="text-gray-400 hover:text-white"><i class="fa-solid fa-xmark text-xl"></i></button>
            </div>

            <form id="manualControlForm" onsubmit="submitManualControl(event)">
                <input type="hidden" name="tool_number" id="manualControlToolNumber">
                
                <div class="space-y-6">
                    <!-- Pompa pH Up -->
                    <div class="bg-gray-800/50 rounded-xl p-4 border border-gray-700">
                        <div class="flex items-center justify-between mb-3">
                            <label class="text-white font-bold flex items-center gap-2">
                                <i class="fa-solid fa-arrow-up text-green-400"></i> Pompa pH Up
                            </label>
                            <label class="toggle-switch">
                                <input type="checkbox" name="ph_up_enabled" id="phUpToggle" onchange="togglePumpControl('phUp')">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        <div id="phUpControl" class="hidden">
                            <label class="block text-sm text-gray-400 mb-2">Jumlah Volume (mL) yang ingin ditambahkan</label>
                            <input type="number" name="ph_up_volume" min="1" max="1000" value="10" class="input-dark" placeholder="Masukkan volume dalam mL">
                        </div>
                    </div>

                    <!-- Pompa pH Down -->
                    <div class="bg-gray-800/50 rounded-xl p-4 border border-gray-700">
                        <div class="flex items-center justify-between mb-3">
                            <label class="text-white font-bold flex items-center gap-2">
                                <i class="fa-solid fa-arrow-down text-red-400"></i> Pompa pH Down
                            </label>
                            <label class="toggle-switch">
                                <input type="checkbox" name="ph_down_enabled" id="phDownToggle" onchange="togglePumpControl('phDown')">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        <div id="phDownControl" class="hidden">
                            <label class="block text-sm text-gray-400 mb-2">Jumlah Volume (mL) yang ingin ditambahkan</label>
                            <input type="number" name="ph_down_volume" min="1" max="1000" value="10" class="input-dark" placeholder="Masukkan volume dalam mL">
                        </div>
                    </div>

                    <!-- Pompa Nutrisi AB Mix -->
                    <div class="bg-gray-800/50 rounded-xl p-4 border border-gray-700">
                        <div class="flex items-center justify-between mb-3">
                            <label class="text-white font-bold flex items-center gap-2">
                                <i class="fa-solid fa-flask text-yellow-400"></i> Pompa Nutrisi AB Mix
                            </label>
                            <label class="toggle-switch">
                                <input type="checkbox" name="nutrisi_enabled" id="nutrisiToggle" onchange="togglePumpControl('nutrisi')">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        <div id="nutrisiControl" class="hidden">
                            <label class="block text-sm text-gray-400 mb-2">Jumlah Volume (mL) yang ingin ditambahkan</label>
                            <input type="number" name="nutrisi_volume" min="1" max="1000" value="50" class="input-dark" placeholder="Masukkan volume dalam mL">
                        </div>
                    </div>

                    <!-- Kipas -->
                    <div class="bg-gray-800/50 rounded-xl p-4 border border-gray-700">
                        <div class="flex items-center justify-between mb-3">
                            <label class="text-white font-bold flex items-center gap-2">
                                <i class="fa-solid fa-fan text-blue-400"></i> Kipas
                            </label>
                            <label class="toggle-switch">
                                <input type="checkbox" name="kipas_enabled" id="kipasToggle" onchange="toggleFanLightControl('kipas')">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        <div id="kipasControl" class="hidden space-y-3">
                            <!-- Input durasi baru (jika belum aktif manual) -->
                            <div id="kipasNewControl">
                                <label class="block text-sm text-gray-400 mb-2">
                                    Durasi (jam) 
                                    <span class="text-xs text-gray-500">(1.5 = 1 jam 30 menit)</span>
                                </label>
                                <input type="number" name="kipas_duration" id="kipasDurationInput" min="0.5" max="24" step="0.25" value="0.5" class="input-dark" placeholder="Contoh: 1.5" oninput="updateKipasDurationDisplay(this.value)">
                                <p class="text-xs text-gray-500 mt-1" id="kipasDurationDisplay">0.5 jam = 30 menit</p>
                            </div>
                            <!-- Status kontrol manual aktif (jika sudah aktif) -->
                            <div id="kipasActiveControl" class="hidden bg-blue-500/20 border border-blue-500/50 rounded-lg p-3">
                                <p class="text-blue-400 text-sm">
                                    <i class="fa-solid fa-clock mr-1"></i> Durasi sisa waktu kontrol: <span id="kipasRemainingHours" class="font-bold text-blue-400">0 jam</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Growlight -->
                    <div class="bg-gray-800/50 rounded-xl p-4 border border-gray-700">
                        <div class="flex items-center justify-between mb-3">
                            <label class="text-white font-bold flex items-center gap-2">
                                <i class="fa-solid fa-lightbulb text-orange-400"></i> Growlight
                            </label>
                            <label class="toggle-switch">
                                <input type="checkbox" name="growlight_enabled" id="growlightToggle" onchange="toggleFanLightControl('growlight')">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        <div id="growlightControl" class="hidden space-y-3">
                            <!-- Input durasi baru (jika belum aktif manual) -->
                            <div id="growlightNewControl">
                                <div>
                                    <label class="block text-sm text-gray-400 mb-2">
                                        Durasi (jam)
                                        <span class="text-xs text-gray-500">(1.5 = 1 jam 30 menit)</span>
                                    </label>
                                    <input type="number" name="growlight_duration" id="growlightDurationInput" min="0.5" max="24" step="0.25" value="1" class="input-dark" placeholder="Contoh: 1.5" oninput="updateGrowlightDurationDisplay(this.value)">
                                    <p class="text-xs text-gray-500 mt-1" id="growlightDurationDisplay">1 jam = 60 menit</p>
                                </div>
                                <div>
                                    <label class="block text-sm text-gray-400 mb-2">
                                        Intensitas Cahaya: <span id="growlightLumensValue" class="text-orange-400 font-bold">3000</span> lumens
                                    </label>
                                    <div class="relative">
                                        <input type="range" name="growlight_lumens" id="growlightLumens" min="1000" max="5000" step="100" value="3000" 
                                               class="w-full h-2 bg-gray-700 rounded-lg appearance-none cursor-pointer slider-orange"
                                               oninput="updateGrowlightLumens(this.value)">
                                        <div class="flex justify-between text-xs text-gray-500 mt-1">
                                            <span>1000</span>
                                            <span>3000</span>
                                            <span>5000</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Status kontrol manual aktif (jika sudah aktif) -->
                            <div id="growlightActiveControl" class="hidden bg-blue-500/20 border border-blue-500/50 rounded-lg p-3">
                                <p class="text-blue-400 text-sm mb-2">
                                    <i class="fa-solid fa-clock mr-1"></i> Durasi sisa waktu kontrol: <span id="growlightRemainingHours" class="font-bold text-blue-400">0 jam</span>
                                </p>
                                <p class="text-white text-sm">
                                    Intensitas: <span id="growlightActiveLumens" class="font-bold text-orange-400">3000</span> lumens
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex gap-3">
                    <button type="button" onclick="closeManualControlModal()" class="flex-1 px-4 py-3 bg-gray-700 hover:bg-gray-600 text-white rounded-xl font-bold transition">Batal</button>
                    <button type="submit" class="flex-1 px-4 py-3 bg-blue-600 hover:bg-blue-500 text-white rounded-xl font-bold shadow-lg shadow-blue-500/20 transition">
                        <i class="fa-solid fa-check mr-2"></i> Terapkan Kontrol
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let isModalOpen = false;
        // Simpan reference untuk interval dan timeout agar bisa di-clear saat cancel
        let plantProgressInterval = null;
        let plantProgressTimeout = null;
        let harvestProgressInterval = null;
        let harvestProgressTimeout = null;

        // --- LOGIC MODAL TANAM ---
        window.openModal = function(toolNum) { 
            isModalOpen = true; 
            document.getElementById('modalTitle').innerText = 'Tanam Meja Air#' + toolNum; 
            document.getElementById('modalToolNumber').value = toolNum; 
            
            // Reset progress bar
            const progressContainer = document.getElementById('progressContainer');
            const progressBar = document.getElementById('progressBar');
            const progressPercent = document.getElementById('progressPercent');
            if (progressContainer) {
                progressContainer.classList.add('hidden');
                progressBar.style.width = '0%';
                progressPercent.textContent = '0%';
            }
            
            document.getElementById('globalModal').classList.remove('hidden'); 
        }
        window.closeModal = function() { 
            // Clear interval dan timeout untuk proses tanam
            if (plantProgressInterval) {
                clearInterval(plantProgressInterval);
                plantProgressInterval = null;
            }
            if (plantProgressTimeout) {
                clearTimeout(plantProgressTimeout);
                plantProgressTimeout = null;
            }
            
            // Reset tombol tanam
            const btnSave = document.getElementById('btnSave');
            if (btnSave) {
                btnSave.disabled = false;
                btnSave.innerHTML = '<i class="fa-solid fa-seedling mr-2"></i> Tanam';
            }
            
            // Reset progress bar
            const progressContainer = document.getElementById('progressContainer');
            const progressBar = document.getElementById('progressBar');
            const progressPercent = document.getElementById('progressPercent');
            const progressStatus = document.getElementById('progressStatus');
            if (progressContainer) {
                progressContainer.classList.add('hidden');
                if (progressBar) progressBar.style.width = '0%';
                if (progressPercent) progressPercent.textContent = '0%';
                if (progressStatus) progressStatus.textContent = 'Menyiapkan bibit hidroponik...';
            }
            
            document.getElementById('globalModal').classList.add('hidden'); 
            setTimeout(() => { isModalOpen = false; }, 500); 
        }

        // --- LOGIC MODAL KELOLA (UPDATE LINK DI SINI) ---
        let currentHarvestUrl = '';
        let currentPlantName = '';
        let currentToolNum = '';

        window.openManageModal = function(toolNum, plantName, harvestUrl) {
            isModalOpen = true; 
            
            currentHarvestUrl = harvestUrl;
            currentPlantName = plantName;
            currentToolNum = toolNum;

            document.getElementById('manageToolNum').innerText = toolNum;
            
            // === TAMBAHAN BARU: Update Link Detail ===
            // Mengarahkan ke /devices/{nomor}/detail
            const detailLink = document.getElementById('btnDetailLink');
            if (detailLink) {
                detailLink.href = "/devices/" + toolNum + "/detail";
            }
            
            // Update Link Riwayat Data Sensor
            const sensorHistoryLink = document.getElementById('btnSensorHistoryLink');
            if (sensorHistoryLink) {
                sensorHistoryLink.href = "/sensor-history?tool=" + toolNum;
            }
            // =========================================

            document.getElementById('manageModal').classList.remove('hidden');
        }

        window.closeManageModal = function() {
            document.getElementById('manageModal').classList.add('hidden');
            setTimeout(() => { isModalOpen = false; }, 500);
        }

        // --- LOGIC MODAL KONTROL MANUAL AKTUATOR ---
        window.openManualControlModal = function() {
            isModalOpen = true;
            document.getElementById('manualControlToolNum').innerText = currentToolNum;
            document.getElementById('manualControlToolNumber').value = currentToolNum;
            document.getElementById('manageModal').classList.add('hidden');
            
            // Cek status aktuator yang sedang aktif TERLEBIH DAHULU (untuk kipas dan growlight)
            // Jangan reset dulu, biarkan checkActuatorStatus yang handle
            checkActuatorStatus(currentToolNum);
            
            setTimeout(() => {
                document.getElementById('manualControlModal').classList.remove('hidden');
            }, 200);
        }


        // Cek status aktuator yang sedang aktif
        async function checkActuatorStatus(toolNum) {
            try {
                // Cek dari localStorage apakah ada kontrol manual yang aktif
                const storageKey = `manualControl_${toolNum}`;
                const savedStatus = localStorage.getItem(storageKey);
                
                let actuatorStatus = {
                    kipas: { active: false, remainingHours: 0 },
                    growlight: { active: false, remainingHours: 0, lumens: 3000 }
                };
                
                if (savedStatus) {
                    try {
                        const parsed = JSON.parse(savedStatus);
                        const now = new Date().getTime();
                        
                        // Cek kipas
                        if (parsed.kipas && parsed.kipas.active && parsed.kipas.endTime) {
                            const remainingMs = parsed.kipas.endTime - now;
                            if (remainingMs > 0) {
                                actuatorStatus.kipas = {
                                    active: true,
                                    remainingHours: remainingMs / (1000 * 60 * 60) // Convert to hours
                                };
                            } else {
                                // Waktu sudah habis, hapus dari storage
                                parsed.kipas = { active: false, remainingHours: 0 };
                            }
                        }
                        
                        // Cek growlight
                        if (parsed.growlight && parsed.growlight.active && parsed.growlight.endTime) {
                            const remainingMs = parsed.growlight.endTime - now;
                            if (remainingMs > 0) {
                                actuatorStatus.growlight = {
                                    active: true,
                                    remainingHours: remainingMs / (1000 * 60 * 60), // Convert to hours
                                    lumens: parsed.growlight.lumens || 3000
                                };
                            } else {
                                // Waktu sudah habis, hapus dari storage
                                parsed.growlight = { active: false, remainingHours: 0, lumens: 3000 };
                            }
                        }
                        
                        // Update storage jika ada perubahan
                        localStorage.setItem(storageKey, JSON.stringify(parsed));
                    } catch (e) {
                        console.error('Error parsing saved status:', e);
                    }
                }
                
                // TODO: Bisa juga fetch dari API untuk cek status aktuator
                // const response = await fetch(`/api/actuator-status/${toolNum}`);
                // const data = await response.json();
                
                // Update UI berdasarkan status
                updateActuatorUI('kipas', actuatorStatus.kipas);
                updateActuatorUI('growlight', actuatorStatus.growlight);
                
                return Promise.resolve();
            } catch (err) {
                console.error('Error checking actuator status:', err);
                return Promise.resolve();
            }
        }

        // Update UI berdasarkan status aktuator
        function updateActuatorUI(type, status) {
            const toggle = document.getElementById(type + 'Toggle');
            const control = document.getElementById(type + 'Control');
            const newControl = document.getElementById(type + 'NewControl');
            const activeControl = document.getElementById(type + 'ActiveControl');
            
            // Cek apakah masih ada sisa waktu (aktif dan remainingHours > 0)
            const isStillActive = status.active && status.remainingHours > 0;
            
            if (isStillActive) {
                // Jika masih aktif dengan sisa waktu, tampilkan kontrol aktif (toggle bisa dipencet)
                if (toggle) {
                    toggle.checked = true;
                    // Toggle bisa dipencet (tidak disabled)
                    toggle.disabled = false;
                }
                if (newControl) newControl.classList.add('hidden');
                if (activeControl) activeControl.classList.remove('hidden');
                if (control) control.classList.remove('hidden');
                
                // Update sisa waktu dengan format yang jelas
                const hours = Math.floor(status.remainingHours);
                const minutes = Math.round((status.remainingHours - hours) * 60);
                let timeDisplay = '';
                if (hours > 0 && minutes > 0) {
                    timeDisplay = `${status.remainingHours.toFixed(2)} jam (${hours} jam ${minutes} menit)`;
                } else if (hours > 0) {
                    timeDisplay = `${status.remainingHours.toFixed(2)} jam (${hours} jam)`;
                } else {
                    timeDisplay = `${status.remainingHours.toFixed(2)} jam (${minutes} menit)`;
                }
                const remainingEl = document.getElementById(type + 'RemainingHours');
                if (remainingEl) remainingEl.textContent = timeDisplay;
                
                // Untuk growlight, update lumens juga
                if (type === 'growlight' && status.lumens) {
                    const lumensEl = document.getElementById('growlightActiveLumens');
                    if (lumensEl) lumensEl.textContent = status.lumens;
                }
            } else {
                // Jika sudah tidak aktif atau sisa waktu habis, tampilkan input baru (toggle OFF)
                if (toggle) {
                    toggle.checked = false;
                    toggle.disabled = false; // Enable toggle agar bisa diubah
                }
                if (newControl) {
                    newControl.classList.remove('hidden');
                    // Update display durasi untuk input yang baru
                    if (type === 'kipas') {
                        const input = document.getElementById('kipasDurationInput');
                        if (input) updateKipasDurationDisplay(input.value || 0.5);
                    } else if (type === 'growlight') {
                        const input = document.getElementById('growlightDurationInput');
                        if (input) updateGrowlightDurationDisplay(input.value || 1);
                    }
                }
                if (activeControl) activeControl.classList.add('hidden');
                if (control) control.classList.add('hidden');
            }
        }

        window.closeManualControlModal = function() {
            document.getElementById('manualControlModal').classList.add('hidden');
            setTimeout(() => { isModalOpen = false; }, 500);
        }

        // Toggle kontrol pompa (pH Up, pH Down, Nutrisi)
        function togglePumpControl(type) {
            const toggle = document.getElementById(type + 'Toggle');
            const control = document.getElementById(type + 'Control');
            if (toggle.checked) {
                control.classList.remove('hidden');
            } else {
                control.classList.add('hidden');
            }
        }

        // Toggle kontrol kipas dan growlight
        function toggleFanLightControl(type) {
            const toggle = document.getElementById(type + 'Toggle');
            const control = document.getElementById(type + 'Control');
            const newControl = document.getElementById(type + 'NewControl');
            const activeControl = document.getElementById(type + 'ActiveControl');
            
            // Jika toggle disabled (kontrol manual sudah aktif), jangan biarkan diubah
            if (toggle && toggle.disabled) {
                toggle.checked = true; // Force tetap ON
                return;
            }
            
            if (toggle.checked) {
                control.classList.remove('hidden');
                // Cek apakah sudah ada kontrol manual aktif
                if (activeControl && !activeControl.classList.contains('hidden')) {
                    // Jika sudah aktif, tetap tampilkan kontrol aktif (tidak bisa diubah)
                    newControl.classList.add('hidden');
                    // Jangan biarkan user mengubah jika sudah aktif
                    return;
                } else {
                    // Jika belum aktif, tampilkan input baru
                    newControl.classList.remove('hidden');
                    if (activeControl) activeControl.classList.add('hidden');
                }
            } else {
                // Jika toggle dimatikan, JANGAN reset dulu sampai diterapkan
                // Hanya sembunyikan kontrol, tapi jangan reset input atau hapus status aktif
                control.classList.add('hidden');
                // Reset akan dilakukan saat submit jika toggle masih OFF
            }
        }

        // Update nilai lumens growlight
        function updateGrowlightLumens(value) {
            document.getElementById('growlightLumensValue').textContent = value;
        }

        // Update display durasi kipas
        function updateKipasDurationDisplay(value) {
            if (!value || value <= 0) {
                document.getElementById('kipasDurationDisplay').textContent = '0.5 jam = 30 menit';
                return;
            }
            const hours = Math.floor(value);
            const minutes = Math.round((value - hours) * 60);
            let display = '';
            if (hours > 0 && minutes > 0) {
                display = `${value} jam = ${hours} jam ${minutes} menit`;
            } else if (hours > 0) {
                display = `${value} jam = ${hours} jam`;
            } else {
                display = `${value} jam = ${minutes} menit`;
            }
            const displayEl = document.getElementById('kipasDurationDisplay');
            if (displayEl) displayEl.textContent = display;
        }

        // Update display durasi growlight
        function updateGrowlightDurationDisplay(value) {
            if (!value || value <= 0) {
                document.getElementById('growlightDurationDisplay').textContent = '1 jam = 60 menit';
                return;
            }
            const hours = Math.floor(value);
            const minutes = Math.round((value - hours) * 60);
            let display = '';
            if (hours > 0 && minutes > 0) {
                display = `${value} jam = ${hours} jam ${minutes} menit`;
            } else if (hours > 0) {
                display = `${value} jam = ${hours} jam`;
            } else {
                display = `${value} jam = ${minutes} menit`;
            }
            const displayEl = document.getElementById('growlightDurationDisplay');
            if (displayEl) displayEl.textContent = display;
        }


        // Submit kontrol manual
        async function submitManualControl(e) {
            e.preventDefault();
            const form = e.target;
            const btn = form.querySelector('button[type="submit"]');
            const originalText = btn.innerHTML;

            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i> Memproses...';

            try {
                // TODO: Implementasi API untuk kontrol manual aktuator
                // const formData = new FormData(form);
                // const response = await fetch('/api/manual-control', {
                //     method: 'POST',
                //     body: formData,
                //     headers: {
                //         'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                //     }
                // });
                
                // Simulasi untuk sekarang
                await new Promise(resolve => setTimeout(resolve, 1000));
                
                // Reset POMPA setelah diterapkan (pH Up, pH Down, Nutrisi) - HARUS RESET OFF
                const phUpToggle = document.getElementById('phUpToggle');
                const phUpControl = document.getElementById('phUpControl');
                const phUpInput = document.querySelector('input[name="ph_up_volume"]');
                
                const phDownToggle = document.getElementById('phDownToggle');
                const phDownControl = document.getElementById('phDownControl');
                const phDownInput = document.querySelector('input[name="ph_down_volume"]');
                
                const nutrisiToggle = document.getElementById('nutrisiToggle');
                const nutrisiControl = document.getElementById('nutrisiControl');
                const nutrisiInput = document.querySelector('input[name="nutrisi_volume"]');
                
                // Reset pompa pH Up
                if (phUpToggle) phUpToggle.checked = false;
                if (phUpControl) phUpControl.classList.add('hidden');
                if (phUpInput) phUpInput.value = '';
                
                // Reset pompa pH Down
                if (phDownToggle) phDownToggle.checked = false;
                if (phDownControl) phDownControl.classList.add('hidden');
                if (phDownInput) phDownInput.value = '';
                
                // Reset pompa Nutrisi
                if (nutrisiToggle) nutrisiToggle.checked = false;
                if (nutrisiControl) nutrisiControl.classList.add('hidden');
                if (nutrisiInput) nutrisiInput.value = '';
                
                // Untuk KIPAS dan GROWLIGHT: Simpan status aktif jika ON dengan durasi
                const kipasToggle = document.getElementById('kipasToggle');
                const kipasDuration = document.getElementById('kipasDurationInput');
                const growlightToggle = document.getElementById('growlightToggle');
                const growlightDuration = document.getElementById('growlightDurationInput');
                const growlightLumens = document.getElementById('growlightLumens');
                
                const storageKey = `manualControl_${currentToolNum}`;
                let savedStatus = {};
                try {
                    const existing = localStorage.getItem(storageKey);
                    if (existing) savedStatus = JSON.parse(existing);
                } catch (e) {
                    savedStatus = {};
                }
                
                // Simpan status kipas jika ON dengan durasi
                if (kipasToggle && kipasToggle.checked) {
                    // Cek apakah ada input durasi baru (belum aktif) atau sudah aktif
                    if (kipasDuration && kipasDuration.value) {
                        // Input durasi baru, simpan dengan endTime
                        const durationHours = parseFloat(kipasDuration.value);
                        const endTime = new Date().getTime() + (durationHours * 60 * 60 * 1000);
                        savedStatus.kipas = {
                            active: true,
                            endTime: endTime,
                            durationHours: durationHours
                        };
                    } else {
                        // Sudah aktif, biarkan tetap aktif (tidak update endTime)
                        // Status sudah ada di localStorage, tidak perlu diubah
                    }
                } else if (kipasToggle && !kipasToggle.checked) {
                    // Jika toggle OFF saat submit, hapus status aktif dan reset
                    savedStatus.kipas = { active: false, remainingHours: 0 };
                    // Reset input durasi ke default
                    const kipasInput = document.getElementById('kipasDurationInput');
                    if (kipasInput) {
                        kipasInput.value = '0.5';
                        updateKipasDurationDisplay('0.5');
                    }
                }
                
                // Simpan status growlight jika ON dengan durasi
                if (growlightToggle && growlightToggle.checked) {
                    // Cek apakah ada input durasi baru (belum aktif) atau sudah aktif
                    if (growlightDuration && growlightDuration.value) {
                        // Input durasi baru, simpan dengan endTime
                        const durationHours = parseFloat(growlightDuration.value);
                        const endTime = new Date().getTime() + (durationHours * 60 * 60 * 1000);
                        const lumens = growlightLumens ? parseInt(growlightLumens.value) : 3000;
                        savedStatus.growlight = {
                            active: true,
                            endTime: endTime,
                            durationHours: durationHours,
                            lumens: lumens
                        };
                    } else {
                        // Sudah aktif, biarkan tetap aktif (tidak update endTime)
                        // Status sudah ada di localStorage, tidak perlu diubah
                    }
                } else if (growlightToggle && !growlightToggle.checked) {
                    // Jika toggle OFF saat submit, hapus status aktif dan reset
                    savedStatus.growlight = { active: false, remainingHours: 0, lumens: 3000 };
                    // Reset input durasi ke default
                    const growlightInput = document.getElementById('growlightDurationInput');
                    if (growlightInput) {
                        growlightInput.value = '1';
                        updateGrowlightDurationDisplay('1');
                    }
                }
                
                // Simpan ke localStorage
                localStorage.setItem(storageKey, JSON.stringify(savedStatus));
                
                alert('Kontrol manual berhasil diterapkan!');
                closeManualControlModal();
            } catch (err) {
                console.error(err);
                alert('Terjadi kesalahan saat menerapkan kontrol manual.');
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalText;
            }
        }

        // Logic Tombol Panen di dalam Menu Kelola
        document.getElementById('btnTriggerHarvest').addEventListener('click', function() {
            document.getElementById('manageModal').classList.add('hidden'); 
            setTimeout(() => {
                openHarvestModal(currentHarvestUrl, currentPlantName, currentToolNum);
            }, 200);
        });

        // --- LOGIC MODAL PANEN ---
        window.openHarvestModal = function(url, plantName, toolNum) { 
            isModalOpen = true; 
            currentToolNum = toolNum; // Simpan untuk export
            document.getElementById('harvestPlantName').innerText = plantName; 
            document.getElementById('harvestToolNum').innerText = toolNum; 
            document.getElementById('harvestForm').action = url;
            
            // Reset progress bar
            const progressContainer = document.getElementById('harvestProgressContainer');
            const progressBar = document.getElementById('harvestProgressBar');
            const progressPercent = document.getElementById('harvestProgressPercent');
            const progressStatus = document.getElementById('harvestProgressStatus');
            if (progressContainer) {
                progressContainer.classList.add('hidden');
                progressBar.style.width = '0%';
                progressPercent.textContent = '0%';
                progressStatus.textContent = 'Menyiapkan proses panen...';
            }
            
            // Reset checkbox export
            const harvestForm = document.getElementById('harvestForm');
            if (harvestForm) {
                harvestForm.querySelectorAll('input[name="export_format[]"]').forEach(cb => cb.checked = false);
            }
            document.getElementById('harvestModal').classList.remove('hidden'); 
        }
        window.closeHarvestModal = function() { 
            // Clear interval dan timeout untuk proses panen
            if (harvestProgressInterval) {
                clearInterval(harvestProgressInterval);
                harvestProgressInterval = null;
            }
            if (harvestProgressTimeout) {
                clearTimeout(harvestProgressTimeout);
                harvestProgressTimeout = null;
            }
            
            // Reset tombol panen
            const btnHarvest = document.getElementById('btnHarvest');
            if (btnHarvest) {
                btnHarvest.disabled = false;
                btnHarvest.innerHTML = '<i class="fa-solid fa-check mr-2"></i> Ya, Panen!';
            }
            
            // Reset progress bar
            const progressContainer = document.getElementById('harvestProgressContainer');
            const progressBar = document.getElementById('harvestProgressBar');
            const progressPercent = document.getElementById('harvestProgressPercent');
            const progressStatus = document.getElementById('harvestProgressStatus');
            if (progressContainer) {
                progressContainer.classList.add('hidden');
                if (progressBar) progressBar.style.width = '0%';
                if (progressPercent) progressPercent.textContent = '0%';
                if (progressStatus) progressStatus.textContent = 'Menyiapkan proses panen...';
            }
            
            document.getElementById('harvestModal').classList.add('hidden'); 
            setTimeout(() => { isModalOpen = false; }, 500); 
        }
        
        // --- AUTO REFRESH ---
        async function refreshGrid() {
            if (isModalOpen) return;
            try {
                const response = await fetch("{{ route('dashboard.grid') }}");
                const html = await response.text();
                document.getElementById('grid-container').innerHTML = html;
            } catch (e) { console.error('Sync error'); }
        }

        // --- SUBMIT FORM (DENGAN ANTI-CSRF TOKEN) ---
        async function submitForm(e) {
            e.preventDefault();
            const form = e.target;
            const btn = form.querySelector('button[type="submit"]');
            const originalText = btn.innerHTML;
            
            // Cek apakah ini form tanam (plantForm) atau panen (harvestForm)
            const isPlantForm = form.id === 'plantForm';
            const isHarvestForm = form.id === 'harvestForm';
            
            if (isPlantForm) {
                // Tampilkan progress bar
                const progressContainer = document.getElementById('progressContainer');
                const progressBar = document.getElementById('progressBar');
                const progressPercent = document.getElementById('progressPercent');
                const progressStatus = document.getElementById('progressStatus');
                
                progressContainer.classList.remove('hidden');
                btn.disabled = true;
                btn.innerHTML = '<i class="fa-solid fa-robot mr-2"></i> Memproses...';
                
                // 3 Kondisi proses tanam
                const plantStages = [
                    { text: 'Menyiapkan bibit hidroponik...', start: 0, end: 33 },
                    { text: 'Robot Arm sedang menanam bibit...', start: 33, end: 66 },
                    { text: 'Robot Arm kembali ke posisi semula...', start: 66, end: 100 }
                ];
                
                // Animate progress bar dari 0% ke 100% dalam 15 detik
                let progress = 0;
                const duration = 15000; // 15 detik
                const interval = 50; // Update setiap 50ms
                const increment = (100 / (duration / interval));
                
                plantProgressInterval = setInterval(() => {
                    progress += increment;
                    if (progress >= 100) {
                        progress = 100;
                        clearInterval(plantProgressInterval);
                        plantProgressInterval = null;
                    }
                    progressBar.style.width = progress + '%';
                    progressPercent.textContent = Math.round(progress) + '%';
                    
                    // Update status berdasarkan progress
                    for (let stage of plantStages) {
                        if (progress >= stage.start && progress < stage.end) {
                            progressStatus.textContent = stage.text;
                            break;
                        } else if (progress >= 100) {
                            progressStatus.textContent = plantStages[plantStages.length - 1].text;
                        }
                    }
                }, interval);
                
                // Tunggu 15 detik, lalu submit form, refresh grid, dan tutup modal
                plantProgressTimeout = setTimeout(async () => {
                    // Set progress ke 100%
                    progressPercent.textContent = '100%';
                    progressBar.style.width = '100%';
                    progressStatus.textContent = 'Menyimpan data...';
                    
                    try {
                        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                        const formData = new FormData(form);
                        
                        // Submit form DULU, tunggu response
                        const res = await fetch(form.action, {
                            method: 'POST',
                            body: formData,
                            headers: { 
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': csrfToken
                            }
                        });
                        
                        const data = await res.json();
                        
                        if (res.ok && data.status === 'success') {
                            // Set isModalOpen = false sementara agar refreshGrid bisa jalan
                            isModalOpen = false;
                            
                            // Setelah submit berhasil, refresh grid untuk menampilkan kartu batch baru
                            // Grid akan langsung menampilkan kartu batch dengan data sensor "-" (karena belum ada data sensor)
                            await refreshGrid();
                            
                            // Baru tutup modal setelah grid refresh
                            closeModal();
                            progressContainer.classList.add('hidden');
                            progressBar.style.width = '0%';
                            progressPercent.textContent = '0%';
                            progressStatus.textContent = 'Menyiapkan bibit hidroponik...';
                        } else {
                            // Jika ada error, tampilkan alert
                            if(data.message === 'CSRF token mismatch.') {
                                alert('Sesi Anda telah berakhir. Halaman akan dimuat ulang.');
                                window.location.reload();
                            } else {
                                alert('Gagal: ' + (data.message || 'Error server'));
                                progressContainer.classList.add('hidden');
                                progressBar.style.width = '0%';
                                progressPercent.textContent = '0%';
                                progressStatus.textContent = 'Menyiapkan bibit hidroponik...';
                            }
                        }
                    } catch (err) { 
                        console.error('Error saat submit tanam:', err);
                        alert('Terjadi kesalahan koneksi.');
                        progressContainer.classList.add('hidden');
                        progressBar.style.width = '0%';
                        progressPercent.textContent = '0%';
                        progressStatus.textContent = 'Menyiapkan bibit hidroponik...';
                    }
                    
                    // Reset button
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                    
                    // Clear reference
                    plantProgressTimeout = null;
                }, duration);
            } else if (isHarvestForm) {
                // Tampilkan progress bar untuk panen
                const progressContainer = document.getElementById('harvestProgressContainer');
                const progressBar = document.getElementById('harvestProgressBar');
                const progressPercent = document.getElementById('harvestProgressPercent');
                const progressStatus = document.getElementById('harvestProgressStatus');
                
                progressContainer.classList.remove('hidden');
                btn.disabled = true;
                btn.innerHTML = '<i class="fa-solid fa-robot mr-2"></i> Memproses...';
                
                // Simpan format export yang dipilih SEBELUM progress bar berjalan
                const exportFormats = [];
                const exportCheckboxes = form.querySelectorAll('input[name="export_format[]"]:checked');
                exportCheckboxes.forEach(cb => exportFormats.push(cb.value));
                
                // 3 Kondisi proses panen
                const harvestStages = [
                    { text: 'Menyiapkan proses panen...', start: 0, end: 33 },
                    { text: 'Robot Arm sedang memanen tanaman...', start: 33, end: 66 },
                    { text: 'Robot Arm kembali ke posisi semula...', start: 66, end: 100 }
                ];
                
                // Animate progress bar dari 0% ke 100% dalam 15 detik
                let progress = 0;
                const duration = 15000; // 15 detik
                const interval = 50; // Update setiap 50ms
                const increment = (100 / (duration / interval));
                
                harvestProgressInterval = setInterval(() => {
                    progress += increment;
                    if (progress >= 100) {
                        progress = 100;
                        clearInterval(harvestProgressInterval);
                        harvestProgressInterval = null;
                    }
                    progressBar.style.width = progress + '%';
                    progressPercent.textContent = Math.round(progress) + '%';
                    
                    // Update status berdasarkan progress
                    for (let stage of harvestStages) {
                        if (progress >= stage.start && progress < stage.end) {
                            progressStatus.textContent = stage.text;
                            break;
                        } else if (progress >= 100) {
                            progressStatus.textContent = harvestStages[harvestStages.length - 1].text;
                        }
                    }
                }, interval);
                
                // Fungsi untuk melakukan export file
                async function exportFile(format, toolNum) {
                    return new Promise(async (resolve, reject) => {
                        try {
                            const sensors = ['ph', 'tds', 'suhu', 'level_air', 'cahaya'];
                            
                            // Build URL dengan parameter
                            const params = new URLSearchParams();
                            params.append('format', format);
                            params.append('tool', toolNum);
                            sensors.forEach(sensor => {
                                params.append('sensors[]', sensor);
                            });
                            
                            // Fetch file
                            const response = await fetch(`/sensor-history/export?${params.toString()}`);
                            
                            if (!response.ok) {
                                console.error(`Error exporting ${format}:`, response.status);
                                reject(new Error(`Export ${format} failed: ${response.status}`));
                                return;
                            }
                            
                            // Dapatkan blob
                            const blob = await response.blob();
                            
                            // Dapatkan filename dari header
                            const contentDisposition = response.headers.get('Content-Disposition');
                            let filename = `sensor_history_${format}_${Date.now()}.${format === 'excel' ? 'xls' : format}`;
                            if (contentDisposition) {
                                const filenameMatch = contentDisposition.match(/filename="?([^"]+)"?/);
                                if (filenameMatch && filenameMatch[1]) {
                                    filename = filenameMatch[1];
                                }
                            }
                            
                            // Buat URL object dan download
                            const url = window.URL.createObjectURL(blob);
                            const link = document.createElement('a');
                            link.href = url;
                            link.download = filename;
                            link.style.display = 'none';
                            document.body.appendChild(link);
                            link.click();
                            
                            // Cleanup setelah download
                            setTimeout(() => {
                                if (document.body.contains(link)) {
                                    document.body.removeChild(link);
                                }
                                window.URL.revokeObjectURL(url);
                            }, 100);
                            
                            resolve();
                        } catch (err) {
                            console.error(`Error downloading ${format}:`, err);
                            reject(err);
                        }
                    });
                }
                
                // Setelah progress selesai, submit form dan export
                harvestProgressTimeout = setTimeout(async () => {
                    // Set progress ke 100%
                    progressPercent.textContent = '100%';
                    progressBar.style.width = '100%';
                    progressStatus.textContent = 'Proses panen selesai. Mengunggah data...';
                    
                    try {
                        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                        const formData = new FormData(form);
                        
                        // STEP 1: Submit form panen terlebih dahulu
                        const res = await fetch(form.action, {
                            method: 'POST',
                            body: formData,
                            headers: { 
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': csrfToken
                            }
                        });

                        const data = await res.json();

                        if (res.ok && data.status === 'success') {
                            // STEP 2: Tunggu sebentar untuk memastikan batch sudah di-update di database
                            await new Promise(resolve => setTimeout(resolve, 1000));
                            
                            // STEP 3: Export semua file yang tercentang secara berurutan
                            if (exportFormats.length > 0 && currentToolNum) {
                                progressStatus.textContent = 'Mengekspor data sensor...';
                                
                                // Export setiap format secara berurutan (satu per satu)
                                for (let i = 0; i < exportFormats.length; i++) {
                                    const format = exportFormats[i];
                                    try {
                                        await exportFile(format, currentToolNum);
                                        // Tunggu sebentar antar export agar browser tidak block
                                        if (i < exportFormats.length - 1) {
                                            await new Promise(resolve => setTimeout(resolve, 500));
                                        }
                                    } catch (err) {
                                        console.error(`Gagal export ${format}:`, err);
                                        // Lanjutkan ke format berikutnya meskipun ada error
                                    }
                                }
                            }
                            
                            // STEP 4: Setelah semua selesai, tutup modal dan refresh
                            progressStatus.textContent = 'Selesai!';
                            await new Promise(resolve => setTimeout(resolve, 500));
                            
                            closeHarvestModal();
                            closeManageModal();
                            progressContainer.classList.add('hidden');
                            progressBar.style.width = '0%';
                            progressPercent.textContent = '0%';
                            progressStatus.textContent = 'Menyiapkan proses panen...';
                            await refreshGrid();
                            
                            // Clear reference
                            harvestProgressTimeout = null;
                        } else {
                            // Jika token kadaluwarsa, reload halaman otomatis
                            if(data.message === 'CSRF token mismatch.') {
                                alert('Sesi Anda telah berakhir. Halaman akan dimuat ulang.');
                                window.location.reload();
                            } else {
                                alert('Gagal: ' + (data.message || 'Error server'));
                                progressContainer.classList.add('hidden');
                                progressBar.style.width = '0%';
                                progressPercent.textContent = '0%';
                                progressStatus.textContent = 'Menyiapkan proses panen...';
                            }
                        }
                    } catch (err) { 
                        console.error(err);
                        alert('Terjadi kesalahan koneksi.');
                        progressContainer.classList.add('hidden');
                        progressBar.style.width = '0%';
                        progressPercent.textContent = '0%';
                        progressStatus.textContent = 'Menyiapkan proses panen...';
                    }
                    finally {
                        btn.disabled = false;
                        btn.innerHTML = originalText;
                    }
                }, duration);
            } else {
                // Untuk form lain, langsung submit tanpa progress bar
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                btn.disabled = true;
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Proses...';

                try {
                    const formData = new FormData(form);
                    
                    const res = await fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: { 
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken
                        }
                    });

                    const data = await res.json();

                    if (res.ok && data.status === 'success') {
                        closeModal();
                        closeHarvestModal();
                        closeManageModal(); 
                        await refreshGrid(); 
                    } else {
                        // Jika token kadaluwarsa, reload halaman otomatis
                        if(data.message === 'CSRF token mismatch.') {
                            alert('Sesi Anda telah berakhir. Halaman akan dimuat ulang.');
                            window.location.reload();
                        } else {
                            alert('Gagal: ' + (data.message || 'Error server'));
                        }
                    }
                } catch (err) { 
                    console.error(err);
                    alert('Terjadi kesalahan koneksi.');
                }
                finally {
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                }
            }
        }

        setInterval(refreshGrid, 15000); // Update setiap 15 detik
    </script>
</x-app-layout>
