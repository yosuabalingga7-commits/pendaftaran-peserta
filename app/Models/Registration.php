<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Registration extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_registrasi', 'program_id', 'nama_lengkap', 'nik',
        'email', 'no_hp', 'jenis_kelamin', 'tanggal_lahir', 'alamat',
        'pendidikan_terakhir', 
        'pas_foto_path', 'ktp_path', 'cv_path', 'ijazah_path', 'portofolio_path',
        'status', 'catatan_admin', 'verified_at', 'verified_by',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'verified_at' => 'datetime',
    ];

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // Accessor URL diubah menggunakan route admin.file
    public function getPasFotoUrlAttribute(): ?string
    {
        return $this->pas_foto_path ? route('admin.file', ['path' => $this->pas_foto_path]) : null;
    }

    public function getKtpUrlAttribute(): ?string
    {
        return $this->ktp_path ? route('admin.file', ['path' => $this->ktp_path]) : null;
    }

    public function getCvUrlAttribute(): ?string
    {
        return $this->cv_path ? route('admin.file', ['path' => $this->cv_path]) : null;
    }

    public function getIjazahUrlAttribute(): ?string
    {
        return $this->ijazah_path ? route('admin.file', ['path' => $this->ijazah_path]) : null;
    }

    public function getPortofolioUrlAttribute(): ?string
    {
        return $this->portofolio_path ? route('admin.file', ['path' => $this->portofolio_path]) : null;
    }

    public function scopeFilter($query, array $filters)
    {
        return $query
            ->when($filters['kabupaten_id'] ?? null, function ($q, $kabId) {
                $q->whereHas('program', fn ($p) => $p->where('kabupaten_id', $kabId));
            })
            ->when($filters['program_id'] ?? null, fn ($q, $pid) => $q->where('program_id', $pid))
            ->when($filters['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->when($filters['search'] ?? null, function ($q, $search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('nama_lengkap', 'like', "%{$search}%")
                        ->orWhere('nik', 'like', "%{$search}%")
                        ->orWhere('kode_registrasi', 'like', "%{$search}%");
                });
            });
    }
}