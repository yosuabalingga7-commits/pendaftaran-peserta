<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($program) ? 'Edit Program' : 'Tambah Program' }} - Admin</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-50 text-slate-800 antialiased h-screen flex overflow-hidden">

    @include('partials.sidebar')

    <div class="flex-1 flex flex-col h-screen relative">
        
        <div class="absolute top-0 right-0 w-[400px] h-[400px] bg-blue-400 rounded-full blur-[120px] opacity-10 pointer-events-none -z-10"></div>
        <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-cyan-400 rounded-full blur-[120px] opacity-10 pointer-events-none -z-10"></div>

        @include('partials.navbar')

        <main class="flex-1 overflow-y-auto p-4 sm:p-6 py-8">
            
            <div class="w-full max-w-3xl mx-auto relative">
                
                <a href="{{ route('admin.programs.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-blue-600 mb-4 transition-colors bg-white px-4 py-2 rounded-full shadow-sm border border-slate-200 ml-2">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>

                <!-- Card Form -->
                <div class="bg-white/95 backdrop-blur-xl rounded-3xl shadow-[0_20px_50px_rgb(0,0,0,0.05)] border border-white overflow-hidden">
                    
                    <!-- Header Card -->
                    <div class="bg-gradient-to-r from-blue-900 to-indigo-900 px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center text-white backdrop-blur-sm">
                                <i class="bi bi-mortarboard-fill text-xl"></i>
                            </div>
                            <div>
                                <h2 class="text-lg font-bold text-white tracking-wide">{{ isset($program) ? 'Edit Program' : 'Tambah Program' }}</h2>
                                <p class="text-blue-200 text-xs mt-0.5">Atur informasi jalur pendaftaran.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Form Body -->
                    <form action="{{ isset($program) ? route('admin.programs.update', $program->id) : route('admin.programs.store') }}" method="POST" class="p-6 sm:p-7">
                        @csrf
                        @if(isset($program))
                            @method('PUT')
                        @endif
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                            
                            <!-- Pilih Kabupaten -->
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-1.5">Kabupaten <span class="text-red-500">*</span></label>
                                <select name="kabupaten_id" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 text-slate-900 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all font-medium text-sm" required>
                                    <option value="">-- Pilih Kabupaten --</option>
                                    @foreach($kabupatens as $kab)
                                        <option value="{{ $kab->id }}" {{ (old('kabupaten_id', $program->kabupaten_id ?? '') == $kab->id) ? 'selected' : '' }}>
                                            {{ $kab->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('kabupaten_id')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Kode Program (OPSIONAL) -->
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-1.5">Kode Program <span class="text-slate-400 font-normal">(Opsional)</span></label>
                                <input type="text" name="kode" id="kode" value="{{ old('kode', $program->kode ?? '') }}" maxlength="5"
                                       class="w-full px-4 py-3 bg-slate-50 border border-slate-200 text-slate-900 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all font-mono font-bold uppercase text-sm" 
                                       placeholder="Contoh: RGS">
                                @error('kode')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                                <p class="text-[11px] text-slate-500 mt-1">Boleh dikosongkan. Sistem akan otomatis membuatkan kode unik.</p>
                            </div>

                            <!-- Nama Program -->
                            <div class="md:col-span-2">
                                <label class="block text-sm font-bold text-slate-700 mb-1.5">Nama Program <span class="text-red-500">*</span></label>
                                <input type="text" name="nama" id="nama" value="{{ old('nama', $program->nama ?? '') }}" required
                                       class="w-full px-4 py-3 bg-slate-50 border border-slate-200 text-slate-900 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all font-medium text-sm" 
                                       placeholder="Contoh: Rekrutmen Guru SMP">
                                @error('nama')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Kuota -->
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-1.5">Kuota Penerimaan <span class="text-red-500">*</span></label>
                                <input type="number" name="kuota" value="{{ old('kuota', $program->kuota ?? '') }}" required min="1"
                                       class="w-full px-4 py-3 bg-slate-50 border border-slate-200 text-slate-900 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all font-medium text-sm" 
                                       placeholder="Contoh: 50">
                                @error('kuota')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <!-- Status Aktif -->
                            <div class="flex items-center">
                                <label class="flex items-center gap-2 cursor-pointer mt-6">
                                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $program->is_active ?? true) ? 'checked' : '' }} class="w-5 h-5 text-blue-600 border-slate-300 rounded focus:ring-blue-500">
                                    <span class="text-sm font-semibold text-slate-700">Aktifkan Program Ini</span>
                                </label>
                            </div>

                            <!-- Tanggal Mulai -->
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-1.5">Tanggal Mulai <span class="text-red-500">*</span></label>
                                <!-- Diperbaiki format pemanggilan tanggalnya agar langsung Y-m-d -->
                                <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ old('tanggal_mulai', isset($program) ? $program->tanggal_mulai->format('Y-m-d') : '') }}" required
                                       class="w-full px-4 py-3 bg-slate-50 border border-slate-200 text-slate-900 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all font-medium text-sm">
                                @error('tanggal_mulai')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Tanggal Selesai -->
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-1.5">Tanggal Selesai <span class="text-red-500">*</span></label>
                                <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="{{ old('tanggal_selesai', isset($program) ? $program->tanggal_selesai->format('Y-m-d') : '') }}" required
                                       class="w-full px-4 py-3 bg-slate-50 border border-slate-200 text-slate-900 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all font-medium text-sm">
                                @error('tanggal_selesai')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Deskripsi -->
                            <div class="md:col-span-2">
                                <label class="block text-sm font-bold text-slate-700 mb-1.5">Deskripsi Singkat (Opsional)</label>
                                <textarea name="deskripsi" rows="2" 
                                          class="w-full px-4 py-3 bg-slate-50 border border-slate-200 text-slate-900 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all font-medium text-sm" 
                                          placeholder="Jelaskan secara singkat mengenai program ini...">{{ old('deskripsi', $program->deskripsi ?? '') }}</textarea>
                                @error('deskripsi')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        <!-- Tombol Aksi -->
                        <div class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-slate-100">
                            <a href="{{ route('admin.programs.index') }}" class="px-5 py-2.5 rounded-xl font-semibold text-sm text-slate-600 bg-slate-100 hover:bg-slate-200 transition-all">
                                Batal
                            </a>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-xl font-bold text-sm transition-all shadow-lg shadow-blue-500/30 flex items-center gap-2">
                                <i class="bi bi-save-fill"></i> Simpan Program
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    @push('scripts')
    <script>
        // LOGIKA AUTO-SUGGEST KODE PROGRAM
        let isKodeManuallyEdited = false;
        const kodeInput = document.getElementById('kode');

        // Jika ada value lama (saat edit), anggap sudah diedit manual
        if (kodeInput.value !== '') {
            isKodeManuallyEdited = true;
        }

        kodeInput.addEventListener('input', function() {
            isKodeManuallyEdited = true;
            this.value = this.value.toUpperCase();
        });

        document.getElementById('nama').addEventListener('input', function() {
            if (!isKodeManuallyEdited) {
                const words = this.value.trim().split(/\s+/);
                if (words.length > 0 && words[0] !== '') {
                    let suggestion = words.map(w => w.charAt(0)).join('').substring(0, 5).toUpperCase();
                    kodeInput.value = suggestion;
                } else {
                    kodeInput.value = '';
                }
            }
        });

        // ==========================================
        // TAMBAHAN BARU: VALIDASI TANGGAL MULAI & SELESAI
        // ==========================================
        const tglMulai = document.getElementById('tanggal_mulai');
        const tglSelesai = document.getElementById('tanggal_selesai');

        tglMulai.addEventListener('change', function() {
            if (this.value) {
                // Set tanggal minimal untuk tanggal selesai
                tglSelesai.min = this.value;
                
                // Jika tanggal selesai sudah terisi tapi lebih kecil dari tanggal mulai, reset
                if (tglSelesai.value && tglSelesai.value < this.value) {
                    tglSelesai.value = this.value;
                }
            }
        });

        // Jalankan saat halaman dimuat (jika mode edit)
        if (tglMulai.value) {
            tglSelesai.min = tglMulai.value;
        }
    </script>
    @endpush
</body>
</html>