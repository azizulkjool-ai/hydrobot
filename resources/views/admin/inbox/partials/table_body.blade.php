@forelse($users as $user)
    <tr class="border-b border-gray-800 hover:bg-white/5 transition animate-fade-in">
        <td class="px-6 py-4 font-medium text-white flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-xs font-bold">
                {{ substr($user->name, 0, 1) }}
            </div>
            {{ $user->name }}
        </td>
        <td class="px-6 py-4">{{ $user->email }}</td>
        <td class="px-6 py-4">
            <span class="text-green-400 text-xs border border-green-900 bg-green-900/20 px-2 py-1 rounded">Active</span>
        </td>
        <td class="px-6 py-4 text-center">
            <div class="flex items-center justify-center gap-2">
                <a href="{{ route('admin.inbox.show', $user->id) }}" class="bg-blue-600 hover:bg-blue-500 text-white px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-2">
                    <i class="fa-solid fa-comments"></i> Balas
                </a>

                <form action="{{ route('admin.inbox.delete_conversation', $user->id) }}" method="POST" onsubmit="return confirm('Hapus percakapan ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500/10 hover:bg-red-500 text-red-500 hover:text-white px-3 py-1.5 rounded-lg text-xs font-bold transition border border-red-500/50" title="Hapus">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </form>
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="4" class="px-6 py-12 text-center text-gray-500">
            <i class="fa-regular fa-folder-open text-4xl mb-3 block opacity-50"></i>
            Belum ada pesan masuk.
        </td>
    </tr>
@endforelse