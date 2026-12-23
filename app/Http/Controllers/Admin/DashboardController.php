<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Kabupaten;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Filter Tahun (Default: Tahun Ini)
        $tahun = $request->input('tahun', date('Y'));

        // 1. Statistik Utama (KPI) + Persentase
        $query = Registration::whereYear('created_at', $tahun);
        
        $totalPendaftar = (clone $query)->count();
        $totalDiterima  = (clone $query)->where('status', 'diterima')->count();
        $totalDitolak   = (clone $query)->where('status', 'ditolak')->count();
        $totalPending   = (clone $query)->where('status', 'pending')->count();
        
        $persentaseDiterima = $totalPendaftar > 0 ? round(($totalDiterima / $totalPendaftar) * 100, 1) : 0;

        // 2. Data Grafik: Berdasarkan Kabupaten
        $kabupatenData = Kabupaten::withCount(['programs as total_pendaftar' => function ($q) use ($tahun) {
            $q->join('registrations', 'programs.id', '=', 'registrations.program_id')
              ->whereYear('registrations.created_at', $tahun);
        }])->orderByDesc('total_pendaftar')->limit(5)->get();
        
        $kabupatenLabels = $kabupatenData->pluck('nama');
        $kabupatenCounts = $kabupatenData->pluck('total_pendaftar');

        // 3. Data Grafik: Pendidikan Terakhir
        $pendidikanData = Registration::whereYear('created_at', $tahun)
            ->select('pendidikan_terakhir', DB::raw('count(*) as total'))
            ->groupBy('pendidikan_terakhir')
            ->get();
        $pendidikanLabels = $pendidikanData->pluck('pendidikan_terakhir');
        $pendidikanCounts = $pendidikanData->pluck('total');

        // 4. Data Grafik: Jenis Kelamin
        $genderData = Registration::whereYear('created_at', $tahun)
            ->select('jenis_kelamin', DB::raw('count(*) as total'))
            ->groupBy('jenis_kelamin')
            ->get();
        $genderLabels = $genderData->pluck('jenis_kelamin')->map(fn($g) => $g === 'L' ? 'Laki-laki' : 'Perempuan');
        $genderCounts = $genderData->pluck('total');

        // 5. Data Grafik: Tren Pendaftaran Bulanan
        $trenData = Registration::whereYear('created_at', $tahun)
            ->select(DB::raw('MONTH(created_at) as bulan'), DB::raw('count(*) as total'))
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();
        
        $trenCounts = array_fill(0, 12, 0);
        foreach ($trenData as $data) {
            $trenCounts[$data->bulan - 1] = $data->total;
        }
        $trenLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];

        // Ambil daftar tahun yang tersedia di database untuk Dropdown Filter
        $availableYears = Registration::selectRaw('YEAR(created_at) as year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');
        
        // Pastikan tahun berjalan masuk ke list
        if (!$availableYears->contains(date('Y'))) {
            $availableYears->push(date('Y'));
        }

        return view('admin.dashboard', compact(
            'tahun', 'availableYears',
            'totalPendaftar', 'totalDiterima', 'totalDitolak', 'totalPending', 'persentaseDiterima',
            'kabupatenLabels', 'kabupatenCounts',
            'pendidikanLabels', 'pendidikanCounts',
            'genderLabels', 'genderCounts',
            'trenLabels', 'trenCounts'
        ));
    }
}