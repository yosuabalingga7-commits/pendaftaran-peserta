<!-- NAVBAR / TOPBAR (Kanan) -->
<header class="h-20 bg-white/80 backdrop-blur-md border-b border-slate-200 flex items-center justify-between px-4 md:px-8 z-10 shadow-sm sticky top-0">
    
    <!-- Judul Halaman (Bisa diisi dinamis) -->
    <h1 class="text-lg md:text-xl font-bold text-slate-800">@yield('header_title', 'Dashboard')</h1>
    
    <div class="flex items-center gap-4">
        
        <!-- Area Klik Profil (Mengarah ke halaman pengaturan profil) -->
        <a href="{{ route('admin.profile.index') }}" class="flex items-center gap-3 group transition-all" title="Pengaturan Profil">
            
            <!-- Teks Nama (Hanya muncul di Desktop) -->
            <div class="text-right hidden md:block">
                <p class="text-sm font-bold text-slate-700 group-hover:text-blue-600 transition-colors leading-tight">
                    Halo, {{ auth()->user()->name }}
                </p>
                <p class="text-xs font-medium text-slate-500 capitalize">
                    {{ auth()->user()->role }}
                </p>
            </div>
            
            <!-- AVATAR: Cek apakah ada foto, jika tidak ada tampilkan inisial -->
            @if(auth()->user()->foto_path)
                <img src="{{ asset('storage/'.auth()->user()->foto_path) }}" alt="Profil" class="w-10 h-10 rounded-full object-cover shadow-md group-hover:ring-2 group-hover:ring-blue-300 transition-all">
            @else
                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-500 text-white rounded-full flex items-center justify-center font-bold shadow-md group-hover:ring-2 group-hover:ring-blue-300 transition-all">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            @endif

            <!-- Ikon Gear / Pengaturan -->
            <div class="w-8 h-8 bg-slate-100 text-slate-500 rounded-full flex items-center justify-center shadow-sm group-hover:bg-blue-50 group-hover:text-blue-600 transition-colors">
                <i class="bi bi-gear-fill"></i>
            </div>
        </a>
        
    </div>
</header>