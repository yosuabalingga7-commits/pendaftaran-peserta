<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kabupaten - Admin</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-50 text-slate-800 antialiased h-screen flex overflow-hidden">

    @include('partials.sidebar')

    <div class="flex-1 flex flex-col h-screen relative">
        
        <!-- Ornamen Latar Belakang (Pendar Cahaya Halus) -->
        <div class="absolute top-0 right-0 w-[400px] h-[400px] bg-blue-400 rounded-full blur-[120px] opacity-10 pointer-events-none -z-10"></div>
        <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-cyan-400 rounded-full blur-[120px] opacity-10 pointer-events-none -z-10"></div>

        @include('partials.navbar')

        <!-- Main Content (Menggunakan flex-center agar tidak ada scroll di laptop) -->
        <main class="flex-1 flex items-center justify-center p-4 sm:p-6 overflow-hidden">
            
            <div class="w-full max-w-lg relative">
                
                <!-- Tombol Kembali -->
                <a href="{{ route('admin.kabupatens.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-blue-600 mb-4 transition-colors bg-white px-4 py-2 rounded-full shadow-sm border border-slate-200 ml-2">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>

                <!-- Card Form -->
                <div class="bg-white/95 backdrop-blur-xl rounded-3xl shadow-[0_20px_50px_rgb(0,0,0,0.05)] border border-white overflow-hidden">
                    
                    <!-- Header Card (Gradasi Biru Profesional, Sama dengan Create) -->
                    <div class="bg-gradient-to-r from-blue-900 to-indigo-900 px-6 py-5">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center text-white backdrop-blur-sm">
                                <i class="bi bi-pencil-square text-xl"></i>
                            </div>
                            <div>
                                <h2 class="text-lg font-bold text-white tracking-wide">Edit Kabupaten</h2>
                                <p class="text-blue-200 text-xs mt-0.5">Perbarui informasi data wilayah.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Form Body -->
                    <form action="{{ route('admin.kabupatens.update', $kabupaten->id) }}" method="POST" class="p-6 sm:p-7">
                        @csrf
                        @method('PUT')
                        
                        <!-- Info Kode (Read-Only) -->
                        <div class="mb-4">
                            <label class="block text-sm font-bold text-slate-700 mb-1.5">Kode Kabupaten</label>
                            <div class="w-full px-4 py-3 bg-slate-100 border border-slate-200 text-slate-500 rounded-xl font-mono font-bold tracking-widest cursor-not-allowed text-sm">
                                {{ $kabupaten->kode }}
                            </div>
                            <p class="text-[11px] text-slate-500 mt-1">Kode permanen untuk mencegah kerusakan data registrasi.</p>
                        </div>

                        <!-- Input Nama -->
                        <div class="mb-4">
                            <label class="block text-sm font-bold text-slate-700 mb-1.5">Nama Kabupaten <span class="text-red-500">*</span></label>
                            
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="bi bi-map text-slate-400 text-lg group-focus-within:text-blue-500 transition-colors"></i>
                                </div>
                                <!-- PERBAIKAN: Menambahkan pattern dan title untuk mencegah angka di sisi klien -->
                                <input type="text" name="nama" value="{{ old('nama', $kabupaten->nama) }}" required
                                       pattern="[A-Za-z\s]+" title="Hanya boleh berisi huruf dan spasi"
                                       class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border border-slate-200 text-slate-900 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all font-medium text-sm" 
                                       placeholder="Contoh: Jayapura">
                            </div>
                            
                            @error('nama')
                                <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Toggle Status Aktif -->
                        <div class="mb-5 flex items-center gap-3 bg-slate-50 p-3.5 rounded-xl border border-slate-200">
                            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $kabupaten->is_active) ? 'checked' : '' }} 
                                   class="w-5 h-5 text-blue-600 border-slate-300 rounded focus:ring-blue-500 cursor-pointer">
                            <label for="is_active" class="text-xs font-semibold text-slate-700 cursor-pointer select-none">
                                Aktifkan Kabupaten Ini (Bisa diakses peserta)
                            </label>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-slate-100">
                            <a href="{{ route('admin.kabupatens.index') }}" class="px-5 py-2.5 rounded-xl font-semibold text-sm text-slate-600 bg-slate-100 hover:bg-slate-200 transition-all">
                                Batal
                            </a>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-xl font-bold text-sm transition-all shadow-lg shadow-blue-500/30 flex items-center gap-2">
                                <i class="bi bi-save-fill"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>