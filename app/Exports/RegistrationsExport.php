<?php

namespace App\Exports;

use App\Models\Registration;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class RegistrationsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    public function __construct(protected array $filters = []) {}

    public function collection()
    {
        return Registration::with(['program.kabupaten'])->filter($this->filters)->latest()->get();
    }

    public function headings(): array
    {
        return [
            'No', 'Kode Registrasi', 'Nama Lengkap', 'NIK',
            'Email', 'No HP', 'Jenis Kelamin', 'Tanggal Lahir',
            'Alamat', 'Kabupaten', 'Program', 'Status',
            'Catatan Admin', 'Tanggal Daftar',
        ];
    }

    public function map($row): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $row->kode_registrasi,
            $row->nama_lengkap,
            '="' . $row->nik . '"',
            $row->email,
            '="' . $row->no_hp . '"',
            $row->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
            $row->tanggal_lahir?->format('d-m-Y'),
            $row->alamat,
            $row->program->kabupaten->nama,
            $row->program->nama,
            ucfirst($row->status),
            $row->catatan_admin,
            $row->created_at->format('d-m-Y H:i'),
        ];
    }
}