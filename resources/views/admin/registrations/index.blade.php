<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - LP3TKP SIKLOP</title>
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- Vite (Tailwind) -->
    @vite('resources/css/app.css')
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-slate-100 text-slate-800 antialiased h-screen flex overflow-hidden">

    <!-- Memanggil Sidebar dari partials -->
    @include('partials.sidebar')

    <!-- MAIN CONTENT (Kanan) -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
        
        <!-- Ornamen Gradasi Latar -->
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-blue-400 rounded-full blur-[120px] opacity-10 pointer-events-none -z-10"></div>

        <!-- Memanggil Navbar dari partials -->
        @include('partials.navbar')

        <!-- KONTEN UTAMA -->
        <main class="flex-1 overflow-y-auto p-8">
            
            @if(session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl shadow-sm flex items-center gap-2">
                    <i class="bi bi-check-circle-fill text-emerald-500"></i>
                    {{ session('success') }}
                </div>
            @endif

            <!-- FILTER & SEARCH BAR -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200 mb-6">
                <form action="{{ route('admin.registrations.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    
                    <div class="md:col-span-2 relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="bi bi-search text-slate-400"></i>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" 
                               class="w-full pl-10 pr-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm" 
                               placeholder="Cari Nama, NIK, atau Kode...">
                    </div>

                    <select name="kabupaten_id" class="w-full py-2.5 px-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 text-sm">
                        <option value="">Semua Kabupaten</option>
                        @foreach($kabupatens as $kab)
                            <option value="{{ $kab->id }}" {{ request('kabupaten_id') == $kab->id ? 'selected' : '' }}>{{ $kab->nama }}</option>
                        @endforeach
                    </select>

                    <select name="status" class="w-full py-2.5 px-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 text-sm">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="diterima" {{ request('status') == 'diterima' ? 'selected' : '' }}>Diterima</option>
                        <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>

                    <div class="flex gap-2">
                        <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white px-4 py-2.5 rounded-xl font-medium w-full transition-colors text-sm">
                            Filter
                        </button>
                        <a href="{{ route('admin.registrations.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-600 px-4 py-2.5 rounded-xl font-medium flex items-center justify-center transition-colors">
                            <i class="bi bi-arrow-clockwise"></i>
                        </a>
                    </div>
                </form>
            </div>

            <!-- TOMBOL EXPORT -->
            <div class="flex justify-end mb-4">
                <a href="{{ route('admin.registrations.export', request()->all()) }}" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-xl font-bold transition-all shadow-lg shadow-emerald-500/30 text-sm">
                    <i class="bi bi-file-earmark-excel"></i> Export ke Excel
                </a>
            </div>

            <!-- TABEL DATA -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-xs text-slate-500 uppercase tracking-wider">
                                <th class="p-4 font-semibold">No</th>
                                <th class="p-4 font-semibold">Kode / Nama</th>
                                <th class="p-4 font-semibold">Program & Kabupaten</th>
                                <th class="p-4 font-semibold">Kontak</th>
                                <th class="p-4 font-semibold">Status</th>
                                <th class="p-4 font-semibold text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse($registrations as $index => $reg)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="p-4 text-slate-500">{{ $registrations->firstItem() + $index }}</td>
                                    <td class="p-4">
                                        <div class="font-mono font-bold text-blue-600 text-xs mb-1">{{ $reg->kode_registrasi }}</div>
                                        <div class="font-bold text-slate-800">{{ $reg->nama_lengkap }}</div>
                                        <div class="text-slate-500 text-xs">NIK: {{ $reg->nik }}</div>
                                    </td>
                                    <td class="p-4">
                                        <div class="font-medium text-slate-800">{{ $reg->program->nama }}</div>
                                        <div class="text-slate-500 text-xs flex items-center gap-1 mt-1">
                                            <i class="bi bi-geo-alt-fill text-blue-500"></i> {{ $reg->program->kabupaten->nama }}
                                        </div>
                                    </td>
                                    <td class="p-4">
                                        <div class="text-slate-800">{{ $reg->no_hp }}</div>
                                        <div class="text-slate-500 text-xs">{{ $reg->email }}</div>
                                    </td>
                                    <td class="p-4">
                                        @if($reg->status == 'pending')
                                            <span class="px-2.5 py-1 rounded-md text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">PENDING</span>
                                        @elseif($reg->status == 'diterima')
                                            <span class="px-2.5 py-1 rounded-md text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">DITERIMA</span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-md text-xs font-bold bg-red-100 text-red-800 border border-red-200">DITOLAK</span>
                                        @endif
                                    </td>
                                    <td class="p-4 text-center">
                                        <a href="{{ route('admin.registrations.show', $reg->id) }}" class="inline-flex items-center gap-1 bg-blue-50 hover:bg-blue-100 text-blue-600 px-3 py-1.5 rounded-lg font-medium transition-colors">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-8 text-center text-slate-500">
                                        <i class="bi bi-inbox text-4xl mb-2 block text-slate-300"></i>
                                        Tidak ada data pendaftar yang ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="p-4 border-t border-slate-200 bg-slate-50">
                    {{ $registrations->links() }}
                </div>
            </div>
        </main>
    </div>
</body>
</html>