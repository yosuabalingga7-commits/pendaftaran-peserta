<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WilayahKerjasama;

class PetaKerjasamaController extends Controller
{
    // Menampilkan halaman view peta
    public function index()
    {
        return view('peta.index');
    }

    // Mengambil semua data status untuk dirender di peta
    public function getData()
    {
        // Mengambil data dengan format: {"Kabupaten Jayapura": "sudah", "Kabupaten Mimika": "proses"}
        $data = WilayahKerjasama::pluck('status', 'nama_kabupaten');
        return response()->json($data);
    }

    // Menyimpan atau mengubah status
    public function updateStatus(Request $request)
    {
        // Validasi keamanan (mencegah injeksi data aneh)
        $request->validate([
            'nama_kabupaten' => 'required|string|max:255',
            'status' => 'required|in:belum,proses,sudah'
        ]);

        // Update jika sudah ada, Create jika belum ada
        WilayahKerjasama::updateOrCreate(
            ['nama_kabupaten' => $request->nama_kabupaten],
            ['status' => $request->status]
        );

        return response()->json(['success' => true, 'message' => 'Status berhasil diperbarui']);
    }
}