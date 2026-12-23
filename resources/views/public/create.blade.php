@extends('layouts.public')

@section('content')
<!-- 1. LATAR BELAKANG GRADASI FULL BODY -->
<div class="relative min-h-screen bg-slate-50 py-12 overflow-hidden">
    
    <!-- Ornamen Gradasi Abstrak -->
    <div class="absolute top-0 left-0 w-full h-[60vh] overflow-hidden -z-10 pointer-events-none">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-600/40 via-cyan-500/30 to-indigo-600/40"></div>
        <div class="absolute -top-[20%] -left-[10%] w-[60%] h-full bg-blue-500 rounded-full blur-[120px] opacity-40"></div>
        <div class="absolute top-0 right-0 w-[60%] h-full bg-cyan-400 rounded-full blur-[120px] opacity-30"></div>
    </div>

    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 z-10">
        
        @php
            $isEdit = isset($registration);
        @endphp

        <!-- Header -->
        <div class="text-center mb-12 pt-8">
            <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 tracking-tight drop-shadow-sm">
                {{ $isEdit ? 'Perbaiki Data Pendaftaran' : 'Formulir Pendaftaran' }}
            </h1>
            <p class="mt-4 text-base md:text-lg text-slate-700 max-w-2xl mx-auto font-medium">
                {{ $isEdit ? 'Silakan perbaiki data atau berkas yang salah sesuai catatan dari Admin di bawah ini.' : 'Lengkapi data diri Anda dengan benar dan pastikan berkas yang diunggah sesuai ketentuan.' }}
            </p>
        </div>

        @if($isEdit && $registration->catatan_admin)
            <div class="mb-6 bg-amber-50/90 backdrop-blur-sm border border-amber-200 text-amber-800 px-5 py-4 rounded-xl shadow-sm">
                <strong class="font-bold block mb-1"><i class="bi bi-info-circle-fill me-2"></i> Catatan dari Admin:</strong>
                <p>{{ $registration->catatan_admin }}</p>
            </div>
        @endif

        <!-- Alert Error Global -->
        @if(session('error'))
            <div class="mb-6 bg-red-50/90 backdrop-blur-sm border border-red-200 text-red-700 px-4 py-3 rounded-xl relative shadow-sm" role="alert">
                <span class="block sm:inline font-semibold">{{ session('error') }}</span>
            </div>
        @endif
        @if ($errors->any())
            <div class="mb-6 bg-red-50/90 backdrop-blur-sm border border-red-200 text-red-700 px-4 py-3 rounded-xl shadow-sm">
                <strong class="font-bold">Terdapat kesalahan input:</strong>
                <ul class="mt-2 list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Card Form -->
        <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.08)] border border-white/60 overflow-hidden">
            <form action="{{ $isEdit ? route('public.update', $registration->kode_registrasi) : route('public.store') }}" method="POST" enctype="multipart/form-data" id="registrationForm">
                @csrf
                @if($isEdit)
                    @method('PUT')
                @endif
                
                <!-- Bagian 1: Pilih Program -->
                <div class="p-6 md:p-8 bg-slate-50/50 border-b border-slate-100/50">
                    <h2 class="text-lg font-bold text-slate-800 mb-5 flex items-center gap-3">
                        <span class="w-8 h-8 rounded-full bg-gradient-to-br from-cyan-500 to-blue-600 text-white flex items-center justify-center text-sm shadow-md shadow-blue-500/30">1</span>
                        Pilih Jalur Pendaftaran
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Kabupaten {!! $isEdit ? '' : '<span class="text-red-500">*</span>' !!}</label>
                            <select id="kabupatenSelect" class="w-full bg-white/80 border border-slate-300 text-slate-900 rounded-xl focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 block p-3.5 transition-all shadow-sm {{ $isEdit ? 'opacity-70 cursor-not-allowed' : '' }}" {{ $isEdit ? 'disabled' : 'required' }}>
                                <option value="">-- Pilih Kabupaten --</option>
                                @foreach ($kabupatens as $kab)
                                    <option value="{{ $kab->id }}" {{ ($isEdit && $registration->program->kabupaten_id == $kab->id) ? 'selected' : '' }}>
                                        {{ $kab->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Program / Jalur {!! $isEdit ? '' : '<span class="text-red-500">*</span>' !!}</label>
                            <select name="{{ $isEdit ? '' : 'program_id' }}" id="programSelect" class="w-full bg-white/80 border border-slate-300 text-slate-900 rounded-xl focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 block p-3.5 transition-all shadow-sm {{ $isEdit ? 'opacity-70 cursor-not-allowed' : '' }}" {{ $isEdit ? 'disabled' : 'required' }}>
                                @if($isEdit)
                                    <option value="{{ $registration->program_id }}" selected>{{ $registration->program->nama }}</option>
                                @else
                                    <option value="">-- Pilih Kabupaten Dahulu --</option>
                                @endif
                            </select>
                            @if($isEdit)
                                <input type="hidden" name="program_id" value="{{ $registration->program_id }}">
                            @endif
                        </div>
                    </div>
                    @if($isEdit)
                        <p class="text-xs text-amber-600 mt-2 font-medium"><i class="bi bi-lock-fill me-1"></i> Jalur pendaftaran tidak dapat diubah saat proses perbaikan.</p>
                    @endif
                </div>

                <!-- Bagian 2: Data Diri -->
                <div class="p-6 md:p-8 bg-white/40">
                    <h2 class="text-lg font-bold text-slate-800 mb-5 flex items-center gap-3">
                        <span class="w-8 h-8 rounded-full bg-gradient-to-br from-cyan-500 to-blue-600 text-white flex items-center justify-center text-sm shadow-md shadow-blue-500/30">2</span>
                        Data Diri
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $registration->nama_lengkap ?? '') }}" class="w-full bg-white/80 border border-slate-300 text-slate-900 rounded-xl focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 block p-3.5 shadow-sm" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">NIK (16 digit) <span class="text-red-500">*</span></label>
                            <input type="text" name="nik" value="{{ old('nik', $registration->nik ?? '') }}" maxlength="16" class="w-full bg-white/80 border border-slate-300 text-slate-900 rounded-xl focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 block p-3.5 shadow-sm" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Email <span class="text-red-500">*</span></label>
                            <input type="email" name="email" value="{{ old('email', $registration->email ?? '') }}" class="w-full bg-white/80 border border-slate-300 text-slate-900 rounded-xl focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 block p-3.5 shadow-sm" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">No. HP / WhatsApp <span class="text-red-500">*</span></label>
                            <input type="tel" name="no_hp" value="{{ old('no_hp', $registration->no_hp ?? '') }}" class="w-full bg-white/80 border border-slate-300 text-slate-900 rounded-xl focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 block p-3.5 shadow-sm" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Jenis Kelamin <span class="text-red-500">*</span></label>
                            <select name="jenis_kelamin" class="w-full bg-white/80 border border-slate-300 text-slate-900 rounded-xl focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 block p-3.5 shadow-sm" required>
                                <option value="">-- Pilih --</option>
                                <option value="L" {{ old('jenis_kelamin', $registration->jenis_kelamin ?? '') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jenis_kelamin', $registration->jenis_kelamin ?? '') == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Tanggal Lahir <span class="text-red-500">*</span></label>
                            <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $isEdit ? $registration->tanggal_lahir->format('Y-m-d') : '') }}" class="w-full bg-white/80 border border-slate-300 text-slate-900 rounded-xl focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 block p-3.5 shadow-sm" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Pendidikan Terakhir <span class="text-red-500">*</span></label>
                            <select name="pendidikan_terakhir" class="w-full bg-white/80 border border-slate-300 text-slate-900 rounded-xl focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 block p-3.5 shadow-sm" required>
                                <option value="">-- Pilih --</option>
                                <option value="SMA/SMK" {{ old('pendidikan_terakhir', $registration->pendidikan_terakhir ?? '') == 'SMA/SMK' ? 'selected' : '' }}>SMA / SMK</option>
                                <option value="D3" {{ old('pendidikan_terakhir', $registration->pendidikan_terakhir ?? '') == 'D3' ? 'selected' : '' }}>D3 (Diploma)</option>
                                <option value="S1" {{ old('pendidikan_terakhir', $registration->pendidikan_terakhir ?? '') == 'S1' ? 'selected' : '' }}>S1 (Sarjana)</option>
                                <option value="S2" {{ old('pendidikan_terakhir', $registration->pendidikan_terakhir ?? '') == 'S2' ? 'selected' : '' }}>S2 (Magister)</option>
                                <option value="S3" {{ old('pendidikan_terakhir', $registration->pendidikan_terakhir ?? '') == 'S3' ? 'selected' : '' }}>S3 (Doktor)</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Alamat Lengkap <span class="text-red-500">*</span></label>
                            <textarea name="alamat" rows="2" class="w-full bg-white/80 border border-slate-300 text-slate-900 rounded-xl focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 block p-3.5 shadow-sm" required>{{ old('alamat', $registration->alamat ?? '') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Bagian 3: Upload Berkas -->
                <div class="p-6 md:p-8 bg-slate-50/50 border-t border-slate-100/50">
                    <h2 class="text-lg font-bold text-slate-800 mb-5 flex items-center gap-3">
                        <span class="w-8 h-8 rounded-full bg-gradient-to-br from-cyan-500 to-blue-600 text-white flex items-center justify-center text-sm shadow-md shadow-blue-500/30">3</span>
                        Unggah Berkas
                    </h2>
                    <p class="text-xs text-slate-500 mb-4">{{ $isEdit ? 'Biarkan kosong jika Anda tidak ingin mengubah berkas ini.' : 'Pastikan semua berkas diunggah dengan benar.' }}</p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Pas Foto (JPG/PNG, Maks 2MB) {!! $isEdit ? '' : '<span class="text-red-500">*</span>' !!}</label>
                            <input type="file" name="pas_foto" accept=".jpg,.jpeg,.png" class="w-full text-slate-500 file:mr-4 file:py-3 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-cyan-50 file:text-cyan-700 hover:file:bg-cyan-100 transition-all border border-slate-300 rounded-xl bg-white/80 shadow-sm" {{ $isEdit ? '' : 'required' }}>
                            @if($isEdit && $registration->pas_foto_path)
                                <p class="text-xs text-emerald-600 mt-1"><i class="bi bi-check-circle-fill"></i> File sudah ada.</p>
                            @endif
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Scan KTP (JPG/PNG/PDF, Maks 2MB) {!! $isEdit ? '' : '<span class="text-red-500">*</span>' !!}</label>
                            <input type="file" name="ktp" accept=".jpg,.jpeg,.png,.pdf" class="w-full text-slate-500 file:mr-4 file:py-3 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-cyan-50 file:text-cyan-700 hover:file:bg-cyan-100 transition-all border border-slate-300 rounded-xl bg-white/80 shadow-sm" {{ $isEdit ? '' : 'required' }}>
                            @if($isEdit && $registration->ktp_path)
                                <p class="text-xs text-emerald-600 mt-1"><i class="bi bi-check-circle-fill"></i> File sudah ada.</p>
                            @endif
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Curriculum Vitae / CV (PDF, Maks 5MB) {!! $isEdit ? '' : '<span class="text-red-500">*</span>' !!}</label>
                            <input type="file" name="cv" accept=".pdf" class="w-full text-slate-500 file:mr-4 file:py-3 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-cyan-50 file:text-cyan-700 hover:file:bg-cyan-100 transition-all border border-slate-300 rounded-xl bg-white/80 shadow-sm" {{ $isEdit ? '' : 'required' }}>
                            @if($isEdit && $registration->cv_path)
                                <p class="text-xs text-emerald-600 mt-1"><i class="bi bi-check-circle-fill"></i> File sudah ada.</p>
                            @endif
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Ijazah Terakhir (PDF, Maks 5MB) {!! $isEdit ? '' : '<span class="text-red-500">*</span>' !!}</label>
                            <input type="file" name="ijazah" accept=".pdf" class="w-full text-slate-500 file:mr-4 file:py-3 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-cyan-50 file:text-cyan-700 hover:file:bg-cyan-100 transition-all border border-slate-300 rounded-xl bg-white/80 shadow-sm" {{ $isEdit ? '' : 'required' }}>
                            @if($isEdit && $registration->ijazah_path)
                                <p class="text-xs text-emerald-600 mt-1"><i class="bi bi-check-circle-fill"></i> File sudah ada.</p>
                            @endif
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Portofolio (PDF/ZIP, Maks 10MB) <span class="text-slate-400 font-normal">(Opsional)</span></label>
                            <input type="file" name="portofolio" accept=".pdf,.zip" class="w-full text-slate-500 file:mr-4 file:py-3 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-cyan-50 file:text-cyan-700 hover:file:bg-cyan-100 transition-all border border-slate-300 rounded-xl bg-white/80 shadow-sm">
                            @if($isEdit && $registration->portofolio_path)
                                <p class="text-xs text-emerald-600 mt-1"><i class="bi bi-check-circle-fill"></i> File sudah ada.</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Tombol Submit -->
                <div class="p-6 md:p-8 bg-white/60 border-t border-slate-100/50 text-right">
                    <button type="submit" id="submitBtn" class="inline-flex items-center justify-center gap-2 {{ $isEdit ? 'bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700' : 'bg-gradient-to-r from-cyan-600 to-blue-700 hover:from-cyan-700 hover:to-blue-800' }} text-white px-8 py-3.5 rounded-xl font-bold transition-all shadow-lg hover:-translate-y-0.5">
                        <i class="bi bi-save-fill"></i> {{ $isEdit ? 'Simpan Perbaikan' : 'Kirim Pendaftaran' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const programs = @json($programs);
const kabSelect  = document.getElementById('kabupatenSelect');
const progSelect = document.getElementById('programSelect');
const isEdit = {{ $isEdit ? 'true' : 'false' }};

if (!isEdit) {
    kabSelect.addEventListener('change', function () {
        const kabId = this.value;
        progSelect.innerHTML = '<option value="">-- Pilih Program --</option>';
        
        if (kabId) {
            const filtered = programs.filter(p => String(p.kabupaten_id) === String(kabId));
            if (filtered.length === 0) {
                progSelect.innerHTML = '<option value="">-- Tidak ada program aktif --</option>';
            } else {
                filtered.forEach(p => {
                    const opt = document.createElement('option');
                    opt.value = p.id;
                    // PERBAIKAN: Antisipasi jika sisa_kuota undefined
                    const sisaKuota = (p.sisa_kuota !== undefined) ? p.sisa_kuota : p.kuota;
                    opt.textContent = `${p.nama} (Sisa Kuota: ${sisaKuota})`;
                    progSelect.appendChild(opt);
                });
            }
        } else {
            progSelect.innerHTML = '<option value="">-- Pilih Kabupaten Dahulu --</option>';
        }
    });

    const urlParams = new URLSearchParams(window.location.search);
    const selectedProgramId = urlParams.get('program_id');
    if (selectedProgramId && programs.length > 0) {
        const matched = programs.find(p => String(p.id) === String(selectedProgramId));
        if (matched) {
            kabSelect.value = matched.kabupaten_id;
            kabSelect.dispatchEvent(new Event('change'));
            progSelect.value = selectedProgramId;
        }
    }
}

document.getElementById('registrationForm').addEventListener('submit', function (e) {
    e.preventDefault();
    Swal.fire({
        title: isEdit ? 'Simpan Perbaikan?' : 'Kirim Pendaftaran?',
        text: isEdit ? 'Pastikan data dan berkas yang diperbaiki sudah benar.' : 'Pastikan seluruh data yang Anda isi sudah benar.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: isEdit ? '#f59e0b' : '#0891b2',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Ya, Lanjutkan',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('submitBtn').disabled = true;
            document.getElementById('submitBtn').innerHTML = '<i class="bi bi-hourglass-split"></i> Memproses...';
            this.submit();
        }
    });
});

if (window.top !== window.self) {
    window.top.location = window.self.location;
}

const checkParams = new URLSearchParams(window.location.search);
for (let [key, value] of checkParams) {
    if (/<[a-z][\s\S]*>/i.test(value)) {
        console.warn("Percobaan XSS terdeteksi dan diblokir.");
        checkParams.delete(key);
        window.history.replaceState({}, '', `${window.location.pathname}?${checkParams.toString()}`);
    }
}
</script>
@endpush