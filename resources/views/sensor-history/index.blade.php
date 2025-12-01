<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 hidden">Riwayat Data Sensor</h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Back Link -->
        <a href="{{ route('devices.index') }}" class="inline-flex items-center text-sm text-gray-400 hover:text-white mb-6 transition">
            <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Devices
        </a>

        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-white mb-1">Riwayat Data Sensor</h1>
            <p class="text-sm text-gray-400">Lihat dan ekspor data sensor historis</p>
        </div>

        <!-- Filter Section -->
        <div class="bg-gray-800/50 rounded-xl p-6 border border-gray-700 mb-6">
            <h3 class="text-lg font-bold text-white mb-4">Filter Data</h3>
            
            <form method="GET" action="{{ route('sensor-history.index') }}" id="filterForm">
                <input type="hidden" name="tool" value="{{ request('tool') }}">
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <!-- Pilih Meja/Sensor -->
                    <div>
                        <label class="block text-sm text-gray-400 mb-2">Pilih Meja/Sensor</label>
                        <select name="tool_filter" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            @foreach($activeBatches as $batch)
                                <option value="{{ $batch->tool_number }}" {{ $selectedTool == $batch->tool_number ? 'selected' : '' }}>
                                    Meja #{{ $batch->tool_number }} - {{ $batch->jenis_tanaman }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Tanggal Mulai -->
                    <div>
                        <label class="block text-sm text-gray-400 mb-2">Tanggal Mulai</label>
                        <input type="date" name="start_date" value="{{ $startDate ?? date('Y-m-d') }}" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    </div>

                    <!-- Tanggal Akhir -->
                    <div>
                        <label class="block text-sm text-gray-400 mb-2">Tanggal Akhir</label>
                        <input type="date" name="end_date" value="{{ $endDate ?? date('Y-m-d') }}" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    </div>
                </div>

                <!-- Sensor yang Ditampilkan -->
                <div class="mb-4">
                    <label class="block text-sm text-gray-400 mb-2">Sensor yang Ditampilkan</label>
                    <div class="flex flex-wrap gap-4">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="sensors[]" value="ph" {{ in_array('ph', $sensors) ? 'checked' : '' }} class="w-4 h-4 text-green-600 bg-gray-700 border-gray-600 rounded focus:ring-green-500">
                            <span class="ml-2 text-sm text-white">pH</span>
                        </label>
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="sensors[]" value="tds" {{ in_array('tds', $sensors) ? 'checked' : '' }} class="w-4 h-4 text-green-600 bg-gray-700 border-gray-600 rounded focus:ring-green-500">
                            <span class="ml-2 text-sm text-white">TDS</span>
                        </label>
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="sensors[]" value="suhu" {{ in_array('suhu', $sensors) ? 'checked' : '' }} class="w-4 h-4 text-green-600 bg-gray-700 border-gray-600 rounded focus:ring-green-500">
                            <span class="ml-2 text-sm text-white">Suhu</span>
                        </label>
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="sensors[]" value="level_air" {{ in_array('level_air', $sensors) ? 'checked' : '' }} class="w-4 h-4 text-green-600 bg-gray-700 border-gray-600 rounded focus:ring-green-500">
                            <span class="ml-2 text-sm text-white">Level Air</span>
                        </label>
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="sensors[]" value="cahaya" {{ in_array('cahaya', $sensors) ? 'checked' : '' }} class="w-4 h-4 text-green-600 bg-gray-700 border-gray-600 rounded focus:ring-green-500">
                            <span class="ml-2 text-sm text-white">Cahaya</span>
                        </label>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-3">
                    <button type="submit" class="px-4 py-2 bg-green-600 hover:bg-green-500 text-white rounded-lg font-bold transition flex items-center gap-2">
                        <i class="fa-solid fa-filter"></i> Terapkan Filter
                    </button>
                    <button type="button" onclick="resetFilter()" class="px-4 py-2 bg-red-600 hover:bg-red-500 text-white rounded-lg font-bold transition flex items-center gap-2">
                        <i class="fa-solid fa-rotate"></i> Reset
                    </button>
                </div>
            </form>
        </div>

        <!-- Export Buttons -->
        <div class="flex gap-3 mb-6">
            <a href="{{ route('sensor-history.export', array_merge(['format' => 'csv', 'tool' => $selectedTool, 'start_date' => $startDate, 'end_date' => $endDate], request()->only('sensors'))) }}" class="px-4 py-2 bg-gray-700 hover:bg-gray-600 rounded-lg font-bold transition flex items-center gap-2">
                <i class="fa-solid fa-file-csv text-green-400"></i> <span class="text-white">Export</span> <span class="text-green-400">CSV</span>
            </a>
            <a href="{{ route('sensor-history.export', array_merge(['format' => 'excel', 'tool' => $selectedTool, 'start_date' => $startDate, 'end_date' => $endDate], request()->only('sensors'))) }}" class="px-4 py-2 bg-gray-700 hover:bg-gray-600 rounded-lg font-bold transition flex items-center gap-2">
                <i class="fa-solid fa-file-excel text-green-400"></i> <span class="text-white">Export</span> <span class="text-green-400">Excel</span>
            </a>
            <a href="{{ route('sensor-history.export', array_merge(['format' => 'pdf', 'tool' => $selectedTool, 'start_date' => $startDate, 'end_date' => $endDate], request()->only('sensors'))) }}" class="px-4 py-2 bg-gray-700 hover:bg-gray-600 rounded-lg font-bold transition flex items-center gap-2">
                <i class="fa-solid fa-file-pdf text-red-400"></i> <span class="text-white">Export</span> <span class="text-red-400">PDF</span>
            </a>
        </div>

        @if($selectedBatch)
            <!-- Grafik Riwayat Data Sensor -->
            @if(isset($chartData) && !empty($chartData['labels']))
            <div class="bg-gray-800/50 rounded-xl border border-gray-700 mb-6 overflow-hidden">
                <div class="p-5 border-b border-gray-700 bg-gray-800/80">
                    <h3 class="text-lg font-bold text-white mb-1">Grafik Riwayat Data Sensor</h3>
                    <p class="text-sm text-gray-400">Total {{ $totalData }} data</p>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @if(in_array('ph', $sensors))
                        <div class="bg-gray-900/50 rounded-lg p-4 border border-gray-700/50">
                            <h4 class="text-sm font-bold text-white mb-3 flex items-center gap-2">
                                <i class="fa-solid fa-flask text-green-400"></i> Grafik pH
                            </h4>
                            <div id="chartPhHistory" style="min-height: 280px;"></div>
                        </div>
                        @endif
                        
                        @if(in_array('tds', $sensors))
                        <div class="bg-gray-900/50 rounded-lg p-4 border border-gray-700/50">
                            <h4 class="text-sm font-bold text-white mb-3 flex items-center gap-2">
                                <i class="fa-solid fa-droplet text-yellow-400"></i> Grafik TDS
                            </h4>
                            <div id="chartTdsHistory" style="min-height: 280px;"></div>
                        </div>
                        @endif
                        
                        @if(in_array('suhu', $sensors))
                        <div class="bg-gray-900/50 rounded-lg p-4 border border-gray-700/50">
                            <h4 class="text-sm font-bold text-white mb-3 flex items-center gap-2">
                                <i class="fa-solid fa-temperature-half text-red-400"></i> Grafik Suhu
                            </h4>
                            <div id="chartSuhuHistory" style="min-height: 280px;"></div>
                        </div>
                        @endif
                        
                        @if(in_array('level_air', $sensors))
                        <div class="bg-gray-900/50 rounded-lg p-4 border border-gray-700/50">
                            <h4 class="text-sm font-bold text-white mb-3 flex items-center gap-2">
                                <i class="fa-solid fa-water text-blue-400"></i> Grafik Level Air
                            </h4>
                            <div id="chartAirHistory" style="min-height: 280px;"></div>
                        </div>
                        @endif
                        
                        @if(in_array('cahaya', $sensors))
                        <div class="md:col-span-2 bg-gray-900/50 rounded-lg p-4 border border-gray-700/50">
                            <h4 class="text-sm font-bold text-white mb-3 flex items-center gap-2">
                                <i class="fa-solid fa-sun text-orange-400"></i> Grafik Cahaya
                            </h4>
                            <div id="chartCahayaHistory" style="min-height: 280px;"></div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            <!-- Device Status -->
            <div class="bg-green-500/20 border border-green-500/50 rounded-lg p-4 mb-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-bold text-white">Meja #{{ $selectedBatch->tool_number }} - {{ $selectedBatch->jenis_tanaman }}</h3>
                        <p class="text-sm text-gray-400">Tanggal Tanam: {{ $selectedBatch->tanggal_tanam ? Carbon\Carbon::parse($selectedBatch->tanggal_tanam)->format('d/m/Y') : '-' }}</p>
                    </div>
                    <span class="px-3 py-1 bg-green-500 text-white rounded-full text-sm font-bold">Aktif</span>
                </div>
            </div>

            <!-- Data Table -->
            <div class="bg-gray-800/50 rounded-xl border border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-700">
                    <h3 class="text-lg font-bold text-white">Data Sensor ({{ $totalData }} total data)</h3>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-700/50">
                            <tr>
                                <th class="px-4 py-3 text-left text-sm font-bold text-white">Tanggal & Waktu</th>
                                @if(in_array('ph', $sensors))
                                    <th class="px-4 py-3 text-left text-sm font-bold text-white">pH</th>
                                @endif
                                @if(in_array('tds', $sensors))
                                    <th class="px-4 py-3 text-left text-sm font-bold text-white">TDS (ppm)</th>
                                @endif
                                @if(in_array('suhu', $sensors))
                                    <th class="px-4 py-3 text-left text-sm font-bold text-white">Suhu (°C)</th>
                                @endif
                                @if(in_array('level_air', $sensors))
                                    <th class="px-4 py-3 text-left text-sm font-bold text-white">Level Air (%)</th>
                                @endif
                                @if(in_array('cahaya', $sensors))
                                    <th class="px-4 py-3 text-left text-sm font-bold text-white">Cahaya (lumens)</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sensorData as $data)
                                <tr class="border-b border-gray-700 hover:bg-gray-700/30 transition">
                                    <td class="px-4 py-3 text-sm text-gray-300">
                                        {{ $data->created_at->format('d/m/Y H:i:s') }}
                                    </td>
                                    @if(in_array('ph', $sensors))
                                        <td class="px-4 py-3 text-sm text-gray-300">{{ number_format($data->ph, 1) }}</td>
                                    @endif
                                    @if(in_array('tds', $sensors))
                                        <td class="px-4 py-3 text-sm text-gray-300">{{ number_format($data->tds, 0) }}</td>
                                    @endif
                                    @if(in_array('suhu', $sensors))
                                        <td class="px-4 py-3 text-sm text-gray-300">{{ number_format($data->suhu, 1) }}</td>
                                    @endif
                                    @if(in_array('level_air', $sensors))
                                        <td class="px-4 py-3 text-sm text-gray-300">{{ number_format($data->level_air, 0) }}</td>
                                    @endif
                                    @if(in_array('cahaya', $sensors))
                                        <td class="px-4 py-3 text-sm text-gray-300">{{ number_format($data->cahaya, 0) }}</td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ count($sensors) + 1 }}" class="px-4 py-8 text-center text-gray-400">
                                        Tidak ada data sensor
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="p-4 border-t border-gray-700">
                    <div class="flex justify-between items-center flex-wrap gap-4">
                        <p class="text-sm text-gray-400">
                            Showing {{ $sensorData->firstItem() ?? 0 }} to {{ $sensorData->lastItem() ?? 0 }} of {{ $totalData }} results
                        </p>
                        <div class="flex gap-2">
                            @if($sensorData->onFirstPage())
                                <span class="px-3 py-1 bg-gray-700 text-gray-500 rounded cursor-not-allowed">&lt;</span>
                            @else
                                <a href="{{ $sensorData->appends(request()->query())->previousPageUrl() }}" class="px-3 py-1 bg-gray-700 hover:bg-gray-600 text-white rounded transition">&lt;</a>
                            @endif
                            
                            @foreach($sensorData->getUrlRange(1, min(3, $sensorData->lastPage())) as $page => $url)
                                @if($page == $sensorData->currentPage())
                                    <span class="px-3 py-1 bg-green-600 text-white rounded font-bold">{{ $page }}</span>
                                @else
                                    <a href="{{ $sensorData->appends(request()->query())->url($page) }}" class="px-3 py-1 bg-gray-700 hover:bg-gray-600 text-white rounded transition">{{ $page }}</a>
                                @endif
                            @endforeach
                            
                            @if($sensorData->hasMorePages())
                                <a href="{{ $sensorData->appends(request()->query())->nextPageUrl() }}" class="px-3 py-1 bg-gray-700 hover:bg-gray-600 text-white rounded transition">&gt;</a>
                            @else
                                <span class="px-3 py-1 bg-gray-700 text-gray-500 rounded cursor-not-allowed">&gt;</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-gray-800/50 rounded-xl p-12 text-center border border-gray-700">
                <i class="fa-solid fa-inbox text-4xl text-gray-600 mb-4"></i>
                <p class="text-gray-400">Tidak ada meja aktif. Silakan mulai menanam terlebih dahulu.</p>
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        function resetFilter() {
            // Reset form to default values
            document.getElementById('filterForm').reset();
            // Set default to today
            const today = new Date().toISOString().split('T')[0];
            document.querySelector('input[name="start_date"]').value = today;
            document.querySelector('input[name="end_date"]').value = today;
            // Check all sensors by default
            document.querySelectorAll('input[name="sensors[]"]').forEach(cb => cb.checked = true);
            // Submit form
            document.getElementById('filterForm').submit();
        }

        @if(isset($chartData) && !empty($chartData['labels']) && $selectedBatch)
        // Initialize charts for sensor history
        const chartDataHistory = {!! json_encode($chartData) !!};
        const sensorsActive = {!! json_encode($sensors) !!};

        const createHistoryChart = (id, name, data, color, yMin, yMax) => {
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
                    width: 2, // SAMA DENGAN DETAIL
                    colors: [color], // WARNA SESUAI SENSOR
                    lineCap: 'round'
                },
                fill: { 
                    type: 'solid', // SAMA DENGAN DETAIL (NO GRADIENT)
                    opacity: 0.8, // SAMA DENGAN DETAIL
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
                    categories: chartDataHistory.labels,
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
                colors: [color], // WARNA SESUAI SENSOR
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
                    custom: function({series, seriesIndex, dataPointIndex, w}) {
                        const value = series[seriesIndex][dataPointIndex];
                        
                        // Pastikan data tersedia
                        if (!chartDataHistory.timestamps || !chartDataHistory.hariNumbers || 
                            dataPointIndex >= chartDataHistory.timestamps.length) {
                            return '<div class="px-3 py-2">' +
                                   '<div class="font-bold text-white">' + name + ': ' + value.toFixed(1) + '</div>' +
                                   '</div>';
                        }
                        
                        const timestamp = chartDataHistory.timestamps[dataPointIndex];
                        const hariNumber = chartDataHistory.hariNumbers[dataPointIndex];
                        
                        // Format timestamp ke jam (handle string atau Date object)
                        let date;
                        if (typeof timestamp === 'string') {
                            date = new Date(timestamp);
                        } else {
                            date = timestamp;
                        }
                        
                        const jam = String(date.getHours()).padStart(2, '0') + ':' + String(date.getMinutes()).padStart(2, '0');
                        
                        // Gunakan nama sensor dari parameter function
                        // Tentukan unit berdasarkan nama sensor
                        let unit = '';
                        if (name === 'pH') {
                            unit = '';
                        } else if (name === 'TDS') {
                            unit = ' ppm';
                        } else if (name === 'Suhu') {
                            unit = ' °C';
                        } else if (name === 'Level Air') {
                            unit = ' %';
                        } else if (name === 'Cahaya') {
                            unit = ' lumens';
                        }
                        
                        // Format nilai
                        const formattedValue = value % 1 === 0 ? value.toFixed(0) : value.toFixed(1);
                        
                        return '<div class="px-3 py-2">' +
                               '<div class="font-bold text-white mb-1">' + name + ': ' + formattedValue + unit + '</div>' +
                               '<div class="text-xs text-gray-300 mt-1">Jam: ' + jam + '</div>' +
                               '<div class="text-xs text-gray-300">Hari ke-' + hariNumber + '</div>' +
                               '</div>';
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

        // Determine ranges for each sensor
        const getRange = (data, defaultMin, defaultMax) => {
            if (!data || data.length === 0) {
                return { min: defaultMin, max: defaultMax };
            }
            const min = Math.min(...data);
            const max = Math.max(...data);
            const padding = (max - min) * 0.1 || 1;
            return {
                min: Math.max(0, Math.floor(min - padding)),
                max: Math.ceil(max + padding)
            };
        };

        // Create charts for active sensors
        @if(in_array('ph', $sensors))
        const phRange = getRange(chartDataHistory.ph, 0, 14);
        createHistoryChart("#chartPhHistory", "pH", chartDataHistory.ph, '#10b981', phRange.min, phRange.max);
        @endif

        @if(in_array('tds', $sensors))
        const tdsRange = getRange(chartDataHistory.tds, 0, 2000);
        createHistoryChart("#chartTdsHistory", "TDS", chartDataHistory.tds, '#eab308', tdsRange.min, tdsRange.max);
        @endif

        @if(in_array('suhu', $sensors))
        const suhuRange = getRange(chartDataHistory.suhu, 0, 40);
        createHistoryChart("#chartSuhuHistory", "Suhu", chartDataHistory.suhu, '#ef4444', suhuRange.min, suhuRange.max);
        @endif

        @if(in_array('level_air', $sensors))
        const airRange = getRange(chartDataHistory.level_air, 0, 100);
        createHistoryChart("#chartAirHistory", "Level Air", chartDataHistory.level_air, '#3b82f6', airRange.min, airRange.max);
        @endif

        @if(in_array('cahaya', $sensors))
        const cahayaRange = getRange(chartDataHistory.cahaya, 0, 10000);
        createHistoryChart("#chartCahayaHistory", "Cahaya", chartDataHistory.cahaya, '#f97316', cahayaRange.min, cahayaRange.max);
        @endif
        @endif
    </script>
</x-app-layout>
