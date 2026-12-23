@extends('layouts.public')

@section('content')
<!-- 1. HERO SECTION -->
<div class="relative overflow-hidden w-full">
    
    <!-- GAMBAR BACKGROUND (Menggunakan background.png) -->
    <div class="absolute inset-0 z-0 w-full">
        <img src="{{ asset('img/background.png') }}" alt="Background" class="w-full h-full object-cover">
        <!-- LAPISAN GRADASI BIRU TRANSPARAN (Agar teks terbaca & menyatu ke bawah) -->
        <div class="absolute inset-0 bg-gradient-to-b from-blue-900/90 via-blue-800/80 to-slate-50"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-20 pb-48 text-center z-10">
        
        <!-- Bagian Selamat Datang -->
        <div class="mb-6 flex flex-col items-center justify-center">
            <span class="inline-block py-2 px-5 rounded-full bg-white/10 text-white backdrop-blur-md text-sm md:text-base font-semibold tracking-widest uppercase border border-white/20 shadow-lg">
                Selamat Datang
            </span>
            <span class="mt-3 inline-block text-amber-300 font-bold text-sm md:text-base tracking-wide drop-shadow-md">
                <i class="bi bi-star-fill me-1"></i> Program "Orang Papua Dilarang Menganggur"
            </span>
        </div>

        <h1 class="text-4xl md:text-6xl font-extrabold text-white tracking-tight mb-5 leading-tight drop-shadow-lg">
            LP3TKP SIKLOP
        </h1>
        <h2 class="text-xl md:text-2xl font-semibold text-emerald-300 mb-6 drop-shadow-md">
            Lembaga Pendidikan, Pelatihan dan Penyediaan Tenaga Kerja Papua
        </h2>
        <p class="mt-4 max-w-2xl mx-auto text-base md:text-lg text-blue-50 mb-12 leading-relaxed drop-shadow">
            Mencetak Generasi Emas Orang Asli Papua (OAP) yang tangguh, berkarakter mental juara, dan mandiri secara ekonomi di tanahnya sendiri.
        </p>
        
        <!-- Tombol Aksi -->
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="#programs" class="bg-white text-blue-900 px-8 py-4 rounded-full font-bold text-lg hover:bg-slate-50 transition-all shadow-xl hover:-translate-y-1">
                Lihat Program Pendaftaran
            </a>
            <button onclick="document.getElementById('modalVisiMisi').showModal()" class="bg-white/10 text-white border border-white/30 backdrop-blur-md px-8 py-4 rounded-full font-bold text-lg hover:bg-white/20 transition-all hover:-translate-y-1 flex items-center justify-center gap-2">
                <i class="bi bi-info-circle-fill"></i> Visi & Misi
            </button>
        </div>
    </div>
</div>

<!-- 2. SECTION PAPAN PENDAFTARAN -->
<div class="relative z-10 bg-white w-full rounded-t-[3rem] shadow-[0_-10px_40px_rgba(0,0,0,0.1)] -mt-20 pt-16" id="programs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-24">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4">Pendaftaran Sedang Dibuka</h2>
            <p class="text-lg text-slate-500 max-w-2xl mx-auto">Silakan pilih program pelatihan/kerja yang tersedia di wilayah kabupaten Anda di bawah ini.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="programGrid">
            @forelse($kabupatens as $kabupaten)
                <!-- Logika: Jika index >= 3, tambahkan class 'hidden' dan 'program-extra' -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 hover-card {{ $loop->index >= 3 ? 'hidden program-extra' : '' }}">
                    <div class="flex items-center gap-4 mb-5 border-b border-slate-100 pb-4">
                        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center">
                            <i class="bi bi-geo-alt-fill text-2xl"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-0.5">Kabupaten</p>
                            <h3 class="text-xl font-bold text-slate-900">{{ $kabupaten->nama }}</h3>
                        </div>
                    </div>

                    <div class="space-y-4">
                        @if($kabupaten->programs->isEmpty())
                            <div class="text-center py-6 bg-slate-50 rounded-xl border border-dashed border-slate-200">
                                <i class="bi bi-inbox text-slate-400 text-3xl mb-2 block"></i>
                                <p class="text-slate-500 text-sm">Belum ada program aktif.</p>
                            </div>
                        @else
                            @foreach($kabupaten->programs as $program)
                                <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 hover:bg-white transition-colors group">
                                    <h4 class="font-bold text-slate-800 text-base mb-3 group-hover:text-blue-600 transition-colors">{{ $program->nama }}</h4>
                                    
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-1.5 text-sm font-medium text-slate-500 bg-white px-3 py-1.5 rounded-lg border border-slate-200">
                                            <i class="bi bi-people-fill text-blue-500"></i>
                                            <span>Kuota: {{ $program->kuota }}</span>
                                        </div>
                                        
                                        <!-- PERUBAHAN LOGIKA: Cek Tanggal Mulai & Selesai -->
                                        @if(now()->lt($program->tanggal_mulai))
                                            <!-- Tombol jika belum dibuka -->
                                            <button type="button" onclick="showComingSoon('{{ $program->tanggal_mulai->translatedFormat('d F Y') }}')" class="text-sm font-bold text-slate-600 bg-slate-200 hover:bg-slate-300 px-4 py-2 rounded-lg shadow-sm transition-colors flex items-center gap-1.5">
                                                Belum Dibuka <i class="bi bi-clock"></i>
                                            </button>
                                        @elseif(now()->gt($program->tanggal_selesai))
                                            <!-- Tombol jika sudah ditutup -->
                                            <button type="button" disabled class="text-sm font-bold text-red-600 bg-red-100 px-4 py-2 rounded-lg shadow-sm transition-colors flex items-center gap-1.5 cursor-not-allowed">
                                                Ditutup <i class="bi bi-x-circle"></i>
                                            </button>
                                        @else
                                            <!-- Tombol Normal jika sedang buka -->
                                            <a href="{{ route('public.create', ['program_id' => $program->id]) }}" class="text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg shadow-sm transition-colors flex items-center gap-1.5">
                                                Pilih <i class="bi bi-arrow-right"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full">
                    <div class="bg-amber-50 border border-amber-200 text-amber-800 rounded-2xl p-8 text-center max-w-2xl mx-auto">
                        <i class="bi bi-exclamation-triangle-fill text-4xl mb-3 block text-amber-500"></i>
                        <h3 class="text-xl font-bold mb-2">Belum Ada Pendaftaran</h3>
                        <p>Saat ini belum ada kabupaten yang membuka pendaftaran. Silakan cek kembali nanti.</p>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Tombol Lihat Selengkapnya -->
        @if($kabupatens->count() > 3)
            <div class="mt-12 text-center">
                <button type="button" id="btnLihatSelengkapnya" onclick="togglePrograms()" class="inline-flex items-center gap-2 bg-blue-50 text-blue-600 border border-blue-200 hover:bg-blue-100 cursor-pointer px-8 py-3.5 rounded-full font-bold transition-all shadow-sm">
                    <span id="textBtnProgram">Lihat Semua Program</span> 
                    <i class="bi bi-chevron-down transition-transform duration-300" id="iconToggleProgram"></i>
                </button>
            </div>
        @endif
    </div>
</div>

<!-- 3. SECTION GALERI KEGIATAN -->
<div class="relative z-20 bg-gradient-to-b from-slate-50 via-white to-white w-full rounded-t-[3rem] shadow-[0_-10px_30px_rgba(0,0,0,0.05)] -mt-10 pt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-24">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4">Galeri Kegiatan</h2>
            <p class="text-lg text-slate-500 max-w-2xl mx-auto">Dokumentasi berbagai pelatihan, perekrutan, dan aktivitas LP3TKP SIKLOP di lapangan.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            <!-- Foto 1 -->
            <div class="group relative overflow-hidden rounded-2xl shadow-sm aspect-[4/3] cursor-pointer">
                <img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Pelatihan" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-slate-900/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-6">
                    <p class="text-white font-bold text-lg translate-y-4 group-hover:translate-y-0 transition-transform duration-300">Pelatihan Soft Skill Pemuda</p>
                </div>
            </div>
            <!-- Foto 2 -->
            <div class="group relative overflow-hidden rounded-2xl shadow-sm aspect-[4/3] cursor-pointer">
                <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Rapat" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-slate-900/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-6">
                    <p class="text-white font-bold text-lg translate-y-4 group-hover:translate-y-0 transition-transform duration-300">Kemitraan Dunia Usaha</p>
                </div>
            </div>
            <!-- Foto 3 -->
            <div class="group relative overflow-hidden rounded-2xl shadow-sm aspect-[4/3] cursor-pointer">
                <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Seminar" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-slate-900/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-6">
                    <p class="text-white font-bold text-lg translate-y-4 group-hover:translate-y-0 transition-transform duration-300">Seminar Kepemimpinan OAP</p>
                </div>
            </div>
            <!-- Foto 4 -->
            <div class="group relative overflow-hidden rounded-2xl shadow-sm aspect-[4/3] cursor-pointer">
                <img src="https://images.unsplash.com/photo-1531482615713-2afd69097998?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Kerja" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-slate-900/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-6">
                    <p class="text-white font-bold text-lg translate-y-4 group-hover:translate-y-0 transition-transform duration-300">Penyaluran Tenaga Kerja</p>
                </div>
            </div>
            <!-- Foto 5 -->
            <div class="group relative overflow-hidden rounded-2xl shadow-sm aspect-[4/3] cursor-pointer">
                <img src="https://images.unsplash.com/photo-1517048676732-d65bc937f952?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Diskusi" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-slate-900/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-6">
                    <p class="text-white font-bold text-lg translate-y-4 group-hover:translate-y-0 transition-transform duration-300">Kelas Manajemen Keuangan</p>
                </div>
            </div>
            <!-- Foto 6 -->
            <div class="group relative overflow-hidden rounded-2xl shadow-sm aspect-[4/3] cursor-pointer">
                <img src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Kontrak" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-slate-900/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-6">
                    <p class="text-white font-bold text-lg translate-y-4 group-hover:translate-y-0 transition-transform duration-300">Penandatanganan Kontrak Kerja</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 4. SECTION MITRA KOLABORASI -->
<div class="bg-slate-50 py-20 border-t border-slate-200 w-full">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-2xl md:text-3xl font-bold text-slate-900 mb-3">Mitra Kolaborasi Kami</h2>
            <p class="text-slate-500 max-w-2xl mx-auto">LP3TKP SIKLOP bekerja sama dengan berbagai instansi pemerintah dan perusahaan swasta untuk menyalurkan tenaga kerja terbaik.</p>
        </div>

        <div class="flex flex-wrap justify-center items-center gap-8 md:gap-16">
            <div class="p-4 bg-white rounded-2xl shadow-sm border border-slate-200 transition-all duration-300 hover:shadow-lg hover:-translate-y-1 group">
                <img src="{{ asset('img/logo.png') }}" alt="Logo Mitra 1" class="h-16 md:h-20 object-contain grayscale group-hover:grayscale-0 transition-all duration-300">
            </div>
            <div class="p-4 bg-white rounded-2xl shadow-sm border border-slate-200 transition-all duration-300 hover:shadow-lg hover:-translate-y-1 group">
                <img src="{{ asset('img/logo.png') }}" alt="Logo Mitra 2" class="h-16 md:h-20 object-contain grayscale group-hover:grayscale-0 transition-all duration-300">
            </div>
            <div class="p-4 bg-white rounded-2xl shadow-sm border border-slate-200 transition-all duration-300 hover:shadow-lg hover:-translate-y-1 group">
                <img src="{{ asset('img/logo.png') }}" alt="Logo Mitra 3" class="h-16 md:h-20 object-contain grayscale group-hover:grayscale-0 transition-all duration-300">
            </div>
            <div class="p-4 bg-white rounded-2xl shadow-sm border border-slate-200 transition-all duration-300 hover:shadow-lg hover:-translate-y-1 group">
                <img src="{{ asset('img/logo.png') }}" alt="Logo Mitra 4" class="h-16 md:h-20 object-contain grayscale group-hover:grayscale-0 transition-all duration-300">
            </div>
        </div>
    </div>
</div>

<!-- 5. MODAL BAWAAN HTML5 (Visi Misi) -->
<dialog id="modalVisiMisi" class="bg-transparent p-0 m-auto backdrop:bg-slate-900/60 backdrop:backdrop-blur-sm">
    <div class="bg-white rounded-3xl shadow-2xl w-[90vw] max-w-2xl overflow-hidden transform transition-all">
        <div class="bg-gradient-to-r from-blue-900 to-blue-700 px-6 py-5 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center text-white">
                    <i class="bi bi-buildings text-xl"></i>
                </div>
                <div>
                    <h3 class="text-white font-bold text-lg">Profil Lembaga</h3>
                    <p class="text-blue-200 text-xs">LP3TKP SIKLOP</p>
                </div>
            </div>
            <button onclick="document.getElementById('modalVisiMisi').close()" class="text-white/70 hover:text-white transition-colors bg-white/10 hover:bg-white/20 p-2 rounded-full">
                <i class="bi bi-x-lg text-xl"></i>
            </button>
        </div>

        <div class="p-6 md:p-8 max-h-[70vh] overflow-y-auto space-y-6">
            <div class="bg-blue-50 border border-blue-100 p-5 rounded-2xl relative overflow-hidden">
                <div class="absolute top-0 right-0 w-24 h-24 bg-blue-100 rounded-bl-full -z-10 opacity-50"></div>
                <h4 class="font-bold text-blue-900 mb-2 flex items-center gap-2">
                    <i class="bi bi-eye-fill"></i> Visi Utama
                </h4>
                <p class="text-slate-600 italic text-sm leading-relaxed relative z-10">
                    "Mencetak Generasi Emas Orang Asli Papua (OAP) yang tangguh, berkarakter mental juara, dan mandiri secara ekonomi di tanahnya sendiri."
                </p>
            </div>

            <div>
                <h4 class="font-bold text-slate-900 mb-3 flex items-center gap-2">
                    <i class="bi bi-bullseye text-emerald-500"></i> Misi Gerakan
                </h4>
                <ul class="space-y-3 text-sm text-slate-600">
                    <li class="flex items-start gap-3">
                        <i class="bi bi-check-circle-fill text-emerald-500 mt-0.5"></i>
                        <span><strong class="text-slate-800">Mengikis Mentalitas Rendah Diri:</strong> Membangun keberanian, kepercayaan diri, dan memulihkan kesehatan mental (jiwa) pemuda OAP.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i class="bi bi-check-circle-fill text-emerald-500 mt-0.5"></i>
                        <span><strong class="text-slate-800">Peningkatan Kompetensi Kerja Terapan:</strong> Menyediakan kelas soft skill, manajemen waktu, dan keuangan agar siap bersaing.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i class="bi bi-check-circle-fill text-emerald-500 mt-0.5"></i>
                        <span><strong class="text-slate-800">Penyaluran Tenaga Kerja Agresif:</strong> Menjalin kemitraan dengan perusahaan untuk langsung menyerap alumni lewat kontrak resmi.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i class="bi bi-check-circle-fill text-emerald-500 mt-0.5"></i>
                        <span><strong class="text-slate-800">Edukasi Kepemimpinan dan Agen Perubahan:</strong> Mendorong pelajar/mahasiswa agar fokus meningkatkan kapasitas diri dan menjauhi aksi destruktif.</span>
                    </li>
                </ul>
            </div>

            <div>
                <h4 class="font-bold text-slate-900 mb-3 flex items-center gap-2">
                    <i class="bi bi-geo-alt-fill text-amber-500"></i> Tujuan Dasar
                </h4>
                <ul class="space-y-2 text-sm text-slate-600">
                    <li class="flex items-start gap-2">
                        <i class="bi bi-dot text-2xl text-blue-500 leading-none"></i>
                        <span>Meminimalisir angka putus sekolah dan pengangguran usia produktif di wilayah Kota dan Kabupaten Jayapura.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="bi bi-dot text-2xl text-blue-500 leading-none"></i>
                        <span>Membantu pemerintah daerah dalam meningkatkan Indeks Pembangunan Manusia (IPM) melalui penguatan SDM lokal dari akar rumput.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</dialog>
@endsection

@push('scripts')
<script>
    function togglePrograms() {
        const hiddenPrograms = document.querySelectorAll('.program-extra');
        const btnText = document.getElementById('textBtnProgram');
        const btnIcon = document.getElementById('iconToggleProgram');
        
        if (hiddenPrograms.length === 0) return;
        const isCurrentlyHidden = hiddenPrograms[0].classList.contains('hidden');

        hiddenPrograms.forEach(el => {
            if (isCurrentlyHidden) el.classList.remove('hidden');
            else el.classList.add('hidden');
        });

        if (isCurrentlyHidden) {
            btnText.textContent = 'Tampilkan Lebih Sedikit';
            btnIcon.classList.add('rotate-180');
        } else {
            btnText.textContent = 'Lihat Semua Program';
            btnIcon.classList.remove('rotate-180');
        }
    }

    function showComingSoon(tanggal) {
        Swal.fire({
            title: 'Belum Dibuka',
            html: `Pendaftaran Program ini akan dibuka sesuai jadwal pada tanggal <strong class="text-blue-600">${tanggal}</strong>.<br><br>Silakan pantau terus website kami agar tidak terlewatkan.`,
            icon: 'info',
            confirmButtonColor: '#2563eb',
            confirmButtonText: 'Mengerti'
        });
    }

    if (window.top !== window.self) {
        window.top.location = window.self.location;
    }

    const urlParams = new URLSearchParams(window.location.search);
    for (let [key, value] of urlParams) {
        if (/<[a-z][\s\S]*>/i.test(value)) {
            console.warn("Percobaan XSS terdeteksi dan diblokir.");
            urlParams.delete(key);
            window.history.replaceState({}, '', `${window.location.pathname}?${urlParams.toString()}`);
        }
    }
</script>
@endpush