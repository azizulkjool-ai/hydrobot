<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 hidden">Detail</h2>
    </x-slot>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');
        body { background-color: #0F172A !important; color: #f8fafc !important; font-family: 'Plus Jakarta Sans', sans-serif; }
        
        .detail-card { 
            background: linear-gradient(145deg, rgba(30, 41, 59, 0.7), rgba(15, 23, 42, 0.9)); 
            border: 1px solid rgba(255, 255, 255, 0.05); 
            border-radius: 16px; 
            padding: 24px; 
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3); 
            margin-bottom: 24px; 
        }
        
        .stat-box { 
            background: rgba(30, 41, 59, 0.5); 
            border-radius: 12px; 
            padding: 16px; 
            border: 1px solid rgba(255, 255, 255, 0.1); 
        }
        .stat-label { font-size: 0.75rem; text-transform: uppercase; font-weight: 700; margin-bottom: 5px; }
        .stat-val { font-size: 1.5rem; font-weight: 800; }

        /* Warna-warni Sensor */
        .text-ph { color: #10b981; } .bg-ph { background: rgba(16, 185, 129, 0.1); border-color: rgba(16, 185, 129, 0.3); }
        .text-tds { color: #eab308; } .bg-tds { background: rgba(234, 179, 8, 0.1); border-color: rgba(234, 179, 8, 0.3); }
        .text-temp { color: #ef4444; } .bg-temp { background: rgba(239, 68, 68, 0.1); border-color: rgba(239, 68, 68, 0.3); }
        .text-air { color: #3b82f6; } .bg-air { background: rgba(59, 130, 246, 0.1); border-color: rgba(59, 130, 246, 0.3); }
        .text-light { color: #f97316; } .bg-light { background: rgba(249, 115, 22, 0.1); border-color: rgba(249, 115, 22, 0.3); }
        
        /* Override text colors untuk dark theme */
        .text-gray-800 { color: #f8fafc !important; }
        .text-gray-700 { color: #e2e8f0 !important; }
        .text-gray-600 { color: #cbd5e1 !important; }
        .text-gray-500 { color: #94a3b8 !important; }
        .text-gray-400 { color: #64748b !important; }
        .border-gray-100 { border-color: rgba(255, 255, 255, 0.1) !important; }
        .border-gray-200 { border-color: rgba(255, 255, 255, 0.1) !important; }
        h3.font-bold.text-gray-800 { color: #f8fafc !important; }
        h3.font-bold.text-gray-700 { color: #f8fafc !important; }
    </style>
    
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <a href="{{ route('devices.index') }}" class="text-gray-400 hover:text-gray-300 text-sm flex items-center gap-1 mb-1 transition">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke Devices
                </a>
                <h1 class="text-2xl font-bold text-white">Detail Sensor - Meja Air {{ $toolNumber }}</h1>
                <p class="text-sm text-gray-400">Tanaman: <span class="font-bold text-green-400">{{ $currentBatch->jenis_tanaman ?? 'Kosong' }}</span></p>
            </div>

            <div class="w-full md:w-64">
                <label class="text-xs font-bold text-gray-400 uppercase ml-1">Ganti Meja</label>
                <select onchange="window.location.href=this.value" class="w-full border border-gray-700 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500 bg-[#1e293b] text-white">
                    @foreach($allTools as $tool)
                        <option value="{{ route('devices.detail', $tool['number']) }}" {{ $tool['number'] == $toolNumber ? 'selected' : '' }}>
                             Meja #{{ $tool['number'] }} ({{ $tool['plant'] }})
                         </option>
                     @endforeach
                </select>
            </div>
        </div>

        <div class="detail-card">
            <h3 class="font-bold text-gray-800 mb-4 border-b border-gray-100 pb-2">Status Terkini</h3>
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                <div class="stat-box bg-ph"><p class="stat-label text-ph">pH Air</p><p class="stat-val text-ph">{{ number_format($liveData['ph'], 1) }}</p></div>
                <div class="stat-box bg-tds"><p class="stat-label text-tds">TDS</p><p class="stat-val text-tds">{{ $liveData['tds'] }} <span class="text-xs">ppm</span></p></div>
                <div class="stat-box bg-temp"><p class="stat-label text-temp">Suhu</p><p class="stat-val text-temp">{{ number_format($liveData['suhu'], 1) }}°C</p></div>
                <div class="stat-box bg-air"><p class="stat-label text-air">Level Air</p><p class="stat-val text-air">{{ $liveData['level_air'] }}%</p></div>
                <div class="stat-box bg-light"><p class="stat-label text-light">Cahaya</p><p class="stat-val text-light">{{ number_format($liveData['cahaya'] > 0 && $liveData['cahaya'] <= 100 ? $liveData['cahaya'] * 100 : $liveData['cahaya'], 0) }} <span class="text-xs">lumens</span></p></div>
            </div>
        </div>

        @if(isset($parameterRanges) && isset($parameterStatus))
        <div class="detail-card">
            <h3 class="font-bold text-gray-800 mb-4 border-b border-gray-100 pb-2">
                Analisis Parameter - {{ $currentBatch ? $currentBatch->jenis_tanaman : 'Tanaman Umum' }}
            </h3>
            <p class="text-sm text-gray-600 mb-6">Range aman untuk tanaman ini ditampilkan dengan progress bar. Titik menunjukkan posisi data saat ini.</p>
            
            @php
                $params = [
                    'ph' => ['label' => 'pH Air', 'unit' => '', 'color' => 'ph', 'icon' => 'fa-flask'],
                    'tds' => ['label' => 'TDS', 'unit' => ' ppm', 'color' => 'tds', 'icon' => 'fa-droplet'],
                    'suhu' => ['label' => 'Suhu', 'unit' => '°C', 'color' => 'temp', 'icon' => 'fa-temperature-half'],
                    'level_air' => ['label' => 'Level Air', 'unit' => '%', 'color' => 'air', 'icon' => 'fa-water'],
                    'cahaya' => ['label' => 'Cahaya', 'unit' => ' lumens', 'color' => 'light', 'icon' => 'fa-sun'],
                ];
            @endphp

            <div class="space-y-6">
                @foreach($params as $key => $param)
                    @php
                        $status = $parameterStatus[$key] ?? null;
                        $range = $parameterRanges[$key] ?? null;
                        if (!$status || !$range) continue;
                        
                        $value = $status['value'];
                        $position = $status['position'];
                        $statusClass = $status['status'] === 'success' ? 'bg-green-500' : ($status['status'] === 'warning' ? 'bg-yellow-500' : 'bg-red-500');
                        $statusText = $status['status'] === 'success' ? 'Optimal' : ($status['status'] === 'warning' ? 'Normal' : 'Bahaya');
                        
                        $colorMap = ['ph' => '#10b981', 'tds' => '#eab308', 'temp' => '#ef4444', 'air' => '#3b82f6', 'light' => '#f97316'];
                        $indicatorColor = $colorMap[$param['color']] ?? '#666';
                    @endphp
                    <div class="border border-gray-200 rounded-lg p-4" data-param="{{ $key }}">
                        <div class="flex justify-between items-center mb-2">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid {{ $param['icon'] }}" style="color: {{ $indicatorColor }};"></i>
                                <span class="font-bold text-gray-800">{{ $param['label'] }}</span>
                            </div>
                            <div class="text-right">
                                <span class="text-lg font-bold text-gray-800">{{ number_format($value, ($key === 'ph' || $key === 'suhu') ? 1 : 0) }}{{ $param['unit'] }}</span>
                                <span class="ml-2 px-2 py-1 rounded text-xs font-bold {{ $statusClass }} text-white">{{ $statusText }}</span>
                            </div>
                        </div>
                        
                        <div class="relative">
                            <div class="w-full bg-gray-200 rounded-full h-6 relative overflow-hidden">
                                <!-- Range aman (hijau) -->
                                @php
                                    $minPercent = 0;
                                    $maxPercent = 100;
                                    $optimalPercent = (($range['optimal'] - $range['min']) / ($range['max'] - $range['min'])) * 100;
                                @endphp
                                <div class="absolute left-0 top-0 h-full bg-green-500/20" style="width: {{ $maxPercent }}%"></div>
                                
                                <!-- Titik optimal -->
                                <div class="absolute top-0 h-full w-1 bg-green-500 z-10" style="left: {{ $optimalPercent }}%"></div>
                                
                                <!-- Indikator posisi data saat ini -->
                                <div class="absolute top-0 h-full w-2 z-20 transform -translate-x-1/2" style="left: {{ max(0, min(100, $position)) }}%; background-color: {{ $indicatorColor }};">
                                    <div class="absolute -top-6 left-1/2 transform -translate-x-1/2 text-xs font-bold whitespace-nowrap" style="color: {{ $indicatorColor }};">
                                        {{ number_format($value, ($key === 'ph' || $key === 'suhu') ? 1 : 0) }}{{ $param['unit'] }}
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex justify-between text-xs text-gray-400 mt-1">
                                <span>Min: {{ number_format($range['min'], ($key === 'ph' || $key === 'suhu') ? 1 : 0) }}{{ $param['unit'] }}</span>
                                <span class="text-green-400 font-bold">Optimal: {{ number_format($range['optimal'], ($key === 'ph' || $key === 'suhu') ? 1 : 0) }}{{ $param['unit'] }}</span>
                                <span>Max: {{ number_format($range['max'], ($key === 'ph' || $key === 'suhu') ? 1 : 0) }}{{ $param['unit'] }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="detail-card">
                <h3 class="font-bold text-gray-700 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-flask text-green-400"></i> Grafik pH
                </h3>
                <div id="chartPh" style="min-height: 280px;"></div>
            </div>
            <div class="detail-card">
                <h3 class="font-bold text-gray-700 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-droplet text-yellow-400"></i> Grafik TDS
                </h3>
                <div id="chartTds" style="min-height: 280px;"></div>
            </div>
            <div class="detail-card">
                <h3 class="font-bold text-gray-700 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-temperature-half text-red-400"></i> Grafik Suhu
                </h3>
                <div id="chartSuhu" style="min-height: 280px;"></div>
            </div>
            <div class="detail-card">
                <h3 class="font-bold text-gray-700 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-water text-blue-400"></i> Grafik Level Air
                </h3>
                <div id="chartAir" style="min-height: 280px;"></div>
            </div>
            <div class="detail-card md:col-span-2">
                <h3 class="font-bold text-gray-700 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-sun text-orange-400"></i> Grafik Cahaya
                </h3>
                <div id="chartCahaya" style="min-height: 280px;"></div>
            </div>
        </div>

    </div>

    <script>
        const toolNumber = {{ $toolNumber }};
        const labels = {!! json_encode($chartData['labels']) !!};
        
        // Simpan referensi chart untuk update
        let phChart, tdsChart, suhuChart, airChart, cahayaChart;

        const createChart = (id, name, data, color, yMin, yMax) => {
            var options = {
                series: [{ 
                    name: name, 
                    data: data 
                }],
                chart: { 
                    type: 'line', 
                    height: 280, 
                    toolbar: { show: false },
                    background: 'transparent',
                    zoom: { enabled: false },
                    animations: {
                        enabled: true,
                        easing: 'easeinout',
                        speed: 800
                    }
                },
                dataLabels: { enabled: false },
                stroke: { 
                    curve: 'smooth', 
                    width: 2, // PERTIPIS GARIS (dari 5 ke 2)
                    colors: [color],
                    lineCap: 'round'
                },
                fill: { 
                    type: 'solid',
                    opacity: 0.8,
                    colors: [color]
                },
                markers: {
                    size: 0,
                    hover: {
                        size: 5,
                        sizeOffset: 2
                    }
                },
                xaxis: { 
                    categories: labels, 
                    labels: { 
                        style: { 
                            fontSize: '11px',
                            colors: '#94a3b8',
                            fontFamily: 'Plus Jakarta Sans, sans-serif'
                        },
                        rotate: -45,
                        rotateAlways: false,
                        hideOverlappingLabels: true,
                        showDuplicates: false,
                        trim: true,
                        maxHeight: 60,
                        formatter: function(value) {
                            if (!value) return '';
                            // Format waktu lebih rapi: H:i
                            return value;
                        }
                    },
                    axisBorder: { 
                        color: '#334155',
                        strokeWidth: 1
                    },
                    axisTicks: { 
                        color: '#334155',
                        show: true
                    },
                    tooltip: {
                        enabled: false
                    }
                },
                yaxis: { 
                    min: yMin, 
                    max: yMax,
                    labels: {
                        style: {
                            colors: '#94a3b8',
                            fontSize: '11px',
                            fontFamily: 'Plus Jakarta Sans, sans-serif'
                        },
                        formatter: function(val) {
                            // Format angka lebih rapi
                            if (val >= 1000) {
                                return (val / 1000).toFixed(1) + 'k';
                            }
                            return val.toFixed(val % 1 === 0 ? 0 : 1);
                        }
                    },
                    axisBorder: { 
                        color: '#334155',
                        show: true
                    },
                    axisTicks: {
                        color: '#334155'
                    }
                },
                colors: [color],
                grid: {
                    borderColor: '#334155',
                    strokeDashArray: 4,
                    xaxis: {
                        lines: {
                            show: true
                        }
                    },
                    yaxis: {
                        lines: {
                            show: true
                        }
                    },
                    padding: {
                        top: 0,
                        right: 10,
                        bottom: 0,
                        left: 10
                    }
                },
                tooltip: {
                    theme: 'dark',
                    style: {
                        fontSize: '12px',
                        fontFamily: 'Plus Jakarta Sans, sans-serif'
                    },
                    x: {
                        format: 'HH:mm'
                    },
                    y: {
                        formatter: function(val) {
                            return val.toFixed(val % 1 === 0 ? 0 : 1);
                        }
                    },
                    marker: {
                        show: true
                    },
                    fixed: {
                        enabled: false
                    }
                },
                theme: {
                    mode: 'dark',
                    palette: 'palette1'
                }
            };
            var chart = new ApexCharts(document.querySelector(id), options);
            chart.render();
            return chart;
        }

        // Inisialisasi chart dengan range berdasarkan parameter ranges
        const chartRanges = {!! json_encode($chartRanges ?? [
            'ph' => ['min' => 0, 'max' => 14],
            'tds' => ['min' => 0, 'max' => 2000],
            'suhu' => ['min' => 0, 'max' => 40],
            'level_air' => ['min' => 0, 'max' => 100],
            'cahaya' => ['min' => 0, 'max' => 10000],
        ]) !!};
        
        phChart = createChart("#chartPh", "pH", {!! json_encode($chartData['ph']) !!}, '#10b981', chartRanges.ph.min, chartRanges.ph.max);
        tdsChart = createChart("#chartTds", "TDS", {!! json_encode($chartData['tds']) !!}, '#eab308', chartRanges.tds.min, chartRanges.tds.max);
        suhuChart = createChart("#chartSuhu", "Suhu", {!! json_encode($chartData['suhu']) !!}, '#ef4444', chartRanges.suhu.min, chartRanges.suhu.max);
        airChart = createChart("#chartAir", "Level Air", {!! json_encode($chartData['level_air']) !!}, '#3b82f6', chartRanges.level_air.min, chartRanges.level_air.max);
        cahayaChart = createChart("#chartCahaya", "Cahaya", {!! json_encode($chartData['cahaya']) !!}, '#f97316', chartRanges.cahaya.min, chartRanges.cahaya.max);

        // Fungsi untuk update data detail
        async function updateDetailData() {
            try {
                const response = await fetch(`/devices/${toolNumber}/detail-data`);
                const data = await response.json();
                
                // Update Status Terkini
                if (data.liveData) {
                    const liveData = data.liveData;
                    document.querySelector('.stat-box.bg-ph .stat-val').textContent = parseFloat(liveData.ph).toFixed(1);
                    document.querySelector('.stat-box.bg-tds .stat-val').innerHTML = liveData.tds + ' <span class="text-xs">ppm</span>';
                    document.querySelector('.stat-box.bg-temp .stat-val').textContent = parseFloat(liveData.suhu).toFixed(1) + '°C';
                    document.querySelector('.stat-box.bg-air .stat-val').textContent = liveData.level_air + '%';
                    const cahayaValue = liveData.cahaya > 0 && liveData.cahaya <= 100 ? liveData.cahaya * 100 : liveData.cahaya;
                    document.querySelector('.stat-box.bg-light .stat-val').innerHTML = Math.round(cahayaValue) + ' <span class="text-xs">lumens</span>';
                }
                
                // Update Chart
                if (data.chartData) {
                    const ranges = data.chartRanges || chartRanges;
                    
                    phChart.updateSeries([{ data: data.chartData.ph }]);
                    phChart.updateOptions({ 
                        xaxis: { categories: data.chartData.labels },
                        yaxis: { min: ranges.ph.min, max: ranges.ph.max }
                    });
                    
                    tdsChart.updateSeries([{ data: data.chartData.tds }]);
                    tdsChart.updateOptions({ 
                        xaxis: { categories: data.chartData.labels },
                        yaxis: { min: ranges.tds.min, max: ranges.tds.max }
                    });
                    
                    suhuChart.updateSeries([{ data: data.chartData.suhu }]);
                    suhuChart.updateOptions({ 
                        xaxis: { categories: data.chartData.labels },
                        yaxis: { min: ranges.suhu.min, max: ranges.suhu.max }
                    });
                    
                    airChart.updateSeries([{ data: data.chartData.level_air }]);
                    airChart.updateOptions({ 
                        xaxis: { categories: data.chartData.labels },
                        yaxis: { min: ranges.level_air.min, max: ranges.level_air.max }
                    });
                    
                    cahayaChart.updateSeries([{ data: data.chartData.cahaya }]);
                    cahayaChart.updateOptions({ 
                        xaxis: { categories: data.chartData.labels },
                        yaxis: { min: ranges.cahaya.min, max: ranges.cahaya.max }
                    });
                }
                
                // Update Parameter Status
                if (data.parameterStatus) {
                    const params = ['ph', 'tds', 'suhu', 'level_air', 'cahaya'];
                    const unitMap = {
                        'ph': '',
                        'tds': ' ppm',
                        'suhu': '°C',
                        'level_air': '%',
                        'cahaya': ' lumens'
                    };
                    
                    params.forEach(key => {
                        const status = data.parameterStatus[key];
                        if (status) {
                            const paramContainer = document.querySelector(`[data-param="${key}"]`);
                            if (!paramContainer) return;
                            
                            // Update nilai di header
                            const valueElement = paramContainer.querySelector('.text-right .text-lg.font-bold');
                            if (valueElement) {
                                const decimals = (key === 'ph' || key === 'suhu') ? 1 : 0;
                                valueElement.textContent = parseFloat(status.value).toFixed(decimals) + unitMap[key];
                            }
                            
                            // Update status badge
                            const statusElement = paramContainer.querySelector('.text-right .px-2.py-1.rounded');
                            if (statusElement) {
                                const statusClass = status.status === 'success' ? 'bg-green-500' : (status.status === 'warning' ? 'bg-yellow-500' : 'bg-red-500');
                                const statusText = status.status === 'success' ? 'Optimal' : (status.status === 'warning' ? 'Normal' : 'Bahaya');
                                statusElement.className = `ml-2 px-2 py-1 rounded text-xs font-bold ${statusClass} text-white`;
                                statusElement.textContent = statusText;
                            }
                            
                            // Update indikator posisi di progress bar
                            const indicator = paramContainer.querySelector('.absolute.w-2.z-20');
                            const indicatorLabel = indicator ? indicator.querySelector('.absolute.-top-6') : null;
                            if (indicator) {
                                const position = Math.max(0, Math.min(100, status.position));
                                indicator.style.left = position + '%';
                                
                                // Update label di atas indikator
                                if (indicatorLabel) {
                                    const decimals = (key === 'ph' || key === 'suhu') ? 1 : 0;
                                    indicatorLabel.textContent = parseFloat(status.value).toFixed(decimals) + unitMap[key];
                                }
                            }
                        }
                    });
                }
            } catch (error) {
                console.error('Error updating detail data:', error);
            }
        }

        // Auto-refresh setiap 10 detik
        setInterval(updateDetailData, 10000);
        
        // Update pertama kali setelah 1 detik
        setTimeout(updateDetailData, 1000);
    </script>
</x-app-layout>