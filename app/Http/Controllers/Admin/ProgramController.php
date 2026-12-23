<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kabupaten;
use App\Models\Program;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    /**
     * Fungsi bantuan untuk membuat Kode Program otomatis.
     * Mengambil huruf depan dari setiap kata pada Nama Program.
     */
    private function generateUniqueProgramKode($nama, $currentId = null)
    {
        $words = explode(' ', trim($nama));
        $kode = '';
        foreach ($words as $word) {
            if (!empty($word)) {
                $kode .= strtoupper(substr($word, 0, 1));
            }
        }
        // Maksimal 5 karakter, jika kosong gunakan 'PRG'
        $kode = substr($kode, 0, 5);
        if (empty($kode)) {
            $kode = 'PRG'; 
        }

        $kodeDasar = $kode;
        $counter = 1;

        // Cek duplikasi (abaikan ID saat ini jika sedang edit)
        $query = Program::where('kode', $kode);
        if ($currentId) {
            $query->where('id', '!=', $currentId);
        }

        while ($query->exists()) {
            $counter++;
            $kode = $kodeDasar . $counter;
            
            $query = Program::where('kode', $kode);
            if ($currentId) {
                $query->where('id', '!=', $currentId);
            }
        }

        return $kode;
    }

    public function index()
    {
        $programs = Program::with('kabupaten')->latest()->paginate(10);
        return view('admin.programs.index', compact('programs'));
    }

    public function create()
    {
        $kabupatens = Kabupaten::where('is_active', true)->orderBy('nama')->get();
        return view('admin.programs.form', compact('kabupatens'));
    }

    public function store(Request $request)
    {
        // PERBAIKAN: Kode sekarang 'nullable' (tidak wajib diisi)
        $validated = $request->validate([
            'kabupaten_id'    => ['required', 'exists:kabupatens,id'],
            'kode'            => ['nullable', 'string', 'max:5', 'unique:programs,kode', 'regex:/^[A-Z0-9]+$/'],
            'nama'            => ['required', 'string', 'max:150'],
            'kuota'           => ['required', 'integer', 'min:1'],
            'tanggal_mulai'   => ['required', 'date', 'after_or_equal:today'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'deskripsi'       => ['nullable', 'string', 'max:1000'],
            'is_active'       => ['nullable', 'boolean'],
        ], [
            'kabupaten_id.required'    => 'Kabupaten wajib dipilih.',
            'kabupaten_id.exists'      => 'Kabupaten tidak valid.',
            'kode.max'                 => 'Kode program maksimal 5 karakter.',
            'kode.unique'              => 'Kode program sudah digunakan oleh program lain.',
            'kode.regex'               => 'Kode program hanya boleh berisi huruf kapital dan angka.',
            'nama.required'            => 'Nama program wajib diisi.',
            'kuota.required'           => 'Kuota wajib diisi.',
            'kuota.min'                => 'Kuota minimal 1 orang.',
            'tanggal_mulai.required'   => 'Tanggal mulai wajib diisi.',
            'tanggal_mulai.after_or_equal' => 'Tanggal mulai tidak boleh di masa lalu.',
            'tanggal_selesai.required' => 'Tanggal selesai wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
        ]);

        // Generate kode otomatis jika kosong
        $kodeFinal = $request->filled('kode') 
            ? strtoupper($validated['kode']) 
            : $this->generateUniqueProgramKode($validated['nama']);

        Program::create([
            'kabupaten_id'    => $validated['kabupaten_id'],
            'kode'            => $kodeFinal,
            'nama'            => $validated['nama'],
            'kuota'           => $validated['kuota'],
            'tanggal_mulai'   => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'deskripsi'       => $validated['deskripsi'] ?? null,
            'is_active'       => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('admin.programs.index')
            ->with('success', 'Data Program berhasil ditambahkan.');
    }

    public function edit(Program $program)
    {
        $kabupatens = Kabupaten::where('is_active', true)->orderBy('nama')->get();
        return view('admin.programs.form', compact('program', 'kabupatens'));
    }

    public function update(Request $request, Program $program)
    {
        $rules = [
            'kabupaten_id'    => ['required', 'exists:kabupatens,id'],
            'kode'            => ['nullable', 'string', 'max:5', 'unique:programs,kode,' . $program->id, 'regex:/^[A-Z0-9]+$/'],
            'nama'            => ['required', 'string', 'max:150'],
            'kuota'           => ['required', 'integer', 'min:1'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'deskripsi'       => ['nullable', 'string', 'max:1000'],
            'is_active'       => ['nullable', 'boolean'],
        ];

        if ($request->tanggal_mulai !== $program->tanggal_mulai->format('Y-m-d') || now()->lte($program->tanggal_mulai)) {
            $rules['tanggal_mulai'] = ['required', 'date', 'after_or_equal:today'];
        } else {
            $rules['tanggal_mulai'] = ['required', 'date'];
        }

        $validated = $request->validate($rules, [
            'kabupaten_id.required'    => 'Kabupaten wajib dipilih.',
            'kode.max'                 => 'Kode program maksimal 5 karakter.',
            'kode.unique'              => 'Kode program sudah digunakan.',
            'kode.regex'               => 'Kode program hanya boleh berisi huruf kapital dan angka.',
            'nama.required'            => 'Nama program wajib diisi.',
            'kuota.required'           => 'Kuota wajib diisi.',
            'tanggal_mulai.after_or_equal' => 'Tanggal mulai tidak boleh di masa lalu.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
        ]);

        // Generate kode otomatis jika kosong saat update
        $kodeFinal = $request->filled('kode') 
            ? strtoupper($validated['kode']) 
            : $this->generateUniqueProgramKode($validated['nama'], $program->id);

        $program->update([
            'kabupaten_id'    => $validated['kabupaten_id'],
            'kode'            => $kodeFinal,
            'nama'            => $validated['nama'],
            'kuota'           => $validated['kuota'],
            'tanggal_mulai'   => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'deskripsi'       => $validated['deskripsi'] ?? null,
            'is_active'       => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('admin.programs.index')
            ->with('success', 'Data Program berhasil diperbarui.');
    }

    public function destroy(Program $program)
    {
        if ($program->registrations()->exists()) {
            return back()->with('error', 'Gagal menghapus! Program ini sudah memiliki data pendaftar. Silakan non-aktifkan saja program ini.');
        }

        $program->delete();
        return back()->with('success', 'Data Program berhasil dihapus.');
    }
}