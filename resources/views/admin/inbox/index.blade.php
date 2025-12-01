<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">{{ __('Inbox Support') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" class="mb-4 bg-green-500/10 border border-green-500 text-green-400 p-4 rounded-lg flex items-center gap-2">
                    <i class="fa-solid fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            <div class="glass-card p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold text-white flex items-center gap-2">
                        <i class="fa-solid fa-envelope-open-text text-blue-500"></i> Daftar Pesan Masuk
                    </h3>
                    <span class="flex items-center gap-2 text-xs text-green-400 bg-green-400/10 px-3 py-1 rounded-full border border-green-400/20">
                        <span class="relative flex h-2 w-2">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                        </span>
                        Real-time Update
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-400">
                        <thead class="text-xs text-gray-500 uppercase bg-[#0F172A]/50 border-b border-gray-700">
                            <tr>
                                <th class="px-6 py-3">Nama Petani</th>
                                <th class="px-6 py-3">Email</th>
                                <th class="px-6 py-3">Status Akun</th>
                                <th class="px-6 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="inbox-table-body">
                            @include('admin.inbox.partials.table_body', ['users' => $users])
                        </tbody>
                    </table>
                </div>
                
                </div>
        </div>
    </div>

    <script>
        async function refreshInboxList() {
            try {
                const response = await fetch("{{ route('admin.inbox.list') }}");
                const html = await response.text();
                
                document.getElementById('inbox-table-body').innerHTML = html;
            } catch (error) {
                console.error('Gagal refresh inbox:', error);
            }
        }

        // Refresh setiap 3 detik
        setInterval(refreshInboxList, 3000);
    </script>
</x-app-layout>