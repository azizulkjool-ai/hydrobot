<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');
        
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        
        /* Input Field Style */
        .form-input {
            transition: all 0.3s ease;
            border: 1px solid #e2e8f0;
        }
        .form-input:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
        }
        
        /* Card Effect */
        .checkout-card {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.01);
        }

        /* Animasi Halus */
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-slide-up { animation: slideUp 0.5s ease-out forwards; }
    </style>

    <div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8 flex items-center justify-center bg-gray-50 dark:bg-[#0F172A]">
        
        <div class="max-w-4xl w-full grid md:grid-cols-5 gap-8 animate-slide-up">
            
            <div class="md:col-span-2 order-2 md:order-1">
                <div class="bg-white dark:bg-[#1E293B] rounded-2xl p-6 checkout-card h-full flex flex-col justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Ringkasan Pesanan</h3>
                        
                        <div class="flex gap-4 mb-6 pb-6 border-b border-gray-100 dark:border-gray-700">
                            <div class="w-16 h-16 bg-gray-100 rounded-lg flex-shrink-0 overflow-hidden">
                                <img src="{{ asset('img/logo-hydrobot.jpg') }}" class="w-full h-full object-cover" alt="Product">
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-gray-900 dark:text-white">HydroBot Starter Kit</h4>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Versi 1.0 • Lengkap</p>
                                <p class="text-sm font-bold text-green-600 mt-1">Rp 1.500.000</p>
                            </div>
                        </div>

                        <div class="space-y-2 text-sm text-gray-600 dark:text-gray-300">
                            <div class="flex justify-between">
                                <span>Subtotal</span>
                                <span>Rp 1.500.000</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Pajak (PPN)</span>
                                <span>Rp 0</span>
                            </div>
                            <div class="flex justify-between text-green-600 font-medium">
                                <span>Diskon</span>
                                <span>- Rp 0</span>
                            </div>
                            <div class="flex justify-between font-bold text-gray-900 dark:text-white text-lg pt-4 border-t border-gray-100 dark:border-gray-700">
                                <span>Total</span>
                                <span>Rp 1.500.000</span>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('pembelian.index') }}" class="mt-8 text-sm text-gray-400 hover:text-gray-600 flex items-center justify-center gap-2 transition">
                        <i class="fa-solid fa-arrow-left"></i> Kembali ke Produk
                    </a>
                </div>
            </div>

            <div class="md:col-span-3 order-1 md:order-2">
                <div class="bg-white dark:bg-[#1E293B] rounded-2xl p-8 checkout-card relative overflow-hidden">
                    
                    <div class="flex justify-between items-center mb-8">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Pembayaran</h2>
                        <div class="flex gap-2 text-2xl text-gray-400 opacity-70">
                            <i class="fa-brands fa-cc-visa"></i>
                            <i class="fa-brands fa-cc-mastercard"></i>
                        </div>
                    </div>

                    <form action="{{ route('pembelian.aktivasi') }}" method="POST">
                        @csrf
                        
                        <div class="space-y-5">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Email</label>
                                <div class="bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300 px-4 py-3 rounded-xl text-sm font-medium border border-gray-200 dark:border-gray-600">
                                    {{ Auth::user()->email }}
                                    <i class="fa-solid fa-check-circle text-green-500 float-right mt-0.5"></i>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Nama di Kartu</label>
                                <input type="text" name="card_name" placeholder="Contoh: Budi Santoso" 
                                    class="w-full px-4 py-3 rounded-xl bg-white dark:bg-[#0B1120] dark:text-white dark:border-gray-600 form-input focus:outline-none text-sm" required>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Nomor Kartu</label>
                                <div class="relative">
                                    <input type="text" name="card_number" placeholder="0000 0000 0000 0000" maxlength="19"
                                        class="w-full pl-12 pr-4 py-3 rounded-xl bg-white dark:bg-[#0B1120] dark:text-white dark:border-gray-600 form-input focus:outline-none text-sm font-mono" required>
                                    <i class="fa-regular fa-credit-card absolute left-4 top-3.5 text-gray-400"></i>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Masa Berlaku</label>
                                    <input type="text" name="expiry" placeholder="MM / YY" maxlength="5"
                                        class="w-full px-4 py-3 rounded-xl bg-white dark:bg-[#0B1120] dark:text-white dark:border-gray-600 form-input focus:outline-none text-sm text-center" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">CVV</label>
                                    <div class="relative">
                                        <input type="password" name="cvv" placeholder="123" maxlength="3"
                                            class="w-full px-4 py-3 rounded-xl bg-white dark:bg-[#0B1120] dark:text-white dark:border-gray-600 form-input focus:outline-none text-sm text-center" required>
                                        <i class="fa-solid fa-lock absolute right-4 top-3.5 text-gray-400 text-xs"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8">
                            <button type="submit" class="w-full bg-green-600 hover:bg-green-500 text-white font-bold py-4 rounded-xl shadow-lg shadow-green-500/30 transition-all transform hover:-translate-y-1 flex justify-center items-center gap-2 group">
                                <span>Bayar Rp 1.500.000</span>
                                <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                            </button>
                            
                            <p class="text-center text-[10px] text-gray-400 mt-4 flex justify-center gap-2">
                                <i class="fa-solid fa-shield-halved text-green-500"></i> Pembayaran aman & terenkripsi SSL 256-bit.
                            </p>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>