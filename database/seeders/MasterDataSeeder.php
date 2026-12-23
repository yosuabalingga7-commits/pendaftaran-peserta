<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kabupaten;
use App\Models\Program;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $jpr = Kabupaten::create(['kode' => 'JPR', 'nama' => 'Jayapura', 'is_active' => true]);
        
        Program::create([
            'kabupaten_id' => $jpr->id,
            'nama' => 'Perekrutan Guru 2026',
            'deskripsi' => 'Perekrutan guru untuk SD dan SMP di wilayah Jayapura.',
            'kuota' => 50,
            'tanggal_mulai' => now()->subDays(5),
            'tanggal_selesai' => now()->addDays(25),
            'is_active' => true,
        ]);
    }
}