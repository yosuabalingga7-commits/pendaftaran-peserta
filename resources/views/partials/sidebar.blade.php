<!-- TAMBAHAN CSS: Menghilangkan Scrollbar Kasar di Sidebar -->
<style>
    /* Untuk Chrome, Safari, Edge, dan Opera */
    .sidebar-custom-scroll::-webkit-scrollbar {
        display: none;
    }
    /* Untuk Firefox */
    .sidebar-custom-scroll {
        scrollbar-width: none;
    }
    /* Untuk IE, Edge lama */
    .sidebar-custom-scroll {
        -ms-overflow-style: none;
    }
</style>

<!-- SIDEBAR (Kiri) -->
<aside class="w-64 bg-slate-900 text-slate-300 flex flex-col shadow-2xl h-full">
    
    <!-- Logo Area -->
    <div class="h-20 flex items-center px-6 border-b border-slate-800 gap-3 bg-gradient-to-r from-blue-900 to-slate-900">
        <img src="{{ asset('img/logo.png') }}" alt="Logo" class="w-8 h-8 object-contain bg-white rounded-md p-0.5">
        <span class="font-bold text-white text-lg tracking-wider">LP3TKP</span>
    </div>

    <!-- Menu Navigasi (Ditambahkan class sidebar-custom-scroll) -->
    <nav class="flex-grow p-4 space-y-2 mt-4 overflow-y-auto sidebar-custom-scroll">
        
        <!-- Menu Khusus Pimpinan -->
        @if(auth()->user()->role === 'pimpinan')
            <div class="pb-2">
                <p class="px-4 text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Pimpinan</p>
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30' : 'hover:bg-slate-800 text-slate-300' }} rounded-xl font-medium transition-colors">
                    <i class="bi bi-speedometer2 text-lg"></i> Dashboard
                </a>
            </div>
        @endif

        <!-- Menu Bersama (Pimpinan & Admin) -->
        <div class="pb-2 pt-2 border-t border-slate-800 mt-2">
            <p class="px-4 text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Pemetaan</p>
            <a href="{{ route('admin.peta.index') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.peta.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30' : 'hover:bg-slate-800 text-slate-300' }} rounded-xl font-medium transition-colors">
                <i class="bi bi-pin-map-fill text-lg"></i> Peta Kerja Sama
            </a>
        </div>

        <!-- Menu Khusus Admin -->
        @if(auth()->user()->role === 'admin')
            <!-- Grup Menu Utama -->
            <div class="pb-2 pt-2 border-t border-slate-800 mt-2">
                <p class="px-4 text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Menu Utama</p>
                <a href="{{ route('admin.registrations.index') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.registrations.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30' : 'hover:bg-slate-800 text-slate-300' }} rounded-xl font-medium transition-colors">
                    <i class="bi bi-people-fill text-lg"></i> Data Pendaftar
                </a>
            </div>

            <!-- Grup Master Data -->
            <div class="pt-4 border-t border-slate-800 mt-2">
                <p class="px-4 text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Master Data</p>
                <a href="{{ route('admin.kabupatens.index') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.kabupatens.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30' : 'hover:bg-slate-800 text-slate-300' }} rounded-xl font-medium transition-colors">
                    <i class="bi bi-geo-alt-fill text-lg"></i> Kabupaten
                </a>
                <a href="{{ route('admin.programs.index') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.programs.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30' : 'hover:bg-slate-800 text-slate-300' }} rounded-xl font-medium transition-colors mt-2">
                    <i class="bi bi-mortarboard-fill text-lg"></i> Program
                </a>
                <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.users.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30' : 'hover:bg-slate-800 text-slate-300' }} rounded-xl font-medium transition-colors mt-2">
                    <i class="bi bi-person-gear text-lg"></i> Manajemen User
                </a>
            </div>
        @endif

        <!-- Grup Lainnya -->
        <div class="pt-4 border-t border-slate-800 mt-4">
            <p class="px-4 text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Lainnya</p>
        </div>
    </nav>

    <!-- BAGIAN BAWAH SIDEBAR: TOMBOL LOGOUT -->
    <div class="p-4 border-t border-slate-800 mt-auto">
        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="w-full flex items-center justify-center gap-3 px-4 py-3 bg-red-500/10 hover:bg-red-600 text-red-400 hover:text-white rounded-xl font-bold transition-all border border-red-500/20 hover:border-red-600" title="Keluar dari Sistem">
                <i class="bi bi-box-arrow-right text-lg"></i> 
                <span>Keluar Sistem</span>
            </button>
        </form>
    </div>
</aside>