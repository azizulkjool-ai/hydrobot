<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Selamat Datang di hydrobot</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/css/welcome-custom.css', 'resources/js/app.js', 'resources/js/welcome-custom.js'])
</head>
<body class="antialiased font-figtree text-white">
    
    <div class="bg-overlay relative overflow-hidden">

        <nav x-data="{ 
                scrolled: false, 
                active: 'beranda',
                isClicking: false,
                navs: [
                    { id: 'beranda', label: 'Beranda' },
                    { id: 'tentang', label: 'Tentang' },
                    { id: 'fitur', label: 'Fitur' },
                    { id: 'cara-kerja', label: 'Cara Kerja' },
                    { id: 'berita', label: 'Berita' },
                    { id: 'faq', label: 'FAQ' }
                ]
             }" 
             @scroll.window="
                scrolled = (window.pageYOffset > 20);
                if (!isClicking) {
                    const sections = ['beranda', 'tentang', 'fitur', 'cara-kerja', 'berita', 'faq'];
                    for (const id of sections) {
                        const el = document.getElementById(id);
                        if (el) {
                            const rect = el.getBoundingClientRect();
                            if (rect.top <= 150 && rect.bottom >= 150) {
                                active = id;
                                break;
                            }
                        }
                    }
                }
             "
             :class="scrolled ? 'bg-[#0F172A]/90 backdrop-blur-md shadow-lg py-3' : 'bg-transparent py-5'"
             class="fixed top-0 w-full z-50 transition-all duration-300 border-b border-white/5">
            
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center">
                    <div class="flex-shrink-0 flex items-center gap-3" data-aos="fade-down">
    
                        <img src="{{ asset('img/logo-hydrobot.jpg') }}" alt="HydroBot Logo" class="w-10 h-10 object-contain">
    
                        <span class="text-2xl font-bold text-white">HydroBot</span>
                    </div>
                    
                    <div class="hidden md:flex items-center gap-1 bg-black/20 backdrop-blur-sm p-1 rounded-full border border-white/5" data-aos="fade-down" data-aos-delay="100">
                        <template x-for="nav in navs" :key="nav.id">
                            <a :href="'#' + nav.id"
                               @click.prevent="
                                   isClicking = true;
                                   active = nav.id;
                                   document.getElementById(nav.id).scrollIntoView({ behavior: 'smooth' });
                                   setTimeout(() => { isClicking = false }, 1000);
                               "
                               class="relative px-4 py-1.5 rounded-full text-sm font-medium transition-all duration-300 ease-out z-10"
                               :class="active === nav.id ? 'text-white' : 'text-gray-400 hover:text-white hover:bg-white/5'"
                            >
                                <span x-show="active === nav.id" 
                                      x-transition:enter="transition ease-out duration-300"
                                      x-transition:enter-start="opacity-0 scale-90"
                                      x-transition:enter-end="opacity-100 scale-100"
                                      class="absolute inset-0 bg-gradient-to-r from-green-600 to-emerald-600 rounded-full shadow-lg -z-10">
                                </span>
                                <span x-text="nav.label"></span>
                            </a>
                        </template>
                    </div>
                    
                    <div class="flex items-center gap-3" data-aos="fade-down" data-aos-delay="200">
                        @auth
                            <a href="{{ route('dashboard') }}" class="px-5 py-2 rounded-full bg-white text-green-900 text-sm font-bold hover:bg-gray-100 transition shadow-lg">
                                Dashboard
                            </a>

                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="px-5 py-2 rounded-full border border-white/20 text-white text-sm font-bold hover:bg-white/10 hover:border-white/40 transition flex items-center gap-2">
                                    <i class="fa-solid fa-right-from-bracket"></i> Keluar
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-medium text-gray-300 hover:text-white transition">Masuk</a>
                            <a href="{{ route('register') }}" class="px-5 py-2 rounded-full bg-white text-green-900 text-sm font-bold hover:bg-gray-100 transition shadow-lg">
                                Daftar
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <main>
            <section id="beranda" class="relative pt-32 pb-20 lg:pt-48 lg:pb-32">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-2 gap-16 items-center">
                    <div data-aos="fade-right" data-aos-duration="1000">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full glass border-green-500/30 text-green-400 text-xs font-bold uppercase tracking-wider mb-6">
                            <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span> Smart Farming 4.0
                        </div>
                        <h1 class="text-5xl lg:text-6xl font-extrabold leading-tight text-white mb-6">
                            Selamat Datang di Masa Depan <span class="text-gradient">HydroBot</span>
                        </h1>
                        <p class="text-lg text-gray-300 mb-8 leading-relaxed">
                            Sistem Hidroponik Terintegrasi, Cerdas, dan Otomatis untuk Pertanian Modern. Pantau dan kendalikan kebun Anda dari mana saja.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4">
                            @auth
                                @if(Auth::user()->role === 'user')
                                    <a href="{{ route('pembelian.index') }}" class="px-8 py-4 rounded-full bg-green-600 hover:bg-green-500 text-white font-bold shadow-xl transition transform hover:-translate-y-1 text-center">Mulai Sekarang</a>
                                @else
                                    <a href="{{ route('dashboard') }}" class="px-8 py-4 rounded-full bg-green-600 hover:bg-green-500 text-white font-bold shadow-xl transition transform hover:-translate-y-1 text-center">Buka Dashboard</a>
                                @endif
                            @else
                                <a href="{{ route('register') }}" class="px-8 py-4 rounded-full bg-green-600 hover:bg-green-500 text-white font-bold shadow-xl transition transform hover:-translate-y-1 text-center">Mulai Sekarang</a>
                            @endauth
                            <a href="#fitur" class="px-8 py-4 rounded-full glass hover:bg-white/10 text-white font-bold transition flex items-center justify-center gap-2">
                                Lihat Fitur <i class="fa-solid fa-arrow-down"></i>
                            </a>
                        </div>
                    </div>
                    <div class="relative group" data-aos="fade-left" data-aos-duration="1000">
                        <div class="absolute -inset-1 bg-green-500/20 blur-xl rounded-3xl"></div>
                        <div class="relative w-full h-96 rounded-3xl overflow-hidden shadow-2xl border border-white/10">
                            <img src="{{ asset('img/hero-img.avif') }}" 
                                 alt="Hydroponic Hero" 
                                 class="w-full h-full object-cover transform hover:scale-105 transition duration-700">
                        </div>
                    </div>
                </div>
            </section>

            <section id="tentang" class="relative py-24">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid lg:grid-cols-2 gap-16 items-center">
                        <div class="relative" data-aos="fade-right">
                            <div class="relative rounded-3xl overflow-hidden shadow-2xl border border-white/10 group">
                                <div class="absolute inset-0 bg-black/20 group-hover:bg-transparent transition duration-500"></div>
                                <img src="{{ asset('img/about-img.webp') }}" 
                                     alt="Tentang HydroBot" 
                                     class="w-full h-[500px] object-cover transform group-hover:scale-105 transition duration-700">
                            </div>
                            </div>
                        
                        <div data-aos="fade-left">
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-green-900/30 border border-green-500/30 text-green-400 text-xs font-bold uppercase tracking-wider mb-4">
                                <i class="fa-solid fa-leaf"></i> Tentang Kami
                            </div>
                            <h2 class="text-4xl font-bold text-white mb-6 leading-tight">Apa Itu <span class="text-gradient">HydroBot?</span></h2>
                            <p class="text-gray-300 mb-8 text-lg leading-relaxed">
                                Hidroponik adalah metode bercocok tanam modern tanpa menggunakan tanah, melainkan memanfaatkan larutan nutrisi dalam air. Sistem ini lebih efisien, hemat air, dan dapat menghasilkan panen berkualitas tinggi sepanjang tahun.
                            </p>
                            <div class="space-y-6">
                                <div class="flex gap-4 group p-4 rounded-2xl hover:bg-white/5 transition border border-transparent hover:border-white/10">
                                    <div class="w-12 h-12 rounded-full bg-blue-500/10 flex items-center justify-center text-blue-400 flex-shrink-0"><i class="fa-solid fa-chart-simple text-xl"></i></div>
                                    <div><h4 class="text-lg font-bold text-white">Monitoring Data</h4><p class="text-gray-400 text-sm">Pantau kondisi air dan lingkungan tanaman langsung dari dashboard HP.</p></div>
                                </div>
                                <div class="flex gap-4 group p-4 rounded-2xl hover:bg-white/5 transition border border-transparent hover:border-white/10">
                                    <div class="w-12 h-12 rounded-full bg-green-500/10 flex items-center justify-center text-green-400 flex-shrink-0"><i class="fa-solid fa-robot text-xl"></i></div>
                                    <div><h4 class="text-lg font-bold text-white">Kontrol Otomatis</h4><p class="text-gray-400 text-sm">Aktuator bekerja otomatis menyeimbangkan pH dan nutrisi.</p></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="fitur" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 bg-gradient-to-b from-gray-900/0 to-black/40 rounded-3xl">
                <h2 class="text-4xl font-bold text-center text-white mb-4" data-aos="zoom-in">Mengapa Memilih <span class="text-gradient">HydroBot</span>?</h2>
                <p class="text-lg text-gray-300 text-center mb-12">Teknologi canggih untuk hasil panen maksimal.</p>
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div class="text-center p-6" data-aos="fade-up" data-aos-delay="100">
                        <div class="w-16 h-16 mx-auto bg-gray-800 rounded-full flex items-center justify-center mb-4 hover:bg-green-600 transition duration-300"><i class="fa-solid fa-chart-line fa-2x text-white"></i></div>
                        <h3 class="text-lg font-bold text-white mb-2">Real-time Monitoring</h3>
                        <p class="text-gray-400 text-sm">Pantau kondisi tanaman 24/7 dengan sensor canggih.</p>
                    </div>
                    <div class="text-center p-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="w-16 h-16 mx-auto bg-gray-800 rounded-full flex items-center justify-center mb-4 hover:bg-blue-600 transition duration-300"><i class="fa-solid fa-bolt fa-2x text-white"></i></div>
                        <h3 class="text-lg font-bold text-white mb-2">Otomatisasi Aktuator</h3>
                        <p class="text-gray-400 text-sm">Kontrol otomatis pompa, lampu, dan nutrisi.</p>
                    </div>
                    <div class="text-center p-6" data-aos="fade-up" data-aos-delay="300">
                        <div class="w-16 h-16 mx-auto bg-gray-800 rounded-full flex items-center justify-center mb-4 hover:bg-purple-600 transition duration-300"><i class="fa-solid fa-robot fa-2x text-white"></i></div>
                        <h3 class="text-lg font-bold text-white mb-2">Lengan Robot</h3>
                        <p class="text-gray-400 text-sm">Tanam dan panen otomatis dengan robotika presisi.</p>
                    </div>
                    <div class="text-center p-6" data-aos="fade-up" data-aos-delay="400">
                        <div class="w-16 h-16 mx-auto bg-gray-800 rounded-full flex items-center justify-center mb-4 hover:bg-yellow-600 transition duration-300"><i class="fa-solid fa-magnifying-glass-chart fa-2x text-white"></i></div>
                        <h3 class="text-lg font-bold text-white mb-2">Analisis Data</h3>
                        <p class="text-gray-400 text-sm">Grafik dan laporan lengkap untuk optimasi panen.</p>
                    </div>
                </div>
            </section>

            <section id="cara-kerja" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
                <h2 class="text-4xl font-bold text-center text-white mb-12" data-aos="fade-up">Bagaimana <span class="text-gradient">HydroBot</span> Bekerja?</h2>
                <div class="grid md:grid-cols-2 gap-12 items-center">
                    <div class="relative" data-aos="fade-right">
                        <div class="absolute -inset-1 bg-green-500/20 blur-xl rounded-3xl"></div>
                        <div class="relative w-full h-[500px] rounded-3xl overflow-hidden shadow-2xl border border-white/10">
                            <img src="{{ asset('img/how-it-works.jpg') }}" 
                                 alt="Cara Kerja HydroBot" 
                                 class="w-full h-full object-cover hover:scale-105 transition duration-700">
                        </div>
                    </div>
                    <div class="space-y-8" data-aos="fade-left">
                        <div class="flex items-start gap-6 glass p-6 rounded-2xl hover:bg-white/5 transition">
                            <span class="flex-shrink-0 w-10 h-10 rounded-full bg-green-600 text-white font-bold flex items-center justify-center">1</span>
                            <div><h3 class="text-xl font-bold text-white mb-2">Sensor Mengumpulkan Data</h3><p class="text-gray-400 text-sm">Sensor pH, TDS, suhu, dan kelembapan mengambil data real-time dari lingkungan tanaman.</p></div>
                        </div>
                        <div class="flex items-start gap-6 glass p-6 rounded-2xl hover:bg-white/5 transition">
                            <span class="flex-shrink-0 w-10 h-10 rounded-full bg-blue-600 text-white font-bold flex items-center justify-center">2</span>
                            <div><h3 class="text-xl font-bold text-white mb-2">Sistem Menganalisis</h3><p class="text-gray-400 text-sm">Machine Learning menganalisis data untuk menentukan kondisi optimal bagi pertumbuhan.</p></div>
                        </div>
                        <div class="flex items-start gap-6 glass p-6 rounded-2xl hover:bg-white/5 transition">
                            <span class="flex-shrink-0 w-10 h-10 rounded-full bg-purple-600 text-white font-bold flex items-center justify-center">3</span>
                            <div><h3 class="text-xl font-bold text-white mb-2">Aktuator Bekerja</h3><p class="text-gray-400 text-sm">Pompa, lampu, dan sistem nutrisi menyesuaikan lingkungan secara otomatis berdasarkan analisis.</p></div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="berita" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
                <div class="text-center mb-16" data-aos="fade-up">
                    <h2 class="text-4xl font-bold text-white mb-4">Berita <span class="text-gradient">Hidroponik</span></h2>
                    <p class="text-gray-400">Berita terkini dan teknik terbaru untuk hasil panen maksimal.</p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                    
                    <a href="https://www.detik.com/sumbagsel/berita/d-8195432/cara-menanam-kangkung-hidroponik-dari-alat-dan-bahan-hingga-tahapannya" target="_blank" class="group relative h-96 rounded-[2rem] bg-gray-800 border border-gray-700 overflow-hidden hover:border-green-500 transition-all duration-300 hover:-translate-y-2 shadow-xl" data-aos="fade-up" data-aos-delay="100">
                        <img src="https://akcdn.detik.net.id/community/media/visual/2020/10/26/tanaman-kangkung-hidroponik_43.jpeg?w=300&q=80" class="absolute inset-0 w-full h-full object-cover opacity-40 group-hover:opacity-30 transition duration-500">
                        <div class="absolute inset-0 p-6 flex flex-col justify-between">
                            <div><span class="inline-block px-3 py-1 rounded-full bg-green-500/20 text-green-400 text-xs font-bold uppercase tracking-wider mb-4 border border-green-500/30">Panduan</span><h3 class="text-2xl font-bold text-white leading-tight group-hover:text-green-400 transition">Cara Menanam Kangkung</h3></div>
                            <div><p class="text-gray-300 text-sm mb-6 line-clamp-3">Pelajari cara menanam kangkung hidroponik dengan mudah.</p><div class="w-full bg-green-600 text-white font-bold py-3 rounded-xl text-center translate-y-20 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300 flex items-center justify-center gap-2">BACA SELENGKAPNYA <i class="fa-solid fa-arrow-right"></i></div></div>
                        </div>
                    </a>

                    <a href="https://20.detik.com/detikupdate/20250919-250919039/video-melihat-ladang-hidroponik-vertikal-pertama-di-jakarta-setinggi-18-meter" target="_blank" class="group relative h-96 rounded-[2rem] bg-gray-800 border border-gray-700 overflow-hidden hover:border-blue-500 transition-all duration-300 hover:-translate-y-2 shadow-xl" data-aos="fade-up" data-aos-delay="200">
                        <img src="https://akcdn.detik.net.id/community/media/visual/2025/09/04/ladang-hidroponik-18-meter-di-jakarta-hasilkan-2-ton-sayur-tiap-bulan-1756981698709_43.jpeg?w=300&q=80" class="absolute inset-0 w-full h-full object-cover opacity-40 group-hover:opacity-30 transition duration-500">
                        <div class="absolute inset-0 p-6 flex flex-col justify-between">
                            <div><span class="inline-block px-3 py-1 rounded-full bg-blue-500/20 text-blue-400 text-xs font-bold uppercase tracking-wider mb-4 border border-blue-500/30">Teknologi</span><h3 class="text-2xl font-bold text-white leading-tight group-hover:text-blue-400 transition">Ladang Vertikal Jakarta</h3></div>
                            <div><p class="text-gray-300 text-sm mb-6 line-clamp-3">Ladang hidroponik vertikal setinggi 18 meter di Jakarta.</p><div class="w-full bg-blue-600 text-white font-bold py-3 rounded-xl text-center translate-y-20 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300 flex items-center justify-center gap-2">BACA SELENGKAPNYA <i class="fa-solid fa-arrow-right"></i></div></div>
                        </div>
                    </a>

                    <a href="https://finance.detik.com/foto-bisnis/d-7468885/ternyata-ada-kebun-cabai-di-atap-gedung-pasar-mayestik" target="_blank" class="group relative h-96 rounded-[2rem] bg-gray-800 border border-gray-700 overflow-hidden hover:border-purple-500 transition-all duration-300 hover:-translate-y-2 shadow-xl" data-aos="fade-up" data-aos-delay="300">
                        <img src="https://akcdn.detik.net.id/community/media/visual/2024/08/09/kebun-hidroponik-untag-surabaya-yang-memanfaatkan-atap-gedung-kampus_43.jpeg?w=300&q=80" class="absolute inset-0 w-full h-full object-cover opacity-40 group-hover:opacity-30 transition duration-500">
                        <div class="absolute inset-0 p-6 flex flex-col justify-between">
                            <div><span class="inline-block px-3 py-1 rounded-full bg-purple-500/20 text-purple-400 text-xs font-bold uppercase tracking-wider mb-4 border border-purple-500/30">Tren</span><h3 class="text-2xl font-bold text-white leading-tight group-hover:text-purple-400 transition">Kebun Cabai Atap Pasar</h3></div>
                            <div><p class="text-gray-300 text-sm mb-6 line-clamp-3">Kebun cabai subur di atap gedung Pasar Mayestik.</p><div class="w-full bg-purple-600 text-white font-bold py-3 rounded-xl text-center translate-y-20 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300 flex items-center justify-center gap-2">BACA SELENGKAPNYA <i class="fa-solid fa-arrow-right"></i></div></div>
                        </div>
                    </a>

                    <a href="https://finance.detik.com/foto-bisnis/d-7586062/intip-budi-daya-sayur-hidroponik-beromzet-rp-1-5-juta-bulan-di-samarinda" target="_blank" class="group relative h-96 rounded-[2rem] bg-gray-800 border border-gray-700 overflow-hidden hover:border-yellow-500 transition-all duration-300 hover:-translate-y-2 shadow-xl" data-aos="fade-up" data-aos-delay="400">
                        <img src="https://akcdn.detik.net.id/community/media/visual/2024/10/13/intip-budi-daya-sayur-hidroponik-beromzet-rp-15-jutabulan-di-samarinda-antara-fotom-risyal-hidayat-seorang-warga-di-samarinda-_43.jpeg?w=300&q=80" class="absolute inset-0 w-full h-full object-cover opacity-40 group-hover:opacity-30 transition duration-500">
                        <div class="absolute inset-0 p-6 flex flex-col justify-between">
                            <div><span class="inline-block px-3 py-1 rounded-full bg-yellow-500/20 text-yellow-400 text-xs font-bold uppercase tracking-wider mb-4 border border-yellow-500/30">Bisnis</span><h3 class="text-2xl font-bold text-white leading-tight group-hover:text-yellow-400 transition">Omzet Jutaan</h3></div>
                            <div><p class="text-gray-300 text-sm mb-6 line-clamp-3">Inspirasi bisnis budidaya sayur hidroponik.</p><div class="w-full bg-yellow-600 text-white font-bold py-3 rounded-xl text-center translate-y-20 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300 flex items-center justify-center gap-2">BACA SELENGKAPNYA <i class="fa-solid fa-arrow-right"></i></div></div>
                        </div>
                    </a>
                </div>
            </section>

            <section id="faq" class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
                <h2 class="text-3xl font-bold text-center text-white mb-8">Pertanyaan Umum (FAQ)</h2>
                <div class="space-y-4" x-data="{ selected: null }">
                    <div class="glass rounded-xl overflow-hidden">
                        <button @click="selected !== 1 ? selected = 1 : selected = null" class="w-full px-6 py-4 text-left text-white font-medium flex justify-between items-center hover:bg-white/5">
                            <span>Apa itu HydroBot?</span>
                            <i class="fa-solid fa-chevron-down transition-transform" :class="selected === 1 ? 'rotate-180' : ''"></i>
                        </button>
                        <div x-show="selected === 1" class="px-6 pb-4 text-gray-400 text-sm" x-transition>
                            HydroBot adalah sistem monitoring dan otomasi untuk pertanian hidroponik berbasis IoT.
                        </div>
                    </div>
                    <div class="glass rounded-xl overflow-hidden">
                        <button @click="selected !== 2 ? selected = 2 : selected = null" class="w-full px-6 py-4 text-left text-white font-medium flex justify-between items-center hover:bg-white/5">
                            <span>Apakah sulit dipasang?</span>
                            <i class="fa-solid fa-chevron-down transition-transform" :class="selected === 2 ? 'rotate-180' : ''"></i>
                        </button>
                        <div x-show="selected === 2" class="px-6 pb-4 text-gray-400 text-sm" x-transition>
                            Tidak! Alat kami dirancang Plug-and-Play.
                        </div>
                    </div>
                    <div class="glass rounded-xl overflow-hidden">
                        <button @click="selected !== 3 ? selected = 3 : selected = null" class="w-full px-6 py-4 text-left text-white font-medium flex justify-between items-center hover:bg-white/5">
                            <span>Bagaimana cara membelinya?</span>
                            <i class="fa-solid fa-chevron-down transition-transform" :class="selected === 3 ? 'rotate-180' : ''"></i>
                        </button>
                        <div x-show="selected === 3" class="px-6 pb-4 text-gray-400 text-sm" x-transition>
                            Daftar akun gratis, lalu masuk ke menu Pembelian di dashboard user untuk memesan Starter Kit.
                        </div>
                    </div>
                </div>
            </section>

            @if(!Auth::check() || Auth::user()->role === 'user')
            <section class="py-20 px-4" data-aos="zoom-in">
                <div class="max-w-5xl mx-auto glass rounded-3xl p-12 text-center relative overflow-hidden group">
                    <div class="absolute inset-0 bg-green-600/20 group-hover:bg-green-600/30 transition duration-500"></div>
                    <h2 class="text-3xl md:text-4xl font-bold text-white mb-6 relative z-10">Siap Panen Melimpah?</h2>
                    <p class="text-gray-300 mb-10 relative z-10 max-w-2xl mx-auto">
                        Bergabunglah dengan ratusan petani yang telah meningkatkan hasil panen mereka dengan HydroBot.
                    </p>
                    @auth
                        <a href="{{ route('pembelian.index') }}" class="relative z-10 inline-block bg-white text-green-900 px-10 py-4 rounded-full text-lg font-bold hover:bg-gray-200 transition shadow-lg transform hover:scale-105">
                            Beli Alat Sekarang
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="relative z-10 inline-block bg-white text-green-900 px-10 py-4 rounded-full text-lg font-bold hover:bg-gray-200 transition shadow-lg transform hover:scale-105">
                            Daftar Gratis Sekarang
                        </a>
                    @endauth
                </div>
            </section>
            @endif

        </main>

        <footer class="bg-black/60 backdrop-blur-md border-t border-white/10 mt-12 py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                    <div class="flex items-center gap-2">
                        <img src="{{ asset('img/logo-hydrobot.jpg') }}" alt="Logo" class="w-8 h-8 object-contain">
    
                        <span class="text-xl font-bold text-white">HydroBot</span>
                    </div>
                    <p class="text-gray-500 text-sm">&copy; 2025 HydroBot. All rights reserved.</p>
                    <div class="flex gap-4">
                        <a href="#" class="text-gray-400 hover:text-white transition"><i class="fa-brands fa-instagram text-xl"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition"><i class="fa-brands fa-github text-xl"></i></a>
                    </div>
                </div>
            </div>
        </footer>

        @if(Auth::check() && Auth::user()->role === 'user')
        <div x-data="liveSupport()" class="fixed bottom-6 right-6 z-50" data-aos="fade-left">
            <div x-show="open" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-10 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 class="bg-white dark:bg-gray-900 w-80 sm:w-96 rounded-2xl shadow-2xl overflow-hidden mb-4 border border-gray-700 flex flex-col" 
                 style="display: none; height: 450px;">
                
                <div class="bg-gradient-to-r from-green-600 to-emerald-600 p-4 flex justify-between items-center text-white shadow-md">
                    <div class="flex items-center gap-3">
                        <img src="https://ui-avatars.com/api/?name=Admin+Support&background=fff&color=16a34a" class="w-8 h-8 rounded-full border-2 border-white/20">
                        <div><h4 class="font-bold text-sm">CS HydroBot</h4><p class="text-[10px] text-green-100 opacity-90">Online</p></div>
                    </div>
                    <button @click="toggleOpen()" class="hover:text-green-200 transition"><i class="fa-solid fa-xmark text-lg"></i></button>
                </div>

                <div class="flex-1 overflow-y-auto p-4 bg-[#0B1120] space-y-3 scroll-smooth" id="landing-chat-box">
                    <div class="text-center text-gray-400 text-xs mt-10">
                        <i class="fa-solid fa-circle-notch fa-spin mb-2"></i> Memuat percakapan...
                    </div>
                </div>

                <div class="p-3 bg-gray-800 border-t border-gray-700">
                    <form @submit.prevent="sendMessage" class="flex gap-2">
                        <input type="text" x-model="message" class="w-full bg-gray-700 border-0 text-white text-sm rounded-xl focus:ring-2 focus:ring-green-500 px-4 py-3 placeholder-gray-400" placeholder="Tulis pesan..." required>
                        <button type="submit" class="bg-green-600 hover:bg-green-500 text-white rounded-xl w-12 flex-shrink-0 flex items-center justify-center transition shadow-lg">
                            <i class="fa-solid fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>

            <button @click="toggleOpen()" 
                    class="group bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-400 hover:to-emerald-500 text-white px-4 py-3 rounded-full shadow-lg shadow-green-500/40 flex items-center gap-3 transition transform hover:scale-105 active:scale-95">
                <span class="text-sm font-bold hidden group-hover:block transition-all duration-300">Chat Admin</span>
                <i class="fa-solid fa-comment-dots text-2xl"></i>
                <span class="absolute top-0 right-0 w-3 h-3 bg-red-500 rounded-full border-2 border-white animate-bounce" x-show="hasNewMessage"></span>
            </button>
        </div>

        <script>
            function liveSupport() {
                return {
                    open: false, message: '', hasNewMessage: false, interval: null,
                    toggleOpen() {
                        this.open = !this.open; this.hasNewMessage = false;
                        if(this.open) { this.fetchMessages(); this.scrollToBottom(); this.interval = setInterval(() => this.fetchMessages(), 3000); }
                        else { clearInterval(this.interval); }
                    },
                    async fetchMessages() {
                        try {
                            const response = await fetch("{{ route('help.messages') }}");
                            const html = await response.text();
                            const chatBox = document.getElementById('landing-chat-box');
                            chatBox.innerHTML = html;
                            if (html.includes('Admin Support') && !this.open) this.hasNewMessage = true;
                        } catch (e) {}
                    },
                    async sendMessage() {
                        if(!this.message.trim()) return;
                        const text = this.message; this.message = '';
                        try {
                            await fetch("{{ route('help.store') }}", { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': "{{ csrf_token() }}" }, body: JSON.stringify({ message: text }) });
                            this.fetchMessages();
                        } catch (e) {}
                    },
                    scrollToBottom() { this.$nextTick(() => { this.$refs.guestBody.scrollTop = this.$refs.guestBody.scrollHeight; }); }
                }
            }
        </script>
        @endif

        @guest
        <div x-data="guestBot()" class="fixed bottom-6 right-6 z-50" data-aos="fade-left">
            <div x-show="open" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-10 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 class="bg-white dark:bg-gray-900 w-80 rounded-2xl shadow-2xl overflow-hidden mb-4 border border-gray-700" 
                 style="display: none;">
                
                <div class="bg-blue-600 p-4 text-white flex justify-between items-center">
                    <div class="flex items-center gap-2"><i class="fa-solid fa-robot"></i><span class="font-bold text-sm">HydroBot AI</span></div>
                    <button @click="open = false" class="hover:text-blue-200">&times;</button>
                </div>

                <div class="h-72 overflow-y-auto p-4 bg-[#0B1120] space-y-3 scroll-smooth" x-ref="guestBody">
                    <template x-for="(msg, index) in history" :key="index">
                        <div :class="msg.from === 'bot' ? 'text-left' : 'text-right'">
                            <div :class="msg.from === 'bot' ? 'bg-gray-700 text-white rounded-tl-none' : 'bg-blue-600 text-white rounded-tr-none'" 
                                 class="inline-block px-3 py-2 rounded-2xl text-xs max-w-[85%] shadow-sm">
                                <span x-html="msg.text"></span>
                            </div>
                        </div>
                    </template>
                    <div x-show="typing" class="text-left"><div class="bg-gray-700 text-white inline-block px-3 py-2 rounded-2xl text-xs animate-pulse">Sedang mengetik...</div></div>
                </div>

                <div class="p-3 bg-gray-800 border-t border-gray-700 grid grid-cols-1 gap-2">
                    <template x-for="opt in currentOptions">
                        <button @click="handleOption(opt)" class="text-xs bg-gray-700 hover:bg-blue-600 text-white py-2 px-3 rounded-lg transition text-left flex justify-between items-center group">
                            <span x-text="opt.label"></span><i class="fa-solid fa-chevron-right text-[10px] opacity-50 group-hover:translate-x-1"></i>
                        </button>
                    </template>
                </div>
            </div>

            <button @click="open = !open" class="bg-blue-600 hover:bg-blue-500 text-white w-14 h-14 rounded-full shadow-lg flex items-center justify-center transition transform hover:scale-110">
                <i class="fa-solid fa-robot text-2xl"></i>
            </button>
        </div>

        <script>
            function guestBot() {
                return {
                    open: false, typing: false, history: [], currentOptions: [],
                    flow: {
                        root: { text: "Halo! 👋 Selamat datang di HydroBot. Ada yang bisa saya bantu?", options: [{ label: "Apa itu HydroBot?", next: "about" }, { label: "Berapa harganya?", next: "price" }, { label: "Fitur unggulannya?", next: "features" }, { label: "Cara daftarnya?", next: "register" }] },
                        about: { text: "HydroBot adalah sistem IoT pintar untuk memantau & mengontrol kebun hidroponik Anda secara otomatis.", options: [{ label: "Bagaimana cara kerjanya?", next: "how_work" }, { label: "Kembali ke menu utama", next: "root" }] },
                        price: { text: "Paket kami seharga Rp 1.500.000. Termasuk alat lengkap dan garansi.", options: [{ label: "Cara belinya?", next: "buy_info" }, { label: "Kembali", next: "root" }] },
                        features: { text: "Fitur andalan: Monitor Realtime 24/7, Kontrol Pompa Otomatis, Notifikasi Bahaya.", options: [{ label: "Kembali", next: "root" }] },
                        register: { text: "Klik tombol 'Daftar' di pojok kanan atas, gratis!", options: [{ label: "Oke", next: "root" }] },
                        how_work: { text: "Sensor membaca data -> Kirim ke Server -> Pompa menyesuaikan kondisi air.", options: [{ label: "Paham", next: "root" }] },
                        buy_info: { text: "Daftar Akun -> Login -> Menu Pembelian -> Checkout.", options: [{ label: "Siap", next: "root" }] }
                    },
                    init() { this.loadNode('root'); },
                    loadNode(key) {
                        const node = this.flow[key]; this.typing = true; this.currentOptions = [];
                        setTimeout(() => { this.typing = false; this.history.push({ from: 'bot', text: node.text }); this.currentOptions = node.options; this.scrollToBottom(); }, 800);
                    },
                    handleOption(opt) { this.history.push({ from: 'user', text: opt.label }); this.scrollToBottom(); this.loadNode(opt.next); },
                    scrollToBottom() { this.$nextTick(() => { this.$refs.guestBody.scrollTop = this.$refs.guestBody.scrollHeight; }); }
                }
            }
        </script>
        @endguest

    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script> AOS.init(); </script>
</body>
</html>