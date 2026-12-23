<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Data Program - Admin</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    @vite('resources/css/app.css')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-slate-100 text-slate-800 antialiased h-screen flex overflow-hidden">

    @include('partials.sidebar')

    <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
        
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-blue-400 rounded-full blur-[120px] opacity-10 pointer-events-none -z-10"></div>

        @include('partials.navbar')

        <main class="flex-1 overflow-y-auto p-6 md:p-8">
            
            <!-- TAMBAHAN: id="flash-message" dan transisi untuk auto-hide -->
            @if(session('success'))
                <div id="flash-message" class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl shadow-sm flex items-center gap-2 transition-opacity duration-500">
                    <i class="bi bi-check-circle-fill text-emerald-500"></i> {{ session('success') }}
                </div>
            @endif

            <!-- TAMBAHAN: id="flash-error" dan transisi untuk auto-hide -->
            @if(session('error'))
                <div id="flash-error" class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl shadow-sm flex items-center gap-2 transition-opacity duration-500">
                    <i class="bi bi-exclamation-triangle-fill text-red-500"></i> {{ session('error') }}
                </div>
            @endif

            <!-- Tombol Tambah -->
            <div class="flex justify-end mb-4">
                <a href="{{ route('admin.programs.create') }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-bold transition-all shadow-lg shadow-blue-500/30 text-sm">
                    <i class="bi bi-plus-lg"></i> Tambah Program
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
                                <th class="p-4 font-semibold">Nama Program</th>
                                <th class="p-4 font-semibold">Kabupaten</th>
                                <th class="p-4 font-semibold">Status</th>
                                <th class="p-4 font-semibold text-center w-56">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse($programs as $index => $prog)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="p-4 text-slate-500">{{ $programs->firstItem() + $index }}</td>
                                    <td class="p-4 font-mono font-bold text-blue-600">{{ $prog->kode }}</td>
                                    <td class="p-4">
                                        <div class="font-bold text-slate-800">{{ $prog->nama }}</div>
                                    </td>
                                    <td class="p-4">
                                        <span class="inline-flex items-center gap-1 text-slate-600">
                                            <i class="bi bi-geo-alt-fill text-blue-500"></i> {{ $prog->kabupaten->nama }}
                                        </span>
                                    </td>
                                    <td class="p-4">
                                        @if($prog->is_active)
                                            <span class="px-2.5 py-1 rounded-md text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">AKTIF</span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-md text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">NON-AKTIF</span>
                                        @endif
                                    </td>
                                    <td class="p-4 text-center flex items-center justify-center gap-2">
                                        <!-- Tombol Detail (Memicu Modal) -->
                                        <button type="button" onclick="showDetail('{{ $prog->kode }}', '{{ addslashes($prog->nama) }}', '{{ $prog->kabupaten->nama }}', '{{ $prog->kuota }}', '{{ \Carbon\Carbon::parse($prog->tanggal_mulai)->format('d M Y') }}', '{{ \Carbon\Carbon::parse($prog->tanggal_selesai)->format('d M Y') }}', '{{ addslashes($prog->deskripsi ?? 'Tidak ada deskripsi.') }}')" class="inline-flex items-center gap-1 bg-slate-100 hover:bg-slate-200 text-slate-700 px-3 py-1.5 rounded-lg font-medium transition-colors">
                                            <i class="bi bi-eye"></i> Detail
                                        </button>

                                        <a href="{{ route('admin.programs.edit', $prog->id) }}" class="inline-flex items-center gap-1 bg-amber-50 hover:bg-amber-100 text-amber-600 px-3 py-1.5 rounded-lg font-medium transition-colors">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        
                                        <form action="{{ route('admin.programs.destroy', $prog->id) }}" method="POST" onsubmit="return confirmDelete(event)">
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
                                    <td colspan="6" class="p-8 text-center text-slate-500">
                                        <i class="bi bi-inbox text-4xl mb-2 block text-slate-300"></i>
                                        Belum ada data program.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="p-4 border-t border-slate-200 bg-slate-50">
                    {{ $programs->links() }}
                </div>
            </div>
        </main>
    </div>

    <!-- MODAL DETAIL PROGRAM (HTML5 Dialog) -->
    <dialog id="detailModal" class="bg-transparent p-0 m-auto backdrop:bg-slate-900/60 backdrop:backdrop-blur-sm">
        <div class="bg-white rounded-3xl shadow-2xl w-[90vw] max-w-md overflow-hidden transform transition-all">
            <div class="bg-gradient-to-r from-blue-900 to-indigo-900 px-6 py-4 flex items-center justify-between">
                <h3 class="text-white font-bold">Detail Program</h3>
                <button onclick="document.getElementById('detailModal').close()" class="text-white/70 hover:text-white bg-white/10 p-2 rounded-full">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <div class="p-6 space-y-4 text-sm">
                <div>
                    <p class="text-slate-500 text-xs uppercase tracking-wider mb-1">Kode Program</p>
                    <p id="detailKode" class="font-mono font-bold text-blue-600 text-lg"></p>
                </div>
                <div>
                    <p class="text-slate-500 text-xs uppercase tracking-wider mb-1">Nama Program</p>
                    <p id="detailNama" class="font-bold text-slate-800"></p>
                </div>
                <div>
                    <p class="text-slate-500 text-xs uppercase tracking-wider mb-1">Kabupaten</p>
                    <p id="detailKabupaten" class="font-medium text-slate-800"></p>
                </div>
                <div class="grid grid-cols-2 gap-4 bg-slate-50 p-3 rounded-xl border border-slate-100">
                    <div>
                        <p class="text-slate-500 text-xs uppercase tracking-wider mb-1">Kuota</p>
                        <p id="detailKuota" class="font-bold text-slate-800"></p>
                    </div>
                    <div>
                        <p class="text-slate-500 text-xs uppercase tracking-wider mb-1">Periode</p>
                        <p id="detailPeriode" class="font-medium text-slate-800 text-xs"></p>
                    </div>
                </div>
                <div>
                    <p class="text-slate-500 text-xs uppercase tracking-wider mb-1">Deskripsi</p>
                    <p id="detailDeskripsi" class="text-slate-700 italic bg-slate-50 p-3 rounded-lg border border-slate-100"></p>
                </div>
            </div>
        </div>
    </dialog>

    <script>
        // ==========================================
        // TAMBAHAN: LOGIKA FLASH MESSAGE HILANG OTOMATIS
        // ==========================================
        document.addEventListener("DOMContentLoaded", function() {
            const flashMessage = document.getElementById('flash-message');
            const flashError = document.getElementById('flash-error');

            if (flashMessage) {
                setTimeout(() => {
                    flashMessage.classList.add('opacity-0'); // Memudar
                    setTimeout(() => flashMessage.remove(), 500); // Hapus setelah animasi
                }, 3000); // Hilang setelah 3 detik
            }

            if (flashError) {
                setTimeout(() => {
                    flashError.classList.add('opacity-0');
                    setTimeout(() => flashError.remove(), 500);
                }, 3000);
            }
        });

        function showDetail(kode, nama, kabupaten, kuota, mulai, selesai, deskripsi) {
            document.getElementById('detailKode').innerText = kode;
            document.getElementById('detailNama').innerText = nama;
            document.getElementById('detailKabupaten').innerText = kabupaten;
            document.getElementById('detailKuota').innerText = kuota + ' Orang';
            document.getElementById('detailPeriode').innerText = mulai + ' s/d ' + selesai;
            document.getElementById('detailDeskripsi').innerText = deskripsi;
            document.getElementById('detailModal').showModal();
        }

        function confirmDelete(event) {
            event.preventDefault();
            Swal.fire({
                title: 'Hapus Program?',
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