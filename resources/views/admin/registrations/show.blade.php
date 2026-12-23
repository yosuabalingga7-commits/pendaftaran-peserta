<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pendaftar - Admin</title>
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- Vite (Tailwind) -->
    @vite('resources/css/app.css')
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-slate-100 text-slate-800 antialiased min-h-screen pb-12">

    <!-- Navbar Atas (Simple) -->
    <nav class="bg-white shadow-sm border-b border-slate-200 px-6 py-4 flex items-center justify-between sticky top-0 z-50">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.registrations.index') }}" class="text-slate-500 hover:text-blue-600 transition-colors">
                <i class="bi bi-arrow-left text-xl"></i> Kembali
            </a>
            <span class="text-slate-300 hidden sm:block">|</span>
            <h1 class="font-bold text-lg text-slate-800 hidden sm:block">Detail Pendaftar</h1>
        </div>
        <div class="font-mono text-xs sm:text-sm font-bold bg-blue-50 text-blue-600 px-3 py-2 rounded-lg border border-blue-200">
            {{ $registration->kode_registrasi }}
        </div>
    </nav>

    <!-- Konten Utama -->
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 sm:mt-8">
        
        @if(session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl shadow-sm flex items-center gap-2">
                <i class="bi bi-check-circle-fill text-emerald-500"></i>
                {{ session('success') }}
            </div>
        @endif
        
        @if($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl shadow-sm">
                <div class="flex items-center gap-2 font-bold mb-1">
                    <i class="bi bi-exclamation-triangle-fill"></i> Gagal Menyimpan!
                </div>
                <ul class="list-disc list-inside text-sm ml-6">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8">
            
            <!-- KOLOM KIRI: Data Diri (2/3 Lebar) -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-900 to-blue-700 px-6 py-4 border-b border-slate-200">
                        <h2 class="text-white font-bold text-lg flex items-center gap-2">
                            <i class="bi bi-person-vcard"></i> Biodata Pendaftar
                        </h2>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-8">
                            <div>
                                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Nama Lengkap</p>
                                <p class="font-bold text-slate-900 text-lg">{{ $registration->nama_lengkap }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">NIK (16 Digit)</p>
                                <p class="font-bold text-slate-900 text-lg">{{ $registration->nik }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Jenis Kelamin</p>
                                <p class="font-medium text-slate-800">{{ $registration->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Tanggal Lahir</p>
                                <p class="font-medium text-slate-800">{{ $registration->tanggal_lahir->format('d F Y') }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Email</p>
                                <p class="font-medium text-slate-800 break-all">{{ $registration->email }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">No. HP / WhatsApp</p>
                                <p class="font-medium text-slate-800">{{ $registration->no_hp }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Pendidikan Terakhir</p>
                                <p class="font-medium text-slate-800">{{ $registration->pendidikan_terakhir }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Program & Kabupaten</p>
                                <p class="font-medium text-slate-800">{{ $registration->program->nama }} ({{ $registration->program->kabupaten->nama }})</p>
                            </div>
                            <div class="md:col-span-2">
                                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Alamat Lengkap</p>
                                <p class="font-medium text-slate-800 bg-slate-50 p-3 rounded-lg border border-slate-100">{{ $registration->alamat }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- BERKAS YANG DIUNGGAH -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="bg-slate-50 px-6 py-4 border-b border-slate-200">
                        <h2 class="font-bold text-slate-800 text-lg flex items-center gap-2">
                            <i class="bi bi-folder2-open text-blue-600"></i> Berkas Persyaratan
                        </h2>
                    </div>
                    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        
                        <!-- Pas Foto -->
                        <a href="{{ $registration->pas_foto_url }}" target="_blank" class="flex items-center gap-3 p-4 border border-slate-200 rounded-xl hover:bg-blue-50 hover:border-blue-300 transition-colors group">
                            <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-colors">
                                <i class="bi bi-image text-xl"></i>
                            </div>
                            <div>
                                <p class="font-bold text-slate-800 text-sm">Pas Foto</p>
                                <p class="text-xs text-slate-500">Lihat File</p>
                            </div>
                        </a>

                        <!-- KTP -->
                        <a href="{{ $registration->ktp_url }}" target="_blank" class="flex items-center gap-3 p-4 border border-slate-200 rounded-xl hover:bg-blue-50 hover:border-blue-300 transition-colors group">
                            <div class="w-10 h-10 bg-indigo-100 text-indigo-600 rounded-lg flex items-center justify-center group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                                <i class="bi bi-person-badge text-xl"></i>
                            </div>
                            <div>
                                <p class="font-bold text-slate-800 text-sm">Scan KTP</p>
                                <p class="text-xs text-slate-500">Lihat File</p>
                            </div>
                        </a>

                        <!-- CV -->
                        <a href="{{ $registration->cv_url }}" target="_blank" class="flex items-center gap-3 p-4 border border-slate-200 rounded-xl hover:bg-blue-50 hover:border-blue-300 transition-colors group">
                            <div class="w-10 h-10 bg-cyan-100 text-cyan-600 rounded-lg flex items-center justify-center group-hover:bg-cyan-600 group-hover:text-white transition-colors">
                                <i class="bi bi-file-earmark-person text-xl"></i>
                            </div>
                            <div>
                                <p class="font-bold text-slate-800 text-sm">Curriculum Vitae</p>
                                <p class="text-xs text-slate-500">Lihat File PDF</p>
                            </div>
                        </a>

                        <!-- Ijazah -->
                        <a href="{{ $registration->ijazah_url }}" target="_blank" class="flex items-center gap-3 p-4 border border-slate-200 rounded-xl hover:bg-blue-50 hover:border-blue-300 transition-colors group">
                            <div class="w-10 h-10 bg-emerald-100 text-emerald-600 rounded-lg flex items-center justify-center group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                                <i class="bi bi-file-earmark-medical text-xl"></i>
                            </div>
                            <div>
                                <p class="font-bold text-slate-800 text-sm">Ijazah Terakhir</p>
                                <p class="text-xs text-slate-500">Lihat File PDF</p>
                            </div>
                        </a>

                        <!-- Portofolio (Tampil hanya jika ada) -->
                        @if($registration->portofolio_path)
                        <a href="{{ $registration->portofolio_url }}" target="_blank" class="sm:col-span-2 flex items-center gap-3 p-4 border border-slate-200 rounded-xl hover:bg-blue-50 hover:border-blue-300 transition-colors group">
                            <div class="w-10 h-10 bg-amber-100 text-amber-600 rounded-lg flex items-center justify-center group-hover:bg-amber-600 group-hover:text-white transition-colors">
                                <i class="bi bi-briefcase text-xl"></i>
                            </div>
                            <div>
                                <p class="font-bold text-slate-800 text-sm">Portofolio</p>
                                <p class="text-xs text-slate-500">Lihat File (PDF/ZIP)</p>
                            </div>
                        </a>
                        @endif

                    </div>
                </div>
            </div>

            <!-- KOLOM KANAN: Panel Verifikasi (1/3 Lebar) -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-lg border border-slate-200 lg:sticky lg:top-24">
                    <div class="bg-slate-900 px-6 py-4 border-b border-slate-800 rounded-t-2xl">
                        <h2 class="text-white font-bold text-lg flex items-center gap-2">
                            <i class="bi bi-shield-check text-emerald-400"></i> Form Verifikasi
                        </h2>
                    </div>
                    
                    <form action="{{ route('admin.registrations.update-status', $registration->id) }}" method="POST" class="p-6">
                        @csrf
                        @method('PATCH')
                        
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Ubah Status Kelulusan <span class="text-red-500">*</span></label>
                            <!-- Script JS onchange untuk handle required -->
                            <select name="status" id="statusSelect" onchange="toggleCatatan()" class="w-full border border-slate-300 rounded-xl p-3.5 focus:ring-2 focus:ring-blue-500 font-medium text-slate-800 bg-slate-50">
                                <option value="pending" {{ $registration->status == 'pending' ? 'selected' : '' }}>Pending (Menunggu)</option>
                                <option value="diterima" {{ $registration->status == 'diterima' ? 'selected' : '' }}>Terima Berkas (Valid)</option>
                                <option value="ditolak" {{ $registration->status == 'ditolak' ? 'selected' : '' }}>Tolak Berkas (Tidak Valid)</option>
                            </select>
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Catatan Admin 
                                <span id="labelWajib" class="text-red-500 hidden">* (Wajib diisi)</span>
                            </label>
                            <textarea name="catatan_admin" id="catatanInput" rows="4" class="w-full border border-slate-300 rounded-xl p-3.5 focus:ring-2 focus:ring-blue-500 text-sm" placeholder="Berikan alasan penolakan atau instruksi tambahan...">{{ $registration->catatan_admin }}</textarea>
                            <p class="text-xs text-slate-500 mt-1">Kolom ini WAJIB diisi jika memilih status "Tolak".</p>
                        </div>

                        <button type="submit" class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-700 hover:to-cyan-700 text-white px-5 py-3.5 rounded-xl font-bold transition-all shadow-lg shadow-blue-500/30 hover:-translate-y-0.5">
                            <i class="bi bi-save"></i> Simpan Keputusan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Script untuk membuat catatan required secara dinamis -->
    <script>
        function toggleCatatan() {
            const status = document.getElementById('statusSelect').value;
            const catatanInput = document.getElementById('catatanInput');
            const labelWajib = document.getElementById('labelWajib');

            if (status === 'ditolak') {
                // Jika ditolak, kolom catatan WAJIB diisi (client-side)
                catatanInput.setAttribute('required', 'required');
                catatanInput.classList.add('border-red-300', 'bg-red-50'); // Beri tanda visual merah
                labelWajib.classList.remove('hidden');
            } else {
                // Jika selain ditolak, hapus required
                catatanInput.removeAttribute('required');
                catatanInput.classList.remove('border-red-300', 'bg-red-50');
                labelWajib.classList.add('hidden');
            }
        }
        // Jalankan saat halaman pertama kali dimuat (untuk berjaga-jaga jika status sudah 'ditolak')
        document.addEventListener("DOMContentLoaded", toggleCatatan);
    </script>
</body>
</html>