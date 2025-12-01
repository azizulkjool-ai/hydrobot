@forelse($notifications as $notif)
    <div class="px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-700 border-b border-gray-100 dark:border-gray-600 transition-colors cursor-pointer">
        <div class="flex items-start gap-3">
            
            @if($notif['type'] == 'sale')
                <div class="flex-shrink-0 w-8 h-8 bg-green-100 text-green-600 rounded-full flex items-center justify-center">
                    <i class="fa-solid fa-money-bill-wave text-xs"></i>
                </div>
            @else
                <div class="flex-shrink-0 w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center">
                    <i class="fa-solid fa-envelope text-xs"></i>
                </div>
            @endif

            <div class="flex-1">
                <p class="text-sm font-medium text-gray-800 dark:text-gray-200">
                    {{ $notif['text'] }}
                </p>
                <p class="text-xs text-gray-500 mt-0.5">
                    {{ $notif['time'] }}
                </p>
            </div>
        </div>
    </div>
@empty
    <div class="p-4 text-center text-gray-500 text-xs">
        Tidak ada notifikasi baru hari ini.
    </div>
@endforelse