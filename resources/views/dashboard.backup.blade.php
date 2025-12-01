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
            display: flex; flex-direction: column; justify-content: space-between;
        }
        .modern-card:hover { transform: translateY(-3px); border-color: rgba(16, 185, 129, 0.3); }
        
        .welcome-banner {
            background: linear-gradient(135deg, #064e3b 0%, #065f46 50%, #047857 100%);
            color: white !important; border-radius: 24px; position: relative; overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .card-title { font-size: 0.85rem; font-weight: 700; color: #f1f5f9; display: flex; align-items: center; gap: 8px; margin-bottom: 5px; text-transform: uppercase; letter-spacing: 0.05em; }
        .chart-box { min-height: 160px; display: flex; align-items: center; justify-content: center; }
        
        .ideal-info {
            font-size: 0.7rem; color: #94a3b8; text-align: center; margin-top: -10px;
            background: rgba(255,255,255,0.05); padding: 4px 8px; border-radius: 8px;
            display: inline-block; align-self: center;
        }
        .ideal-val { color: #fff; font-weight: bold; }

        .custom-scroll::-webkit-scrollbar { width: 4px; }
        .custom-scroll::-webkit-scrollbar-track { background: #1e293b; }
        .custom-scroll::-webkit-scrollbar-thumb { background: #475569; border-radius: 4px; }
        
        .sort-select {
            background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255,255,255,0.1);
            color: #94a3b8; font-size: 0.75rem; padding: 4px 8px; border-radius: 8px; outline: none; cursor: pointer;
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        window.chartData = {!! json_encode($chartData) !!};
        window.routes = { 
            alerts: "{{ route('dashboard.alerts') }}", 
            chartData: "{{ route('dashboard.chart-data') }}",
            harvest: "{{ route('dashboard.harvest-history') }}"
        };
    </script>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            <div class="welcome-banner p-6 shadow-lg flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="relative z-10">
                    <h3 class="text-2xl font-bold mb-1 tracking-tight text-white">Halo, {{ Auth::user()->name }}! 🌾</h3>
                    <p class="text-green-100 text-sm opacity-90">Semua sensor berjalan normal.</p>
                </div>
                <a href="{{ route('devices.index') }}" class="relative z-10 bg-white/10 backdrop-blur-md border border-white/20 text-white px-6 py-2 rounded-xl font-bold hover:bg-white/20 transition text-sm flex items-center gap-2">
                    <i class="fa-solid fa-layer-group"></i> Kelola Perangkat
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                
                <div class="lg:col-span-3 grid grid-cols-1 md:grid-cols-3 gap-4">
                    
                    <div class="modern-card p-4">
                        <h4 class="card-title"><span class="w-2 h-2 rounded-full bg-green-500"></span> pH Air</h4>
                        <div class="chart-box" id="phChart"></div>
                    </div>

                    <div class="modern-card p-4">
                        <h4 class="card-title"><span class="w-2 h-2 rounded-full bg-yellow-500"></span> Nutrisi (TDS)</h4>
                        <div class="chart-box" id="tdsChart"></div>
                    </div>

                    <div class="modern-card p-4">
                        <h4 class="card-title"><span class="w-2 h-2 rounded-full bg-purple-500"></span> Kelembapan</h4>
                        <div class="chart-box" id="humidityChart"></div>
                    </div>

                    <div class="modern-card p-4 md:col-span-3">
                        <div class="flex justify-between items-center mb-2">
                            <h4 class="card-title"><span class="w-2 h-2 rounded-full bg-blue-500"></span> Monitoring Suhu (°C)</h4>
                            <div class="flex gap-3">
                                <span class="text-[10px] text-gray-400 flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-blue-500"></span> Air</span>
                                <span class="text-[10px] text-gray-400 flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-red-500"></span> Udara</span>
                            </div>
                        </div>
                        <div id="tempChart" style="min-height: 250px;"></div>
                    </div>

                </div>

                <div class="lg:col-span-1 flex flex-col gap-6">
                    <div class="modern-card h-full">
                        <div class="p-5 border-b border-gray-700 flex flex-col gap-3">
                            <div class="flex justify-between items-center">
                                <h3 class="card-title"><i class="fa-solid fa-clock-rotate-left text-gray-400"></i> Riwayat Panen</h3>
                                <a href="{{ route('export.data') }}" class="text-[10px] bg-gray-700 hover:bg-green-600 text-white px-2 py-1 rounded transition" title="Export CSV">
                                    <i class="fa-solid fa-download"></i>
                                </a>
                            </div>
                            <select id="harvestSort" onchange="fetchHarvestHistory()" class="sort-select w-full">
                                <option value="terbaru">Terbaru</option>
                                <option value="terlama">Terlama</option>
                                <option value="a-z">Nama (A-Z)</option>
                                <option value="z-a">Nama (Z-A)</option>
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
        const getLastValue = (arr) => (!arr || arr.length === 0) ? 0 : parseFloat(arr[arr.length - 1]);

        // --- CONFIG CHART ---
        const gaugeOptions = {
            chart: { type: 'radialBar', height: 200, offsetY: -10 },
            plotOptions: {
                radialBar: {
                    startAngle: -90, endAngle: 90,
                    track: { background: "#334155", strokeWidth: '97%' },
                    dataLabels: { name: { show: false }, value: { offsetY: -5, fontSize: '20px', color: '#fff', formatter: (val) => val } }
                }
            },
            fill: { type: 'gradient', gradient: { shade: 'dark', type: 'horizontal', colorStops: [ { offset: 0, color: '#EF4444' }, { offset: 50, color: '#10B981' }, { offset: 100, color: '#8B5CF6' } ] } },
            labels: ['pH'], min: 0, max: 14 
        };

        var phChart = new ApexCharts(document.querySelector("#phChart"), { ...gaugeOptions, series: [getLastValue(window.chartData.ph)] });
        phChart.render();

        var tdsChart = new ApexCharts(document.querySelector("#tdsChart"), {
            series: [getLastValue(window.chartData.tds)],
            chart: { height: 200, type: 'radialBar' },
            plotOptions: {
                radialBar: {
                    hollow: { size: '60%', background: 'transparent' },
                    track: { background: "#334155" },
                    dataLabels: {
                        name: { show: true, color: '#94a3b8', fontSize: '11px', offsetY: 20 },
                        value: { show: true, color: '#fbbf24', fontSize: '18px', fontWeight: 'bold', offsetY: -10 }
                    }
                }
            },
            fill: { type: 'solid', colors: ['#fbbf24'] },
            colors: ['#fbbf24'], labels: ['PPM'], max: 2000
        });
        tdsChart.render();

        var humChart = new ApexCharts(document.querySelector("#humidityChart"), {
            series: [getLastValue(window.chartData.kelembapan)],
            chart: { height: 200, type: 'radialBar' },
            plotOptions: {
                radialBar: {
                    startAngle: 0, endAngle: 360,
                    hollow: { margin: 0, size: '65%', background: 'transparent' },
                    track: { background: "#334155" },
                    dataLabels: {
                        showOn: 'always',
                        name: { show: true, color: '#a855f7', fontSize: '11px', offsetY: 20 },
                        value: { color: '#ffffff', fontSize: '18px', show: true, offsetY: -10, formatter: (val) => val + "%" }
                    }
                }
            },
            stroke: { lineCap: 'round' }, 
            fill: { type: 'solid', colors: ['#a855f7'] },
            colors: ['#a855f7'], labels: ['RH %'],
        });
        humChart.render();

        var tempChart = new ApexCharts(document.querySelector("#tempChart"), {
            series: [{ name: 'Suhu Air', data: window.chartData.suhu_air }, { name: 'Suhu Udara', data: window.chartData.suhu_udara }],
            chart: { type: 'area', height: 250, toolbar: { show: false }, background: 'transparent' },
            colors: ['#3B82F6', '#EF4444'], stroke: { curve: 'smooth', width: 2 },
            dataLabels: { enabled: false },
            fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.7, opacityTo: 0.1, stops: [0, 90, 100] } },
            xaxis: { categories: window.chartData.labels, axisBorder: { show: false }, axisTicks: { show: false }, labels: { style: { colors: '#94a3b8', fontSize: '10px' } }, tooltip: { enabled: false } },
            yaxis: { labels: { style: { colors: '#94a3b8' } } }, grid: { borderColor: '#334155', strokeDashArray: 3 },
            legend: { show: false }, theme: { mode: 'dark' }, tooltip: { theme: 'dark', x: { show: true }, y: { formatter: (val) => val + " °C" } }
        });
        tempChart.render();

        // --- UPDATE REALTIME SETIAP 15 DETIK ---
        async function updateDashboard() {
            try {
                // A. Update Notifikasi Lonceng (Sekaligus Create Data Baru di Server)
                const alertRes = await fetch(window.routes.alerts);
                const alertHtml = await alertRes.text();
                const bellContainer = document.getElementById('bell-container');
                const bellBadge = document.getElementById('bell-badge');
                
                if (bellContainer) {
                    bellContainer.innerHTML = alertHtml.replace(/p-4/g, 'p-3');
                    if (!alertHtml.includes('Semua alat aman')) {
                        if(bellBadge) bellBadge.classList.remove('hidden');
                    } else {
                        if(bellBadge) bellBadge.classList.add('hidden');
                    }
                }

                // B. Update Grafik (Ambil data terbaru yang barusan dibuat)
                const chartRes = await fetch(window.routes.chartData);
                const data = await chartRes.json();
                
                phChart.updateSeries([data.ph[data.ph.length - 1]]);
                tdsChart.updateSeries([data.tds[data.tds.length - 1]]);
                humChart.updateSeries([data.kelembapan[data.kelembapan.length - 1]]);
                tempChart.updateOptions({ xaxis: { categories: data.labels } });
                tempChart.updateSeries([{ name: 'Suhu Air', data: data.suhu_air }, { name: 'Suhu Udara', data: data.suhu_udara }]);

            } catch (e) { console.error('Sync error', e); }
        }

        // --- SORTING RIWAYAT PANEN ---
        async function fetchHarvestHistory() {
            const sortValue = document.getElementById('harvestSort').value;
            try {
                const res = await fetch(`${window.routes.harvest}?sort=${sortValue}`);
                const html = await res.text();
                document.getElementById('harvest-list-body').innerHTML = html;
            } catch (e) { console.error('Sort error', e); }
        }
        // --- HAPUS RIWAYAT (AJAX) ---
        window.deleteHarvest = async function(url) {
            if(!confirm('Yakin ingin menghapus riwayat panen ini? Data tidak bisa dikembalikan.')) return;

            try {
                await fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}",
                        'Content-Type': 'application/json'
                    }
                });
                
                // Refresh list setelah dihapus
                fetchHarvestHistory();
                
            } catch (error) {
                alert('Gagal menghapus data.');
                console.error(error);
            }
        }
        // Update setiap 15000ms (15 Detik)
        setInterval(updateDashboard, 15000);
    </script>
</x-app-layout>