<aside class="w-64 bg-[#0F172A] text-white flex flex-col flex-shrink-0 h-screen sticky top-0 shadow-xl z-30 transition-all duration-300 border-r border-gray-800">
    
    <div class="h-16 flex items-center gap-3 px-6 border-b border-gray-800 bg-[#0F172A]">
        <i class="fa-solid fa-leaf text-green-500 text-2xl filter drop-shadow-lg"></i>
        <span class="text-xl font-bold tracking-wider bg-clip-text text-transparent bg-gradient-to-r from-white to-gray-400">
            HydroBot
        </span>
    </div>

    <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto scrollbar-thin scrollbar-thumb-gray-700">
        
        @if(Auth::user()->role === 'admin')
            <p class="px-4 text-[10px] font-bold text-blue-500 uppercase tracking-widest mb-2 mt-1">Administrator</p>

            <a href="{{ route('admin.dashboard') }}" 
               class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group 
               {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/50' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <div class="w-6 text-center"><i class="fa-solid fa-chart-pie text-lg group-hover:scale-110 transition-transform"></i></div>
                <span class="ml-3 font-medium text-sm">Overview</span>
            </a>

            <a href="{{ route('admin.inbox.index') }}" 
               class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group 
               {{ request()->routeIs('admin.inbox.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/50' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <div class="w-6 text-center"><i class="fa-solid fa-inbox text-lg group-hover:scale-110 transition-transform"></i></div>
                <span class="ml-3 font-medium text-sm">Inbox Support</span>
            </a>

            <a href="{{ route('chat.index') }}" 
               class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group 
               {{ request()->routeIs('chat.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/50' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <div class="w-6 text-center"><i class="fa-solid fa-users-gear text-lg group-hover:scale-110 transition-transform"></i></div>
                <span class="ml-3 font-medium text-sm">Moderasi Chat</span>
            </a>
        @endif


        @if(Auth::user()->role === 'petani')
            <p class="px-4 text-[10px] font-bold text-green-500 uppercase tracking-widest mb-2 mt-1">Menu Petani</p>

            <a href="{{ route('dashboard') }}" 
               class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group 
               {{ request()->routeIs('dashboard') ? 'bg-green-600 text-white shadow-lg shadow-green-900/50' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <div class="w-6 text-center"><i class="fa-solid fa-house-laptop text-lg group-hover:scale-110 transition-transform"></i></div>
                <span class="ml-3 font-medium text-sm">Dashboard</span>
            </a>

            <a href="{{ route('devices.index') }}" 
               class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group 
               {{ request()->routeIs('devices.*') ? 'bg-green-600 text-white shadow-lg shadow-green-900/50' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <div class="w-6 text-center"><i class="fa-solid fa-layer-group text-lg group-hover:scale-110 transition-transform"></i></div>
                <span class="ml-3 font-medium text-sm">Perangkat (8)</span>
            </a>

            <a href="{{ route('sensor-history.index') }}" 
               class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group 
               {{ request()->routeIs('sensor-history.*') ? 'bg-green-600 text-white shadow-lg shadow-green-900/50' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <div class="w-6 text-center"><i class="fa-solid fa-chart-line text-lg group-hover:scale-110 transition-transform"></i></div>
                <span class="ml-3 font-medium text-sm">Riwayat Data Sensor</span>
            </a>
            
            <a href="{{ route('parameter-trigger.index') }}" 
               class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group 
               {{ request()->routeIs('parameter-trigger.*') ? 'bg-green-600 text-white shadow-lg shadow-green-900/50' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <div class="w-6 text-center"><i class="fa-solid fa-sliders text-lg group-hover:scale-110 transition-transform"></i></div>
                <span class="ml-3 font-medium text-sm">Trigger Parameter</span>
            </a>
            
            <a href="{{ route('chat.index') }}" 
               class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group 
               {{ request()->routeIs('chat.*') ? 'bg-green-600 text-white shadow-lg shadow-green-900/50' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <div class="w-6 text-center"><i class="fa-solid fa-comments text-lg group-hover:scale-110 transition-transform"></i></div>
                <span class="ml-3 font-medium text-sm">Komunitas</span>
            </a>

            <a href="{{ route('help.index') }}" 
               class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group 
               {{ request()->routeIs('help.*') ? 'bg-green-600 text-white shadow-lg shadow-green-900/50' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <div class="w-6 text-center"><i class="fa-solid fa-circle-question text-lg group-hover:scale-110 transition-transform"></i></div>
                <span class="ml-3 font-medium text-sm">Bantuan</span>
            </a>
        @endif


        <div class="my-4 border-t border-gray-800 mx-4"></div>
        <p class="px-4 text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">Lainnya</p>

        <a href="{{ url('/') }}" 
           class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group text-gray-400 hover:bg-white/5 hover:text-white">
            <div class="w-6 text-center"><i class="fa-solid fa-globe text-lg group-hover:scale-110 transition-transform"></i></div>
            <span class="ml-3 font-medium text-sm">Beranda Utama</span>
        </a>

        <a href="{{ route('profile.edit') }}" 
           class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group 
           {{ request()->routeIs('profile.edit') ? 'bg-gray-700 text-white' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
            <div class="w-6 text-center"><i class="fa-solid fa-user-gear text-lg group-hover:scale-110 transition-transform"></i></div>
            <span class="ml-3 font-medium text-sm">Pengaturan Akun</span>
        </a>

    </nav>

    <div class="p-4 border-t border-gray-800 bg-[#0b1120]">
        <div class="flex items-center gap-3 mb-4 px-2">
            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-green-400 to-blue-500 flex items-center justify-center text-white font-bold text-sm shadow-md">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div>
            <div class="overflow-hidden">
                <p class="text-sm font-bold text-white truncate">{{ Auth::user()->name }}</p>
                <div class="flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full {{ Auth::user()->role === 'admin' ? 'bg-blue-500' : 'bg-green-500' }}"></span>
                    <p class="text-[10px] text-gray-400 uppercase tracking-wider">{{ Auth::user()->role }}</p>
                </div>
            </div>
        </div>
        
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex items-center justify-center w-full px-4 py-2.5 text-sm font-bold text-red-400 bg-red-500/10 hover:bg-red-500 hover:text-white rounded-lg transition-all duration-200 group">
                <i class="fa-solid fa-right-from-bracket mr-2 group-hover:-translate-x-1 transition-transform"></i> Keluar
            </button>
        </form>
    </div>
</aside>