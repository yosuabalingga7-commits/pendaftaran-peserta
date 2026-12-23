<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - LP3TKP SIKLOP</title>
    
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<!-- PERBAIKAN: Mengunci layar agar tidak ada scroll, dan mengatur tinggi tetap -->
<body class="h-screen flex bg-slate-50 font-sans antialiased overflow-hidden">

    <!-- SISI KIRI: Background Image & Info -->
    <div class="hidden lg:flex lg:w-1/2 relative bg-blue-900 items-center justify-center p-12 overflow-hidden h-full">
        <img src="{{ asset('img/background.png') }}" alt="Background" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-900/90 via-blue-800/80 to-cyan-900/90"></div>
        
        <div class="relative z-10 max-w-lg text-white">
            <div class="flex items-center gap-3 mb-6">
                <img src="{{ asset('img/logo.png') }}" alt="Logo" class="w-12 h-12 object-contain bg-white rounded-xl p-1 shadow-lg">
                <span class="font-bold text-2xl tracking-wider">LP3TKP Papua</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-extrabold leading-tight mb-6">
                Sistem Informasi<br>Pendaftaran Online
            </h1>
            <p class="text-lg text-blue-100 leading-relaxed mb-8">
                Mencetak Generasi Emas Orang Asli Papua (OAP) yang tangguh, berkarakter mental juara, dan mandiri secara ekonomi di tanahnya sendiri.
            </p>
            <div class="flex items-center gap-3 text-sm font-medium text-emerald-300 bg-white/10 backdrop-blur-md px-4 py-3 rounded-xl border border-white/20 w-fit">
                <i class="bi bi-shield-check text-xl"></i> Membangun Papua yang maju!
            </div>
        </div>
    </div>

    <!-- SISI KANAN: Form Login -->
    <!-- PERBAIKAN: Menggunakan h-full dan item-center agar konten pas di tengah tanpa scroll -->
    <div class="w-full lg:w-1/2 flex items-center justify-center p-6 sm:px-12 relative h-full">
        <div class="absolute top-0 right-0 w-[400px] h-[400px] bg-cyan-400 rounded-full blur-[120px] opacity-20 pointer-events-none lg:hidden"></div>
        
        <div class="w-full max-w-md relative z-10 py-4">
            
            <!-- PERBAIKAN: Mengurangi ukuran margin bawah (mb-6) dan ikon (w-14) agar hemat tempat -->
            <div class="text-center lg:text-left mb-6">
                <div class="w-14 h-14 bg-gradient-to-br from-cyan-500 to-blue-600 rounded-2xl flex items-center justify-center mb-4 shadow-lg shadow-cyan-500/30 mx-auto lg:mx-0">
                    <i class="bi bi-person-lock text-2xl text-white"></i>
                </div>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Portal Admin</h1>
                <p class="mt-1 text-sm text-slate-500">Silakan masuk menggunakan Username dan Password Anda.</p>
            </div>

            <!-- Alert Error -->
            <!-- PERBAIKAN: Mengurangi padding dan ukuran font agar tidak memakan banyak tempat -->
            @if ($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-3 py-2 rounded-xl text-xs flex items-start gap-2 shadow-sm">
                    <i class="bi bi-exclamation-triangle-fill mt-0.5"></i>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" id="loginForm">
                @csrf
                
                <!-- Input Username -->
                <!-- PERBAIKAN: Margin dikurangi menjadi mb-4 -->
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Username</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="bi bi-person text-slate-400 text-lg"></i>
                        </div>
                        <input type="text" name="username" value="{{ old('username') }}" required autofocus autocomplete="username"
                               class="w-full pl-12 pr-4 py-3 bg-white border border-slate-300 text-slate-900 rounded-xl focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-all shadow-sm text-sm" 
                               placeholder="Masukkan username">
                    </div>
                    <p class="text-xs text-slate-500 mt-1">Minimal 6 karakter (huruf, angka, underscore).</p>
                </div>

                <!-- Input Password dengan Fitur Mata -->
                <div class="mb-5">
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="bi bi-key text-slate-400 text-lg"></i>
                        </div>
                        <input type="password" id="passwordInput" name="password" required autocomplete="current-password"
                               class="w-full pl-12 pr-12 py-3 bg-white border border-slate-300 text-slate-900 rounded-xl focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-all shadow-sm text-sm" 
                               placeholder="••••••••">
                        
                        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-cyan-600 transition-colors focus:outline-none" title="Tampilkan/Sembunyikan Password">
                            <i class="bi bi-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">Wajib kombinasi huruf besar, kecil, angka, dan simbol.</p>
                </div>

                <div class="flex items-center justify-between mb-5">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 text-cyan-600 border-slate-300 rounded focus:ring-cyan-500">
                        <span class="text-sm text-slate-600">Ingat Saya</span>
                    </label>
                </div>

                <button type="submit" class="w-full flex justify-center items-center gap-2 bg-gradient-to-r from-cyan-600 to-blue-700 hover:from-cyan-700 hover:to-blue-800 text-white px-8 py-3 rounded-xl font-bold transition-all shadow-lg shadow-cyan-500/30 hover:-translate-y-0.5 text-sm">
                    <i class="bi bi-box-arrow-in-right text-lg"></i> Masuk
                </button>
            </form>

            <div class="text-center mt-6">
                <a href="{{ route('public.index') }}" class="text-sm font-medium text-slate-500 hover:text-blue-600 transition-colors flex items-center justify-center gap-1">
                    <i class="bi bi-arrow-left"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('passwordInput');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('bi-eye');
                toggleIcon.classList.add('bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('bi-eye-slash');
                toggleIcon.classList.add('bi-eye');
            }
        }
    </script>
</body>
</html>