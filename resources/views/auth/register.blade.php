<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Daftar Akun</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    {{-- Kita memuat file CSS kustom yang sama dengan login --}}
    @vite(['resources/css/app.css', 'resources/css/login-custom.css', 'resources/js/app.js'])
</head>
<body class="login-bg">
    <div class="min-h-screen flex items-center justify-center p-4">
        
        <div class="login-card w-full max-w-5xl grid md:grid-cols-2 rounded-3xl overflow-hidden">

            <div class="text-white p-8 md:p-12">
                <a href="/" class="flex items-center gap-3 mb-8">
                    <img src="{{ asset('img/logo-hydrobot.jpg') }}" alt="HydroBot Logo" class="w-10 h-10 object-contain">
                    
                    <span class="text-3xl font-bold">HydroBot</span>
                </a>
                <p class="text-lg text-gray-300 mb-10">Smart Integrated Hydroponic Robot</p>

                <div class="space-y-8">
                    <div class="flex items-center gap-4">
                        <i class="fa-solid fa-chart-line fa-2x text-green-400 w-8 text-center"></i>
                        <div>
                            <h3 class="font-semibold text-lg">Monitoring real-time</h3>
                            <p class="text-gray-400 text-sm">Pantau pH, TDS, dan suhu dari mana saja.</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <i class="fa-solid fa-cogs fa-2x text-green-400 w-8 text-center"></i>
                        <div>
                            <h3 class="font-semibold text-lg">Otomatisasi aktuator</h3>
                            <p class="text-gray-400 text-sm">Sistem otomatis menjaga nutrisi dan pH ideal.</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <i class="fa-solid fa-robot fa-2x text-green-400 w-8 text-center"></i>
                        <div>
                            <h3 class="font-semibold text-lg">Tanam/panen arm robot</h3>
                            <p class="text-gray-400 text-sm">Manajemen penanaman presisi tinggi.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-8 md:p-12">
                <div class="right-panel h-full p-8 md:p-12">
                    
                    <h2 class="text-3xl font-bold text-gray-800 mb-2">Buat Akun Baru</h2>
                    <p class="text-gray-600 mb-8">Daftar gratis untuk mulai monitoring.</p>

                    <form method="POST" action="{{ route('register') }}" class="space-y-4">
                        @csrf

                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                            <input id="name" class="mt-1 block w-full px-4 py-3 border border-green-200 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-green-400" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                            <input id="email" class="mt-1 block w-full px-4 py-3 border border-green-200 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-green-400" type="email" name="email" :value="old('email')" required autocomplete="username" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                            <input id="password" class="mt-1 block w-full px-4 py-3 border border-green-200 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-green-400" type="password" name="password" required autocomplete="new-password" />
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi Password</label>
                            <input id="password_confirmation" class="mt-1 block w-full px-4 py-3 border border-green-200 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-green-400" type="password" name="password_confirmation" required autocomplete="new-password" />
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                        </div>

                        <button type="submit" class="w-full py-3 bg-green-500 text-white font-bold rounded-lg hover:bg-green-600 transition duration-300 shadow-lg !mt-6">
                            Daftar
                        </button>

                        <p class="text-center text-sm text-gray-600 pt-3">
                            Sudah punya akun?
                            <a href="{{ route('login') }}" class="font-medium text-green-600 hover:text-green-500">
                                Masuk di sini
                            </a>
                        </p>
                    </form>
                </div>
            </div>
            
        </div>
    </div>
</body>
</html>