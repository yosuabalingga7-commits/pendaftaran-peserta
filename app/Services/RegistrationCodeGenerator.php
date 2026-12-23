<?php

namespace App\Services;

use App\Models\Program;
use App\Models\Registration;
use Illuminate\Support\Facades\DB;

class RegistrationCodeGenerator
{
    /**
     * Generate kode unik: [KODE_PROGRAM]-[KODE_KAB]-[TAHUN]-[SEQUENCE]
     * Contoh: RGS-YLMO-2026-0001
     */
    public function generate(Program $program): string
    {
        // Mengambil kode program (RGS, PSK, dll)
        $kodeProgram = $program->kode;
        $kodeKab     = $program->kabupaten->kode;
        $tahun       = now()->year;
        $prefix      = "{$kodeProgram}-{$kodeKab}-{$tahun}-";

        return DB::transaction(function () use ($prefix) {
            // Lock baris untuk cegah duplikasi sequence pada concurrent request
            $lastRegistration = Registration::where('kode_registrasi', 'like', $prefix . '%')
                ->lockForUpdate()
                ->orderByDesc('kode_registrasi')
                ->first();

            $nextNumber = 1;
            if ($lastRegistration) {
                // Ambil 4 digit terakhir sebagai sequence
                $lastSeq    = (int) substr($lastRegistration->kode_registrasi, -4);
                $nextNumber = $lastSeq + 1;
            }

            return $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        });
    }
}