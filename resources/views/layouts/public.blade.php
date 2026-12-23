<!DOCTYPE html>
<html lang="id" class="scroll-smooth m-0 p-0 w-full overflow-x-hidden">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yayasan Papua - Sistem Pendaftaran</title>
    
    <!-- Bootstrap Icons (Hanya ikon, bukan CSS Bootstrap) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- Vite (Memanggil Tailwind CSS) -->
    @vite('resources/css/app.css')
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="text-slate-800 antialiased flex flex-col min-h-screen bg-slate-50 m-0 p-0 w-full overflow-x-hidden">

    <!-- Navbar Kaca (Glassmorphism) -->
    <nav class="glass-nav shadow-md fixed w-full z-50 top-0 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center gap-3 cursor-pointer" onclick="window.location.href='{{ route('public.index') }}'">
                    <img src="{{ asset('img/logo.png') }}" alt="Logo LP3TKP" class="w-10 h-10 object-contain">
                    <span class="font-bold text-xl text-slate-900 tracking-tight">LP3TKP Papua</span>
                </div>
                
                <!-- Menu Desktop -->
                <div class="hidden md:flex items-center space-x-6">
                    <a href="{{ route('public.index') }}" class="text-slate-600 hover:text-blue-600 font-medium transition-colors">Beranda</a>
                    <a href="{{ route('public.check-status') }}" class="text-slate-600 hover:text-blue-600 font-medium transition-colors">Cek Status</a>
                    <a href="{{ route('public.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-full font-medium transition-all shadow-lg shadow-blue-500/30">
                        Daftar Sekarang
                    </a>
                    
                    <!-- Tombol Login Admin -->
                    <a href="{{ route('login') }}" class="text-slate-600 hover:text-blue-600 font-medium transition-colors flex items-center gap-1.5 border-l border-slate-300 pl-6 ml-2">
                        <i class="bi bi-person-circle text-lg"></i> Login Admin
                    </a>
                </div>

                <!-- Tombol Hamburger (Hanya Muncul di HP) -->
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-button" type="button" class="text-slate-600 hover:text-blue-600 focus:outline-none p-2 transition-colors">
                        <i class="bi bi-list text-3xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Menu Dropdown Mobile (Tersembunyi by default) -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-slate-100 shadow-xl absolute w-full left-0 top-20">
            <div class="px-4 pt-2 pb-6 space-y-2">
                <a href="{{ route('public.index') }}" class="block px-4 py-3 text-slate-700 font-medium hover:bg-slate-50 hover:text-blue-600 rounded-xl transition-colors">Beranda</a>
                <a href="{{ route('public.check-status') }}" class="block px-4 py-3 text-slate-700 font-medium hover:bg-slate-50 hover:text-blue-600 rounded-xl transition-colors">Cek Status</a>
                <a href="{{ route('public.create') }}" class="block px-4 py-3 text-white bg-blue-600 hover:bg-blue-700 font-bold rounded-xl text-center shadow-lg shadow-blue-500/30 transition-all mt-4">
                    Daftar Sekarang
                </a>
                <a href="{{ route('login') }}" class="block px-4 py-3 text-slate-600 font-medium hover:bg-slate-50 hover:text-blue-600 rounded-xl transition-colors flex items-center gap-2 mt-2 border-t border-slate-100 pt-4">
                    <i class="bi bi-person-circle text-lg"></i> Login Admin
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow pt-20 w-full">
        @yield('content')
    </main>

    <!-- Footer Profesional -->
    <footer class="bg-slate-900 text-slate-400 py-12 mt-auto border-t border-slate-800 w-full">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <img src="{{ asset('img/logo.png') }}" alt="Logo LP3TKP" class="w-10 h-10 object-contain bg-white rounded-lg p-1">
                        <span class="font-bold text-xl text-white">LP3TKP Papua</span>
                    </div>
                    <p class="text-sm leading-relaxed mb-4 max-w-md text-slate-400">
                        Membangun Sumber Daya Manusia Papua yang unggul, berkarakter, dan berdaya saing global melalui program pelatihan dan perekrutan terpadu.
                    </p>
                </div>
                
                <div>
                    <h3 class="text-white font-semibold mb-4 tracking-wider uppercase text-sm">Tautan Cepat</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('public.index') }}" class="hover:text-white transition-colors">Beranda</a></li>
                        <li><a href="{{ route('public.create') }}" class="hover:text-white transition-colors">Pendaftaran Online</a></li>
                        <li><a href="{{ route('public.check-status') }}" class="hover:text-white transition-colors">Cek Status</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-white font-semibold mb-4 tracking-wider uppercase text-sm">Kontak Kami</h3>
                    <ul class="space-y-3 text-sm mb-5">
                        <li class="flex items-start gap-3"><i class="bi bi-geo-alt mt-1 text-slate-500"></i> Jl. Pendidikan No. 123, Jayapura</li>
                        <li class="flex items-center gap-3"><i class="bi bi-envelope text-slate-500"></i> info@yayasanpapua.id</li>
                        <li class="flex items-center gap-3"><i class="bi bi-telephone text-slate-500"></i> (0967) 123-456</li>
                    </ul>
                    
                    <div class="flex items-center gap-3">
                        <a href="https://wa.me/6281234567890" target="_blank" class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center text-slate-300 hover:bg-green-500 hover:text-white transition-colors" title="WhatsApp">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                        <a href="https://instagram.com/username_anda" target="_blank" class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center text-slate-300 hover:bg-pink-500 hover:text-white transition-colors" title="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a href="https://facebook.com/username_anda" target="_blank" class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center text-slate-300 hover:bg-blue-600 hover:text-white transition-colors" title="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="https://tiktok.com/@username_anda" target="_blank" class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center text-slate-300 hover:bg-slate-950 hover:text-white transition-colors" title="TikTok">
                            <i class="bi bi-tiktok"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-slate-800 mt-12 pt-8 text-sm text-center text-slate-500">
                &copy; {{ date('Y') }} LP3TKP SIKLOP - Yayasan Pendidikan Papua. Hak Cipta Dilindungi.
            </div>
        </div>
    </footer>

    <!-- Script untuk Toggle Menu Mobile -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btn = document.getElementById('mobile-menu-button');
            const menu = document.getElementById('mobile-menu');

            btn.addEventListener('click', function() {
                menu.classList.toggle('hidden');
            });
        });
    </script>

    @stack('scripts')
</body>
</html>