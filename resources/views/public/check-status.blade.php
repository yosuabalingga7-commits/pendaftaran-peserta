@extends('layouts.public')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    

    <!-- Header Halaman -->
    <div class="text-center mb-10">
        <h1 class="text-3xl font-extrabold text-slate-900 mb-2">Cek Status Pendaftaran</h1>
        <p class="text-slate-500">Masukkan NIK atau Kode Registrasi yang Anda terima saat mendaftar.</p>
    </div>

    <!-- Form Cek Status -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 md:p-8 mb-8 hover-card">
        <form action="{{ route('public.check-status') }}" method="GET" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-grow">
                <label for="keyword" class="sr-only">Kode Registrasi / NIK</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="bi bi-search text-slate-400"></i>
                    </div>
                    <input type="text" name="keyword" id="keyword" value="{{ $keyword ?? '' }}" required
                           class="block w-full pl-11 pr-4 py-3 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                           placeholder="Contoh: REG-JPR-2026-0001 atau 9103xxxxxx">
                </div>
            </div>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl font-bold transition-all shadow-lg shadow-blue-500/30 whitespace-nowrap">
                Cek Status
            </button>
        </form>
    </div>

    <!-- Hasil Pencarian -->
    @if(isset($keyword))
        @if($registration)
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="bg-slate-50 px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                    <i class="bi bi-person-vcard text-blue-600 text-xl"></i>
                    <h2 class="text-lg font-bold text-slate-900">Detail Pendaftaran</h2>
                </div>
                <div class="p-6 md:p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <p class="text-sm text-slate-500 mb-1">Kode Registrasi</p>
                            <p class="font-bold text-lg text-slate-900">{{ $registration->kode_registrasi }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-slate-500 mb-1">Nama Lengkap</p>
                            <p class="font-semibold text-slate-900">{{ $registration->nama_lengkap }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-slate-500 mb-1">Program</p>
                            <p class="font-semibold text-slate-900">{{ $registration->program->nama }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-slate-500 mb-1">Kabupaten</p>
                            <p class="font-semibold text-slate-900">{{ $registration->program->kabupaten->nama }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-slate-500 mb-1">Status Kelulusan</p>
                            @if($registration->status == 'pending')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-sm font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                    <i class="bi bi-hourglass-split"></i> Pending
                                </span>
                            @elseif($registration->status == 'diterima')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-sm font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                    <i class="bi bi-check-circle-fill"></i> Diterima
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-sm font-bold bg-red-100 text-red-800 border border-red-200">
                                    <i class="bi bi-x-circle-fill"></i> Ditolak
                                </span>
                            @endif
                        </div>
                        @if($registration->catatan_admin)
                        <div class="md:col-span-2">
                            <p class="text-sm text-slate-500 mb-1">Catatan Admin</p>
                            <div class="bg-red-50 border border-red-200 rounded-xl p-4 text-red-800 text-sm font-medium">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ $registration->catatan_admin }}
                            </div>
                        </div>
                        @endif
                    </div>

                    <div class="flex flex-col md:flex-row gap-3">
                        <!-- Tombol Download PDF -->
                        <a href="{{ route('public.pdf', $registration->kode_registrasi) }}" class="inline-flex items-center justify-center w-full md:w-auto gap-2 bg-slate-800 hover:bg-slate-900 text-white px-6 py-3 rounded-xl font-bold transition-all">
                            <i class="bi bi-file-earmark-pdf"></i> Download Bukti (PDF)
                        </a>

                        <!-- TOMBOL BARU: Perbaiki Data (Hanya muncul jika ditolak) -->
                        @if($registration->status == 'ditolak')
                            <a href="{{ route('public.edit', $registration->kode_registrasi) }}" class="inline-flex items-center justify-center w-full md:w-auto gap-2 bg-amber-500 hover:bg-amber-600 text-white px-6 py-3 rounded-xl font-bold transition-all shadow-lg shadow-amber-500/30 animate-pulse">
                                <i class="bi bi-pencil-square"></i> Perbaiki Data Pendaftaran
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @else
            <div class="bg-red-50 border border-red-200 rounded-2xl p-8 text-center">
                <i class="bi bi-exclamation-circle text-4xl text-red-500 mb-3 block"></i>
                <h3 class="text-lg font-bold text-red-800 mb-1">Data Tidak Ditemukan</h3>
                <p class="text-red-600">Maaf, pendaftaran dengan Kode / NIK tersebut tidak dapat ditemukan. Periksa kembali input Anda.</p>
            </div>
        @endif
    @endif
</div>
@endsection