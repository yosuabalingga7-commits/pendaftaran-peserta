<?php

namespace App\Http\Controllers\Admin;

use App\Exports\RegistrationsExport;
use App\Http\Controllers\Controller;
use App\Models\Kabupaten;
use App\Models\Program;
use App\Models\Registration;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage; // Tambahan untuk akses file

class AdminRegistrationController extends Controller
{
    /**
     * Menampilkan daftar pendaftar dengan fitur filter dan pencarian.
     */
    public function index(Request $request)
    {
        $registrations = Registration::with(['program.kabupaten', 'verifier'])
            ->filter([
                'kabupaten_id' => $request->input('kabupaten_id'),
                'program_id'   => $request->input('program_id'),
                'status'       => $request->input('status'),
                'search'       => $request->input('search'),
            ])
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $kabupatens = Kabupaten::orderBy('nama')->get();
        $programs   = Program::with('kabupaten')->orderBy('nama')->get();

        return view('admin.registrations.index', compact('registrations', 'kabupatens', 'programs'));
    }

    /**
     * Menampilkan detail lengkap pendaftar (Biodata & Berkas).
     */
    public function show(Registration $registration)
    {
        $registration->load('program.kabupaten');
        return view('admin.registrations.show', compact('registration'));
    }

    /**
     * Memperbarui status pendaftaran (Pending -> Diterima/Ditolak).
     */
    public function updateStatus(Request $request, Registration $registration)
    {
        // Validasi input status dengan aturan ketat:
        // Jika 'ditolak', 'catatan_admin' WAJIB diisi (minimal 5 karakter).
        $validated = $request->validate([
            'status'        => ['required', 'in:pending,diterima,ditolak'],
            'catatan_admin' => [
                'nullable', 
                'string', 
                'max:1000',
                // Aturan kondisional: Wajib diisi jika statusnya 'ditolak'
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->status === 'ditolak' && empty(trim($value))) {
                        $fail('Catatan Admin wajib diisi sebagai alasan penolakan berkas.');
                    }
                    if ($request->status === 'ditolak' && strlen(trim($value)) < 5) {
                        $fail('Catatan Admin terlalu singkat, berikan alasan yang jelas.');
                    }
                },
            ],
        ], [
            'status.required' => 'Status wajib dipilih.',
            'status.in'       => 'Status tidak valid.',
            'catatan_admin.max' => 'Catatan maksimal 1000 karakter.',
        ]);

        // Update data ke database
        $registration->update([
            'status'        => $validated['status'],
            'catatan_admin' => $validated['catatan_admin'] ?? null,
            'verified_at'   => now(),
            'verified_by'   => auth()->id(),
        ]);

        return back()->with('success', 'Status pendaftaran berhasil diperbarui.');
    }

    /**
     * Mengekspor data pendaftar ke format Excel berdasarkan filter yang dipilih.
     */
    public function exportExcel(Request $request)
    {
        $filters = $request->validate([
            'kabupaten_id' => ['nullable', 'integer', 'exists:kabupatens,id'],
            'program_id'   => ['nullable', 'integer', 'exists:programs,id'],
            'status'       => ['nullable', 'in:pending,diterima,ditolak'],
        ]);

        $filename = 'rekap-pendaftar-' . now()->format('Ymd-His') . '.xlsx';
        
        return Excel::download(new RegistrationsExport($filters), $filename);
    }

    /**
     * Method Baru: Menampilkan file (Gambar/PDF) dari storage secara aman.
     */
        public function showFile($path)
    {
        // Bersihkan path dari garis miring di awal
        $cleanPath = ltrim($path, '/'); 
        
        // Dapatkan path lengkap menggunakan helper Laravel
        $fullPath = storage_path('app/public/' . $cleanPath);

        // Jika file tidak ada, tampilkan 404
        if (!file_exists($fullPath)) {
            abort(404, 'File gambar tidak ditemukan di folder storage.');
        }
        
        // Tampilkan file langsung ke browser
        return response()->file($fullPath);
    }
}   