<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Data Kabupaten - Admin</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    @vite('resources/css/app.css')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-slate-100 text-slate-800 antialiased h-screen flex overflow-hidden">

    <!-- Memanggil Sidebar dari partials -->
    @include('partials.sidebar')

    <!-- MAIN CONTENT (Kanan) -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
        
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-blue-400 rounded-full blur-[120px] opacity-10 pointer-events-none -z-10"></div>

        <!-- Memanggil Navbar dari partials -->
        @include('partials.navbar')

        <!-- KONTEN UTAMA -->
        <main class="flex-1 overflow-y-auto p-8">
            
            @if(session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl shadow-sm flex items-center gap-2">
                    <i class="bi bi-check-circle-fill text-emerald-500"></i> {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl shadow-sm flex items-center gap-2">
                    <i class="bi bi-exclamation-triangle-fill text-red-500"></i> {{ session('error') }}
                </div>
            @endif

            <!-- Tombol Tambah -->
            <div class="flex justify-end mb-4">
                <a href="{{ route('admin.kabupatens.create') }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-bold transition-all shadow-lg shadow-blue-500/30 text-sm">
                    <i class="bi bi-plus-lg"></i> Tambah Kabupaten
                </a>
            </div>

            <!-- TABEL DATA -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-xs text-slate-500 uppercase tracking-wider">
                                <th class="p-4 font-semibold w-16">No</th>
                                <th class="p-4 font-semibold">Kode</th>
                                <th class="p-4 font-semibold">Nama Kabupaten</th>
                                <th class="p-4 font-semibold">Status</th>
                                <th class="p-4 font-semibold text-center w-48">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse($kabupatens as $index => $kab)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="p-4 text-slate-500">{{ $kabupatens->firstItem() + $index }}</td>
                                    <td class="p-4 font-mono font-bold text-blue-600">{{ $kab->kode }}</td>
                                    <td class="p-4 font-bold text-slate-800">{{ $kab->nama }}</td>
                                    <td class="p-4">
                                        @if($kab->is_active)
                                            <span class="px-2.5 py-1 rounded-md text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">AKTIF</span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-md text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">NON-AKTIF</span>
                                        @endif
                                    </td>
                                    <td class="p-4 text-center flex items-center justify-center gap-2">
                                        <a href="{{ route('admin.kabupatens.edit', $kab->id) }}" class="inline-flex items-center gap-1 bg-amber-50 hover:bg-amber-100 text-amber-600 px-3 py-1.5 rounded-lg font-medium transition-colors">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        
                                        <!-- Form Hapus dengan Konfirmasi JS -->
                                        <form action="{{ route('admin.kabupatens.destroy', $kab->id) }}" method="POST" onsubmit="return confirmDelete(event)">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center gap-1 bg-red-50 hover:bg-red-100 text-red-600 px-3 py-1.5 rounded-lg font-medium transition-colors">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-8 text-center text-slate-500">
                                        <i class="bi bi-inbox text-4xl mb-2 block text-slate-300"></i>
                                        Belum ada data kabupaten.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="p-4 border-t border-slate-200 bg-slate-50">
                    {{ $kabupatens->links() }}
                </div>
            </div>
        </main>
    </div>

    <!-- Script Konfirmasi Hapus -->
    <script>
        function confirmDelete(event) {
            event.preventDefault();
            Swal.fire({
                title: 'Hapus Kabupaten?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    event.target.submit();
                }
            });
        }
    </script>
</body>
</html>