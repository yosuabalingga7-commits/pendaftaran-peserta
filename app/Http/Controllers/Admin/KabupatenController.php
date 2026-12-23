<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kabupaten;
use Illuminate\Http\Request;

class KabupatenController extends Controller
{
    /**
     * Fungsi bantuan (Helper) untuk membuat Kode Kabupaten otomatis.
     * Mengambil kombinasi huruf depan, tengah, dan belakang (4 Huruf).
     */
    private function generateUniqueKode($nama)
    {
        // 1. Bersihkan nama dari spasi/simbol dan jadikan huruf besar semua
        $cleanNama = strtoupper(preg_replace('/[^A-Za-z]/', '', $nama)); 
        $length = strlen($cleanNama);

        // 2. Logika pengambilan 4 huruf (Depan, Ke-3, Ke-5, Belakang)
        if ($length >= 5) {
            // Jika nama 5 huruf ke atas (Misal: Jayapura, Timika)
            $kodeDasar = substr($cleanNama, 0, 1) . substr($cleanNama, 2, 1) . substr($cleanNama, 4, 1) . substr($cleanNama, -1);
        } elseif ($length == 4) {
            // Jika pas 4 huruf, ambil semuanya
            $kodeDasar = $cleanNama; 
        } elseif ($length == 3) {
            // Jika 3 huruf, tambahkan huruf X
            $kodeDasar = $cleanNama . 'X';
        } elseif ($length == 2) {
            // Jika 2 huruf, tambahkan XX
            $kodeDasar = $cleanNama . 'XX';
        } else {
            // Jika kosong atau 1 huruf
            $kodeDasar = str_pad($cleanNama, 4, 'X'); 
        }

        // 3. Cek apakah kode sudah ada di database (mencegah duplikasi)
        $kode = $kodeDasar;
        $counter = 1;
        
        // Jika kode sudah dipakai, tambahkan angka di belakangnya (Contoh: JYPA, JYPA2, JYPA3...)
        while (Kabupaten::where('kode', $kode)->exists()) {
            $counter++;
            $kode = $kodeDasar . $counter;
        }

        return $kode;
    }

    /**
     * Menampilkan daftar Kabupaten.
     */
    public function index()
    {
        $kabupatens = Kabupaten::latest()->paginate(10);
        return view('admin.kabupatens.index', compact('kabupatens'));
    }

    /**
     * Menampilkan form tambah Kabupaten.
     */
    public function create()
    {
        return view('admin.kabupatens.create');
    }

    /**
     * Menyimpan data Kabupaten baru.
     */
    public function store(Request $request)
    {
        // PERBAIKAN VALIDASI: Menambahkan regex hanya huruf dan spasi
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100', 'regex:/^[a-zA-Z\s]+$/'],
        ], [
            'nama.required' => 'Nama Kabupaten wajib diisi.',
            'nama.regex'    => 'Nama Kabupaten hanya boleh berisi huruf dan spasi (tidak boleh angka atau simbol).',
        ]);

        // Simpan ke database dengan Kode Otomatis (4 Huruf)
        Kabupaten::create([
            'kode' => $this->generateUniqueKode($validated['nama']), 
            'nama' => $validated['nama'],
            'is_active' => true,
        ]);

        return redirect()->route('admin.kabupatens.index')
            ->with('success', 'Data Kabupaten berhasil ditambahkan beserta kode otomatisnya.');
    }

    /**
     * Menampilkan form edit Kabupaten.
     */
    public function edit(Kabupaten $kabupaten)
    {
        return view('admin.kabupatens.edit', compact('kabupaten'));
    }

    /**
     * Memperbarui data Kabupaten.
     */
    public function update(Request $request, Kabupaten $kabupaten)
    {
        // PERBAIKAN VALIDASI: Menambahkan regex hanya huruf dan spasi
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100', 'regex:/^[a-zA-Z\s]+$/'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'nama.required' => 'Nama Kabupaten wajib diisi.',
            'nama.regex'    => 'Nama Kabupaten hanya boleh berisi huruf dan spasi (tidak boleh angka atau simbol).',
        ]);

        // Update data (Kode TIDAK diubah agar tidak merusak data registrasi lama)
        $kabupaten->update([
            'nama' => $validated['nama'],
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('admin.kabupatens.index')
            ->with('success', 'Data Kabupaten berhasil diperbarui.');
    }

    /**
     * Menghapus data Kabupaten.
     */
    public function destroy(Kabupaten $kabupaten)
    {
        // Keamanan: Jangan izinkan hapus jika kabupaten ini memiliki program
        if ($kabupaten->programs()->exists()) {
            return back()->with('error', 'Gagal menghapus! Kabupaten ini masih memiliki Program yang terdaftar.');
        }

        $kabupaten->delete();
        return back()->with('success', 'Data Kabupaten berhasil dihapus.');
    }
}