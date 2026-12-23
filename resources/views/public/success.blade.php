@extends('layouts.public')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 bg-slate-50 relative overflow-hidden">
    
    <!-- Ornamen Latar Belakang -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-lg h-96 bg-emerald-100 rounded-full blur-3xl opacity-50 -z-10"></div>

    <div class="max-w-md w-full bg-white rounded-3xl shadow-xl border border-slate-100 overflow-hidden hover-card relative z-10">
        
        <!-- Header Sukses -->
        <div class="bg-gradient-to-r from-emerald-500 to-emerald-600 p-8 text-center">
            <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                <i class="bi bi-check-circle-fill text-5xl text-emerald-500"></i>
            </div>
            <h2 class="text-2xl font-extrabold text-white mb-2">Pendaftaran Berhasil!</h2>
            <p class="text-emerald-50 text-sm">Terima kasih, data Anda telah kami terima dengan baik.</p>
        </div>

        <!-- Body -->
        <div class="p-8 text-center bg-white">
            <p class="text-slate-500 mb-6 text-sm">Simpan kode registrasi Anda di bawah ini. Kode ini digunakan untuk mengecek status kelulusan dan mencetak bukti pendaftaran.</p>
            
            <!-- Kotak Kode Registrasi -->
            <div class="bg-slate-50 border-2 border-dashed border-slate-300 rounded-2xl p-6 mb-8 relative group">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-widest mb-2">Kode Registrasi Anda</p>
                <div class="text-3xl font-extrabold text-blue-600 tracking-wider font-mono">
                    {{ $registration->kode_registrasi }}
                </div>
                <!-- PERBAIKAN: Menambahkan ID dan fungsi onclick untuk menyalin -->
                <i class="bi bi-clipboard-check absolute top-4 right-4 text-slate-300 group-hover:text-blue-500 transition-colors cursor-pointer" 
                   id="copyBtn" 
                   onclick="copyToClipboard('{{ $registration->kode_registrasi }}')" 
                   title="Salin Kode"></i>
            </div>

            <!-- Tombol Aksi -->
            <div class="space-y-3">
                <a href="{{ route('public.pdf', $registration->kode_registrasi) }}" class="w-full flex items-center justify-center gap-2 bg-red-600 hover:bg-red-700 text-white px-6 py-3.5 rounded-xl font-bold transition-all shadow-lg shadow-red-500/30">
                    <i class="bi bi-file-earmark-pdf-fill text-lg"></i> Download Bukti PDF
                </a>
                <a href="{{ route('public.index') }}" class="w-full flex items-center justify-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 px-6 py-3.5 rounded-xl font-bold transition-all">
                    <i class="bi bi-house-door-fill"></i> Kembali ke Beranda
                </a>
            </div>
        </div>

        <!-- Footer Card Info -->
        <div class="bg-slate-50 p-4 border-t border-slate-100 text-center">
            <p class="text-xs text-slate-500 flex items-center justify-center gap-1">
                <i class="bi bi-info-circle"></i> Cek status secara berkala melalui menu Cek Status.
            </p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function copyToClipboard(text) {
        // Menggunakan API modern Clipboard
        navigator.clipboard.writeText(text).then(() => {
            // Notifikasi Sukses (SweetAlert2)
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });

            Toast.fire({
                icon: 'success',
                title: 'Kode berhasil disalin!'
            });
            
            // Ubah ikon sementara sebagai feedback visual
            const icon = document.getElementById('copyBtn');
            icon.classList.remove('bi-clipboard-check', 'text-slate-300');
            icon.classList.add('bi-check2-circle', 'text-emerald-500');
            
            setTimeout(() => {
                icon.classList.remove('bi-check2-circle', 'text-emerald-500');
                icon.classList.add('bi-clipboard-check', 'text-slate-300');
            }, 3000);

        }).catch(err => {
            console.error('Gagal menyalin teks: ', err);
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Gagal menyalin kode. Silakan salin secara manual.',
                confirmButtonColor: '#2563eb'
            });
        });
    }
</script>
@endpush