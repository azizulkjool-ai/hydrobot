<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Grafik Sensor Real-time') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-6 flex justify-end">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                    <i class="fa-solid fa-clock mr-2"></i> Data 24 Jam Terakhir
                </span>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">Kadar pH Air</h3>
                    <div class="w-full" style="position: relative; height: 300px;">
                        <canvas id="phChart"></canvas>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">Kadar Nutrisi (TDS)</h3>
                    <div class="w-full" style="position: relative; height: 300px;">
                        <canvas id="tdsChart"></canvas>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 lg:col-span-2">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">Suhu Air (°C)</h3>
                    <div class="w-full" style="position: relative; height: 300px;">
                        <canvas id="suhuChart"></canvas>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // Ambil data yang dikirim dari Controller
        const labels = {!! json_encode($labels) !!};
        const phData = {!! json_encode($phData) !!};
        const tdsData = {!! json_encode($tdsData) !!};
        const suhuData = {!! json_encode($suhuData) !!};

        // Konfigurasi Umum
        const commonOptions = {
            responsive: true,
            maintainAspectRatio: false, // Wajib false agar mengikuti tinggi container yang kita set (300px)
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: {
                legend: { position: 'bottom' }
            },
            scales: {
                x: { 
                    grid: { display: false },
                    ticks: { maxTicksLimit: 10 } // Batasi label sumbu X biar gak dempet
                },
                y: { beginAtZero: false }
            },
            animation: {
                duration: 1000 // Animasi halus 1 detik
            }
        };

        // 1. Render Grafik pH
        new Chart(document.getElementById('phChart'), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'pH Level',
                    data: phData,
                    borderColor: 'rgb(16, 185, 129)', // Emerald 500
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    borderWidth: 2,
                    tension: 0.4, // Garis melengkung
                    fill: true,
                    pointRadius: 0, // Hilangkan titik-titik biar lebih ringan (kurangi lag)
                    pointHoverRadius: 4
                }]
            },
            options: commonOptions
        });

        // 2. Render Grafik TDS
        new Chart(document.getElementById('tdsChart'), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'TDS (ppm)',
                    data: tdsData,
                    borderColor: 'rgb(245, 158, 11)', // Amber 500
                    backgroundColor: 'rgba(245, 158, 11, 0.1)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true,
                    pointRadius: 0,
                    pointHoverRadius: 4
                }]
            },
            options: commonOptions
        });

        // 3. Render Grafik Suhu
        new Chart(document.getElementById('suhuChart'), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Suhu Air (°C)',
                    data: suhuData,
                    borderColor: 'rgb(59, 130, 246)', // Blue 500
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true,
                    pointRadius: 0,
                    pointHoverRadius: 4
                }]
            },
            options: commonOptions
        });
    </script>
</x-app-layout>