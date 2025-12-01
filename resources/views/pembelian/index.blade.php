<x-app-layout>
    <style>
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .animate-entry {
            animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            opacity: 0; /* Mulai transparan */
        }

        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
    </style>

    <div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-12 px-4 sm:px-6 lg:px-8 flex items-center justify-center">
        <div class="max-w-5xl w-full">
            
            <div class="mb-8 animate-entry">
                <a href="{{ url('/') }}" class="inline-flex items-center text-gray-500 hover:text-green-600 transition-colors font-medium group text-sm">
                    <i class="fa-solid fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform"></i>
                    Kembali ke Beranda
                </a>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-2xl overflow-hidden flex flex-col md:flex-row animate-entry delay-100 border border-gray-100 dark:border-gray-700">
                
                <div class="md:w-1/2 bg-gray-100 dark:bg-gray-900 relative group overflow-hidden">
                    <div class="absolute top-6 left-6 z-10">
                        <span class="bg-red-500 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg animate-pulse">
                            Hemat 25%
                        </span>
                    </div>

                    <img src="{{ asset('img/hydrobot-kit.png') }}" 
                         onerror="this.src='https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?q=80&w=1000&auto=format&fit=crop'"
                         alt="HydroBot Kit" 
                         class="w-full h-full object-cover object-center transform group-hover:scale-105 transition duration-700 ease-out min-h-[400px]">
                    
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent opacity-60"></div>
                </div>

                <div class="md:w-1/2 p-8 md:p-12 flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <h2 class="text-3xl font-bold text-gray-900 dark:text-white tracking-tight">HydroBot</h2>
                                <div class="flex items-center gap-2 mt-2 text-sm">
                                    <span class="text-green-600 font-bold bg-green-100 px-2 py-0.5 rounded">Ready Stock</span>
                                    <span class="text-gray-500">|</span>
                                    <span class="text-gray-500"><i class="fa-solid fa-star text-yellow-400"></i> 4.9 (120+ Terjual)</span>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-3xl font-bold text-green-600">Rp 1.5jt</p>
                                <p class="text-sm text-gray-400 line-through decoration-red-400">Rp 2.000.000</p>
                            </div>
                        </div>

                        <hr class="my-6 border-gray-100 dark:border-gray-700">

                        <h3 class="font-bold text-gray-800 dark:text-gray-200 mb-4 text-sm uppercase tracking-wider">Apa yang Anda dapatkan?</h3>
                        <ul class="space-y-4 text-gray-600 dark:text-gray-400">
                            <li class="flex items-start">
                                <div class="flex-shrink-0 w-6 h-6 rounded-full bg-green-100 flex items-center justify-center text-green-600 mt-0.5 mr-3">
                                    <i class="fa-solid fa-microchip text-xs"></i>
                                </div>
                                <span><strong>1x Kontroler IoT (ESP32)</strong> - Otak pintar sistem Anda.</span>
                            </li>
                            <li class="flex items-start">
                                <div class="flex-shrink-0 w-6 h-6 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 mt-0.5 mr-3">
                                    <i class="fa-solid fa-droplet text-xs"></i>
                                </div>
                                <span><strong>Sensor Lengkap</strong> - pH, TDS (Nutrisi), Suhu, water level, intensitas cahaya.</span>
                            </li>
                            <li class="flex items-start">
                                <div class="flex-shrink-0 w-6 h-6 rounded-full bg-purple-100 flex items-center justify-center text-purple-600 mt-0.5 mr-3">
                                    <i class="fa-solid fa-robot text-xs"></i>
                                </div>
                                <span><strong>5x Pompa Dosing</strong> - Otomatisasi pemberian nutrisi.</span>
                            </li>
                            <li class="flex items-start">
                                <div class="flex-shrink-0 w-6 h-6 rounded-full bg-yellow-100 flex items-center justify-center text-yellow-600 mt-0.5 mr-3">
                                    <i class="fa-solid fa-crown text-xs"></i>
                                </div>
                                <span><strong>Akses Premium</strong> - Dashboard monitoring seumur hidup.</span>
                            </li>
                        </ul>
                    </div>

                    <div class="mt-10 space-y-4">
                        <a href="{{ route('pembelian.checkout') }}" class="group relative w-full flex justify-center py-4 px-4 border border-transparent text-sm font-bold rounded-xl text-white bg-green-600 hover:bg-green-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 shadow-lg shadow-green-500/30 transition-all transform hover:-translate-y-1">
                            <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                                <i class="fa-solid fa-cart-shopping group-hover:animate-bounce"></i>
                            </span>
                            Beli & Aktifkan Sekarang
                        </a>
                        
                        <p class="text-xs text-center text-gray-400 flex justify-center items-center gap-4">
                            <span><i class="fa-solid fa-shield-halved text-green-500"></i> Garansi 1 Tahun</span>
                            <span><i class="fa-solid fa-truck-fast text-green-500"></i> Gratis Ongkir</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>