<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Tata Letak & Tanam') }}
            </h2>
            <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-indigo-500 text-white rounded-md hover:bg-indigo-600">
                &larr; Kembali ke Dashboard
            </a>
        </div>
    </x-slot>

    <!-- CSS Kustom untuk Halaman Ini -->
    <style>
        .slot {
            width: 60px;
            height: 60px;
            border: 2px solid #4A5568; /* dark:border-gray-700 */
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }
        .slot.empty {
            background-color: #2F855A; /* green-700 */
            color: white;
            cursor: pointer;
            border-color: #38A169; /* green-600 */
        }
        .slot.empty:hover {
            background-color: #38A169; /* green-600 */
            transform: scale(1.05);
        }
        .slot.occupied {
            background-color: #9B2C2C; /* red-800 */
            color: #FED7D7; /* red-100 */
            border-color: #C53030; /* red-700 */
            cursor: not-allowed;
            opacity: 0.8;
        }
        .slot-icon {
            width: 32px;
            height: 32px;
            stroke: currentColor;
        }
        /* Style untuk Modal (Pop-up) */
        .modal {
            transition: opacity 0.25s ease;
        }
        .modal-content {
            transition: all 0.25s ease;
        }
    </style>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Notifikasi Sukses atau Error -->
            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-md" role="alert">
                    <p class="font-bold">Sukses!</p>
                    <p>{{ session('success') }}</p>
                </div>
            @endif
            @if ($errors->any())
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-md" role="alert">
                    <p class="font-bold">Oops! Terjadi kesalahan:</p>
                    <ul class="mt-2 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">Klik pada lubang (slot) berwarna hijau untuk menambahkan tanaman baru. Slot berwarna merah sudah terisi.</p>
                    
                    <div class="space-y-6">
                        @foreach ($layout['gullies'] as $gully)
                            <div class="p-4 border dark:border-gray-700 rounded-lg">
                                <h4 class="font-bold text-xl mb-4">Pipa (Gully) {{ $gully }}</h4>
                                <div class="flex flex-wrap gap-4">
                                    @foreach ($layout['slots'] as $slot)
                                        @php
                                            $slotId = $gully . '-' . $slot;
                                            $isOccupied = $plantedMap->has($slotId);
                                        @endphp
                                        
                                        @if ($isOccupied)
                                            <!-- Slot Terisi (Merah) -->
                                            <div class="slot occupied" title="Terisi oleh: {{ $plantedMap[$slotId]->nama_tanaman }}">
                                                <svg class="slot-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 21l5.25-11.25L21 21m-9-3h7.5M3 5.621a48.474 48.474 0 016-.371m0 0c1.12 0 2.233.038 3.334.114M9 5.25V3m3.334 2.364C11.176 10.658 7.69 15.08 3 17.502m9.334-12.138c.896.061 1.785.147 2.666.257m-4.589 8.495a18.023 18.023 0 01-3.827-5.802" />
                                                </svg>
                                            </div>
                                        @else
                                            <!-- Slot Kosong (Hijau) -->
                                            <div class="slot empty" onclick="openModal('{{ $gully }}', {{ $slot }})" title="Klik untuk menanam di slot {{ $gully }}-{{ $slot }}">
                                                {{ $gully }}-{{ $slot }}
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal (Pop-up) untuk Menanam -->
    <div id="plantModal" class="modal fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 opacity-0 pointer-events-none">
        <div class="modal-content bg-white dark:bg-gray-800 w-full max-w-lg p-6 rounded-lg shadow-xl transform scale-95">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100" id="modalTitle">Tanam di Slot...</h3>
                <button onclick="closeModal()" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">&times;</button>
            </div>
            
            <form action="{{ route('plant-layout.store') }}" method="POST">
                @csrf
                <!-- Input tersembunyi untuk lokasi -->
                <input type="hidden" name="gully_id" id="modalGullyId">
                <input type="hidden" name="slot_id" id="modalSlotId">

                <!-- Validasi jika tidak ada batch aktif -->
                @if($activeBatches->isEmpty())
                    <p class="text-red-500 text-center">Harap buat "Batch Tanam" baru terlebih dahulu di menu "Kelola Siklus Tanam" sebelum menambahkan tanaman.</p>
                @else
                    <!-- Pilih Batch -->
                    <div class="mb-4">
                        <label for="plant_batch_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Pilih Batch Tanam</label>
                        <select name="plant_batch_id" id="plant_batch_id" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                            @foreach ($activeBatches as $batch)
                                <option value="{{ $batch->id }}">{{ $batch->nama_batch }} ({{ $batch->jenis_tanaman }})</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Nama Tanaman -->
                    <div class="mb-4">
                        <label for="nama_tanaman" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Tanaman</label>
                        <input type="text" name="nama_tanaman" id="nama_tanaman" placeholder="Contoh: Selada Merah A-1" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                    </div>

                    <div class="flex justify-end space-x-4 mt-6">
                        <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-800 dark:text-gray-100 rounded-md hover:bg-gray-400">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                            Tanam Sekarang
                        </button>
                    </div>
                @endif
            </form>
        </div>
    </div>

    <!-- JavaScript untuk Modal -->
    <script>
        const modal = document.getElementById('plantModal');
        const modalTitle = document.getElementById('modalTitle');
        const modalGullyId = document.getElementById('modalGullyId');
        const modalSlotId = document.getElementById('modalSlotId');

        function openModal(gully, slot) {
            // Mengisi data ke form pop-up
            modalTitle.textContent = `Tanam di Slot ${gully}-${slot}`;
            modalGullyId.value = gully;
            modalSlotId.value = slot;
            
            // Menampilkan modal
            modal.classList.remove('opacity-0', 'pointer-events-none');
            modal.querySelector('.modal-content').classList.remove('scale-95');
        }

        function closeModal() {
            // Menyembunyikan modal
            modal.classList.add('opacity-0', 'pointer-events-none');
            modal.querySelector('.modal-content').classList.add('scale-95');
        }

        // Menutup modal jika klik di luar area konten
        modal.addEventListener('click', function(event) {
            if (event.target === modal) {
                closeModal();
            }
        });
    </script>
</x-app-layout>

