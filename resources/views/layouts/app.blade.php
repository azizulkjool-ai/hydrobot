<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100 dark:bg-gray-900">
    
    <div class="flex min-h-screen">
        
        @unless(request()->routeIs('pembelian.*'))
            @include('layouts.sidebar')
        @endunless

        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            
            <header class="bg-white dark:bg-gray-800 shadow-sm h-16 flex items-center justify-between px-6 z-20">
                <div class="flex items-center">
                    @if(request()->routeIs('pembelian.*'))
                        <a href="/" class="flex items-center gap-2 text-green-600 font-bold text-xl">
                            <i class="fa-solid fa-leaf"></i> HydroBot
                        </a>
                    @else
                        @if (isset($header)) {{ $header }} @endif
                    @endif
                </div>

                <div class="flex items-center gap-4">
                    <span class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full hidden sm:inline-block">
                        <i class="fa-regular fa-calendar mr-2"></i> {{ date('d M Y') }}
                    </span>

                    @unless(request()->routeIs('pembelian.*'))
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="text-gray-400 hover:text-gray-600 relative focus:outline-none transition-colors p-2">
                                <i class="fa-solid fa-bell text-xl"></i>
                                <span id="bell-badge" class="absolute top-1 right-1 block h-2.5 w-2.5 rounded-full bg-red-500 ring-2 ring-white hidden"></span>
                            </button>

                            <div x-show="open" @click.away="open = false" style="display: none;" class="absolute right-0 mt-2 w-80 bg-gray-800 dark:bg-gray-800 rounded-md shadow-xl overflow-hidden z-50 border border-gray-700 dark:border-gray-600">
                                <div class="px-4 py-3 border-b border-gray-700 dark:border-gray-600 bg-gray-800 dark:bg-gray-800 font-bold text-sm text-gray-200 dark:text-gray-200">
                                    Notifikasi Sistem
                                </div>
                                <div id="bell-container" class="max-h-64 overflow-y-auto bg-gray-800 dark:bg-gray-800" style="background-color: #1f2937 !important;">
                                    <p class="text-xs text-gray-400 p-4 text-center">Memuat data...</p>
                                </div>
                            </div>
                        </div>
                    @endunless

                    <div class="text-sm text-gray-500 font-medium">{{ Auth::user()->name }}</div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-6">
                {{ $slot }}
            </main>
        </div>
    </div>

    @auth
        @if(Auth::user()->role === 'petani')
            <script>
                // Update notifikasi secara berkala di semua halaman
                // Hanya berjalan jika elemen notifikasi ada (tidak di halaman pembelian)
                (function() {
                    const bellContainer = document.getElementById('bell-container');
                    if (!bellContainer) return; // Skip jika tidak ada elemen notifikasi
                    
                    async function updateNotifications() {
                        try {
                            const alertRes = await fetch('{{ route("dashboard.alerts") }}');
                            if (!alertRes.ok) return;
                            
                            const alertHtml = await alertRes.text();
                            const bellBadge = document.getElementById('bell-badge');
                            
                            if (bellContainer) {
                                bellContainer.innerHTML = alertHtml.replace(/p-4/g, 'p-3');
                                if (!alertHtml.includes('Semua alat aman') && !alertHtml.includes('Semua sistem normal')) {
                                    if(bellBadge) bellBadge.classList.remove('hidden');
                                } else {
                                    if(bellBadge) bellBadge.classList.add('hidden');
                                }
                            }
                        } catch (e) { 
                            // Silent fail - tidak perlu log error jika request gagal
                        }
                    }

                    // Load notifikasi saat halaman pertama kali dibuka
                    if (document.readyState === 'loading') {
                        document.addEventListener('DOMContentLoaded', updateNotifications);
                    } else {
                        updateNotifications();
                    }

                    // Update notifikasi setiap 10 detik di semua halaman
                    setInterval(updateNotifications, 10000);
                })();
            </script>
        @endif
    @endauth
</body>
</html>