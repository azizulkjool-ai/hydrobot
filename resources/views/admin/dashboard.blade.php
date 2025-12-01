<x-app-layout>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        
        body { background-color: #0F172A !important; color: white; font-family: 'Plus Jakarta Sans', sans-serif; }
        
        /* Glass Card */
        .glass-card {
            background: linear-gradient(127.09deg, rgba(6, 11, 40, 0.94) 19.41%, rgba(10, 14, 35, 0.49) 76.65%);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
        }

        .icon-box {
            background: linear-gradient(126.97deg, #060C29 28.26%, rgba(4, 12, 48, 0.5) 91.2%);
            border-radius: 12px;
            box-shadow: inset 0 0 10px rgba(255, 255, 255, 0.05);
        }

        .table-header { background: rgba(255, 255, 255, 0.03); }
        .chart-container { height: 300px; }
        [data-aos] { opacity: 0; transition: opacity 0.5s ease-out; }
    </style>

    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-white leading-tight">{{ __('Admin Overview') }}</h2>
            <p class="text-xs text-gray-400 mt-1">Pantau kinerja bisnis dan aktivitas petani.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <div class="flex justify-end" data-aos="fade-down">
                <a href="{{ route('admin.sales.export') }}" class="bg-blue-600 hover:bg-blue-500 text-white text-sm px-5 py-2.5 rounded-xl flex items-center gap-2 shadow-lg shadow-blue-500/30 transition-all transform hover:scale-105">
                    <i class="fa-solid fa-file-csv"></i> Export Data Penjualan
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="glass-card p-5 flex justify-between items-center" data-aos="fade-up" data-aos-delay="50">
                    <div>
                        <p class="text-gray-400 text-sm font-medium mb-1">Total Penjualan</p>
                        <h3 id="stat-revenue" class="text-3xl font-bold text-white">{{ $stats['revenue'] }}</h3>
                        <span class="text-green-400 text-xs font-bold">+<span id="stat-petani">{{ $stats['count_petani'] }}</span> Unit Terjual</span>
                    </div>
                    <div class="icon-box w-14 h-14 flex items-center justify-center text-blue-500 text-2xl"><i class="fa-solid fa-wallet"></i></div>
                </div>

                <div class="glass-card p-5 flex justify-between items-center" data-aos="fade-up" data-aos-delay="100">
                    <div>
                        <p class="text-gray-400 text-sm font-medium mb-1">Total Pengguna</p>
                        <h3 id="stat-users" class="text-3xl font-bold text-white">{{ $stats['total_users'] }}</h3>
                        <span class="text-green-400 text-xs font-bold">+<span id="stat-new-users">{{ $stats['new_users'] }}</span> hari ini</span>
                    </div>
                    <div class="icon-box w-14 h-14 flex items-center justify-center text-blue-500 text-2xl"><i class="fa-solid fa-users"></i></div>
                </div>

                <div class="glass-card p-5 flex justify-between items-center" data-aos="fade-up" data-aos-delay="150">
                    <div>
                        <p class="text-gray-400 text-sm font-medium mb-1">Alat Aktif</p>
                        <h3 id="stat-active-devices" class="text-3xl font-bold text-white">{{ $stats['active_devices'] }}</h3>
                        <span class="text-blue-400 text-xs font-bold"><span id="stat-active-farmers">{{ $stats['active_farmers'] }}</span> Petani menanam</span>
                    </div>
                    <div class="icon-box w-14 h-14 flex items-center justify-center text-green-400 text-2xl relative"><i class="fa-solid fa-plug"></i></div>
                </div>

                <div class="glass-card p-5 flex justify-between items-center cursor-pointer hover:bg-white/5 transition" onclick="window.location='{{ route('admin.inbox.index') }}'" data-aos="fade-up" data-aos-delay="200">
                    <div>
                        <p class="text-gray-400 text-sm font-medium mb-1">Support Inbox</p>
                        <h3 class="text-lg font-bold text-white">Cek Pesan Bantuan</h3>
                        <span class="text-blue-400 text-xs font-bold">Moderasi aktif</span>
                    </div>
                    <div class="icon-box w-14 h-14 flex items-center justify-center text-white bg-blue-600 rounded-xl shadow-lg shadow-blue-500/40 text-2xl transition-transform hover:scale-105">
                        <i class="fa-solid fa-inbox"></i>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="glass-card p-6" data-aos="fade-up" data-aos-delay="300">
                    <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-chart-line text-blue-500"></i> Tren Penjualan (6 Bulan)
                    </h3>
                    <div class="relative chart-container">
                        <canvas id="salesChart"></canvas>
                    </div>
                </div>
                <div class="glass-card p-6" data-aos="fade-up" data-aos-delay="400">
                    <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-seedling text-green-500"></i> Aktivitas Petani vs Panen
                    </h3>
                    <div class="relative chart-container">
                        <canvas id="activityChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="glass-card p-6" data-aos="fade-up" data-aos-delay="500">
                <h3 class="text-lg font-bold text-white mb-6">Manajemen Pengguna</h3>
                <div class="overflow-x-auto rounded-lg">
                    <table class="w-full text-sm text-left text-gray-400">
                        <thead class="text-xs text-gray-500 uppercase table-header border-b border-gray-700">
                            <tr>
                                <th class="px-6 py-3">Nama User</th>
                                <th class="px-6 py-3">Email</th>
                                <th class="px-6 py-3">Role</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3">Ubah Role</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($usersList as $user)
                            <tr class="border-b border-gray-800 hover:bg-white/5 transition">
                                <td class="px-6 py-4 font-medium text-white flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-blue-600 to-blue-400 flex items-center justify-center text-xs font-bold text-white">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    {{ $user->name }}
                                </td>
                                <td class="px-6 py-4">{{ $user->email }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $user->role=='admin'?'bg-red-500/20 text-red-300 border border-red-500/30':($user->role=='petani'?'bg-green-500/20 text-green-300 border border-green-500/30':'bg-gray-500/20 text-gray-300 border border-gray-500/30') }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-green-400 font-bold text-xs flex items-center gap-1">
                                        <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span> Active
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <form action="{{ route('admin.users.updateRole', $user->id) }}" method="POST" class="flex items-center gap-2">
                                        @csrf @method('PATCH')
                                        <select name="role" onchange="this.form.submit()" class="bg-[#0F172A] border border-gray-600 text-white text-xs rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-1.5 cursor-pointer hover:bg-[#1E293B] transition">
                                            <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User</option>
                                            <option value="petani" {{ $user->role == 'petani' ? 'selected' : '' }}>Petani</option>
                                            <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                        </select>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 px-4">
                    {{ $usersList->links() }}
                </div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        AOS.init({ once: true, offset: 50, duration: 800 });

        Chart.defaults.color = '#94a3b8';
        const commonOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { labels: { color: 'white', font: { family: 'Plus Jakarta Sans' } } } },
            scales: {
                y: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#94a3b8' }, border: { display: false } },
                x: { grid: { display: false }, ticks: { color: '#94a3b8' }, border: { display: false } }
            },
            animation: false
        };

        let salesChart = new Chart(document.getElementById('salesChart'), {
            type: 'line',
            data: {
                labels: {!! json_encode($salesChart['labels']) !!},
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: {!! json_encode($salesChart['data']) !!},
                    borderColor: '#3B82F6',
                    backgroundColor: 'rgba(59, 130, 246, 0.15)',
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointHoverRadius: 8
                }]
            },
            options: commonOptions
        });

        let activityChart = new Chart(document.getElementById('activityChart'), {
            type: 'line',
            data: {
                labels: {!! json_encode($activityChart['labels']) !!},
                datasets: [
                    {
                        label: 'Petani Mulai Menanam',
                        data: {!! json_encode($activityChart['active_users']) !!},
                        borderColor: '#10B981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        fill: true,
                        tension: 0.4,
                        pointRadius: 4,
                        pointHoverRadius: 8
                    },
                    {
                        label: 'Panen Selesai',
                        data: {!! json_encode($activityChart['harvests']) !!},
                        borderColor: '#F59E0B',
                        borderDash: [5, 5],
                        fill: false,
                        tension: 0.4,
                        pointRadius: 0
                    }
                ]
            },
            options: commonOptions
        });

        setInterval(async () => {
            try {
                const res = await fetch("{{ route('admin.dashboard.stats') }}");
                const responseData = await res.json();
                
                const stats = responseData.stats;
                const charts = responseData.charts;

                document.getElementById('stat-revenue').innerText = stats.revenue;
                document.getElementById('stat-petani').innerText = stats.count_petani;
                document.getElementById('stat-users').innerText = stats.total_users;
                document.getElementById('stat-new-users').innerText = stats.new_users;
                document.getElementById('stat-active-devices').innerText = stats.active_devices;
                document.getElementById('stat-active-farmers').innerText = stats.active_farmers;

                salesChart.data.datasets[0].data = charts.sales;
                salesChart.update();

                activityChart.data.datasets[0].data = charts.activity_users;
                activityChart.data.datasets[1].data = charts.activity_harvests;
                activityChart.update();

                const notifRes = await fetch("{{ route('admin.notifications') }}"); 
                const html = await notifRes.text();
                const bellContainer = document.querySelector('#bell-container');
                const bellBadge = document.getElementById('bell-badge');

                if (bellContainer) {
                    bellContainer.innerHTML = html;
                    if (html.includes('Tidak ada notifikasi')) {
                        bellBadge.classList.add('hidden');
                    } else {
                        bellBadge.classList.remove('hidden');
                    }
                }

            } catch (e) { 
                console.error('Gagal refresh admin:', e); 
            }
        }, 5000);
    </script>
</x-app-layout>