<x-app-layout>
    <style>
        body { background-color: #0F172A; color: white; }
        .glass-card {
            background: linear-gradient(127.09deg, rgba(6, 11, 40, 0.94) 19.41%, rgba(10, 14, 35, 0.49) 76.65%);
            backdrop-filter: blur(20px); border-radius: 20px; border: 1px solid rgba(255, 255, 255, 0.08);
        }
    </style>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">{{ __('Inbox Support') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="glass-card p-6">
                <h3 class="text-lg font-bold text-white mb-6 flex items-center gap-2">
                    <i class="fa-solid fa-envelope-open-text text-blue-500"></i> Pesan Masuk
                </h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-400">
                        <thead class="text-xs text-gray-500 uppercase bg-[#0F172A]/50 border-b border-gray-700">
                            <tr>
                                <th class="px-6 py-3">Pengirim (Petani)</th>
                                <th class="px-6 py-3">Subjek</th>
                                <th class="px-6 py-3">Pesan</th>
                                <th class="px-6 py-3">Waktu</th>
                                <th class="px-6 py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($messages as $msg)
                            <tr class="border-b border-gray-800 hover:bg-white/5 transition">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-white">{{ $msg->user->name }}</div>
                                    <div class="text-xs text-blue-400">{{ $msg->user->email }}</div>
                                </td>
                                <td class="px-6 py-4 font-medium text-white">{{ $msg->subject }}</td>
                                <td class="px-6 py-4 truncate max-w-xs" title="{{ $msg->message }}">
                                    {{ Str::limit($msg->message, 50) }}
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    {{ $msg->created_at->format('d M Y') }}<br>
                                    {{ $msg->created_at->format('H:i') }}
                                </td>
                                <td class="px-6 py-4">
                                    <form action="{{ route('admin.inbox.destroy', $msg->id) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-400 bg-red-500/10 p-2 rounded hover:bg-red-500/20 transition" title="Hapus">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">Belum ada pesan masuk.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $messages->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>