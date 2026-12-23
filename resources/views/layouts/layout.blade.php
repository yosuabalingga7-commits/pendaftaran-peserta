<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - LP3TKP Papua</title>
    
    <!-- Google Fonts (Inter) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- Vite (Memanggil Tailwind CSS) -->
    @vite('resources/css/app.css')
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Custom Styles -->
    <style>
        body { font-family: 'Inter', sans-serif; }
        
        /* Custom Scrollbar untuk area konten utama */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        /* TAMBAHAN: Menyembunyikan Scrollbar di Sidebar (Tetap bisa di-scroll di HP) */
        #sidebar-container nav::-webkit-scrollbar {
            display: none;
        }
        #sidebar-container nav {
            -ms-overflow-style: none;  /* IE and Edge */
            scrollbar-width: none;  /* Firefox */
        }
    </style>

    <!-- Stack untuk CSS tambahan dari halaman tertentu (misal: Leaflet) -->
    @stack('styles')
</head>
<body class="text-slate-800 antialiased bg-slate-50 m-0 p-0 overflow-hidden">

    <!-- Wrapper Utama -->
    <div class="flex h-screen w-full relative">

        <!-- 1. SIDEBAR WRAPPER (Mobile Overlay) -->
        <div id="sidebar-overlay" class="fixed inset-0 bg-slate-900/50 z-40 hidden transition-opacity duration-300 lg:hidden" onclick="toggleSidebar()"></div>

        <!-- 2. SIDEBAR (Memanggil partials/sidebar) -->
        <div id="sidebar-container" class="fixed inset-y-0 left-0 z-50 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out h-full">
            @include('partials.sidebar')
        </div>

        <!-- 3. MAIN AREA (Navbar + Konten) -->
        <div class="flex-1 flex flex-col min-w-0 h-screen overflow-hidden lg:ml-64 transition-all duration-300" id="main-container">
            
            <!-- TOP NAVBAR -->
            <header class="h-20 bg-white/80 backdrop-blur-md border-b border-slate-200 flex items-center justify-between px-4 md:px-8 z-30 shrink-0 shadow-sm sticky top-0">
                
                <!-- Sisi Kiri: Tombol Hamburger & Judul Dinamis -->
                <div class="flex items-center gap-4">
                    <!-- Tombol Hamburger (Hanya Mobile) -->
                    <button onclick="toggleSidebar()" class="lg:hidden text-slate-500 hover:text-blue-600 focus:outline-none p-2 rounded-lg hover:bg-slate-100 transition-colors">
                        <i class="bi bi-list text-2xl"></i>
                    </button>
                    
                    <!-- Judul Halaman (Diambil dari @section('header_title')) -->
                    <h1 class="text-lg md:text-xl font-bold text-slate-800">@yield('header_title', 'Dashboard')</h1>
                </div>

                <!-- Sisi Kanan: Profil & Pengaturan -->
                <div class="flex items-center gap-4">
                    <!-- Area Klik Profil -->
                    <a href="{{ route('admin.profile.index') }}" class="flex items-center gap-3 group transition-all" title="Pengaturan Profil">
                        
                        <!-- Teks Nama (Hanya muncul di Desktop) -->
                        <div class="text-right hidden md:block">
                            <p class="text-sm font-bold text-slate-700 group-hover:text-blue-600 transition-colors leading-tight">
                                Halo, {{ auth()->user()->name ?? 'Administrator' }}
                            </p>
                            <p class="text-xs font-medium text-slate-500 capitalize">
                                {{ auth()->user()->role ?? 'Admin' }}
                            </p>
                        </div>
                        
                        <!-- Avatar -->
                        @if(auth()->user() && auth()->user()->foto_path)
                            <img src="{{ asset('storage/'.auth()->user()->foto_path) }}" alt="Profil" class="w-10 h-10 rounded-full object-cover shadow-md group-hover:ring-2 group-hover:ring-blue-300 transition-all">
                        @else
                            <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-500 text-white rounded-full flex items-center justify-center font-bold shadow-md group-hover:ring-2 group-hover:ring-blue-300 transition-all">
                                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                            </div>
                        @endif

                        <!-- Ikon Gear -->
                        <div class="w-8 h-8 bg-slate-100 text-slate-500 rounded-full flex items-center justify-center shadow-sm group-hover:bg-blue-50 group-hover:text-blue-600 transition-colors">
                            <i class="bi bi-gear-fill"></i>
                        </div>
                    </a>
                </div>
            </header>

            <!-- CONTENT AREA -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-slate-50 relative">
                @yield('content')
            </main>

        </div>
    </div>

    <!-- Script untuk Toggle Sidebar Mobile -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar-container');
            const overlay = document.getElementById('sidebar-overlay');
            
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }

        window.addEventListener('resize', function() {
            if (window.innerWidth >= 1024) {
                document.getElementById('sidebar-container').classList.remove('-translate-x-full');
                document.getElementById('sidebar-overlay').classList.add('hidden');
            } else {
                if (!document.getElementById('sidebar-overlay').classList.contains('hidden')) {
                    // Biarkan terbuka
                } else {
                    document.getElementById('sidebar-container').classList.add('-translate-x-full');
                }
            }
        });
    </script>

    @stack('scripts')
</body>
</html>